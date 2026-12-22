<?php

namespace Tests\Feature;

use App\Models\OAuthProvider;
use App\Models\OAuthSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstallTest extends TestCase
{
    use RefreshDatabase;

    private OAuthProvider $provider;

    protected function setUp(): void
    {
        parent::setUp();

        $this->provider = (new OAuthProvider)->forceFill([
            'name' => 'Nightbot',
            'client_id' => 'client',
            'client_secret' => 'secret',
            'auth_url' => 'https://nightbot.test/authorize?response_type=code',
            'token_url' => 'https://nightbot.test/token',
            'local_redirect' => '/install/auto',
        ]);
        $this->provider->save();
    }

    public function test_manual_page(): void
    {
        $this->get('/install/manual')->assertOk()->assertSee('!commands add !join');
    }

    public function test_login_keeps_the_state_in_the_session(): void
    {
        $this->get('/install/auto')->assertOk()->assertSee('Sign in with Nightbot');

        $response = $this->get('/auth/Nightbot')->assertRedirect();
        $this->assertStringContainsString('&state='.session('state').'&client_id=client', $response->headers->get('Location'));

        $this->get('/auth/Nightbot?code=x&state=wrong')->assertOk()->assertSee('Something went wrong');
    }

    public function test_logged_in_user_stays_logged_in_and_sees_errors(): void
    {
        $session = (new OAuthSession)->forceFill([
            'provider_id' => $this->provider->id,
            'access_token' => 'token',
            'expires_in' => now()->addHour(),
        ]);
        $session->save();

        $this->withSession(['Nightbot-auth' => $session->id]);

        $page = $this->get('/install/auto')->assertOk()->assertSee('Install commands')->assertSee('name="_token"', false)->assertDontSee('alert-warning');
        $this->assertSame(1, substr_count($page->getContent(), 'checked="checked"'), 'Only !q is preselected');

        $this->post('/install/auto', ['command' => ['join' => ['enable' => 'on', 'name' => '']]])
            ->assertOk()->assertSee('Command code can\'t be empty.');
    }
}
