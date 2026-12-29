<?php

namespace Tests\Feature;

use App\Models\Channel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.debug' => false]);
    }

    protected function tearDown(): void
    {
        unset($_SERVER['HTTP_NIGHTBOT_CHANNEL'], $_SERVER['HTTP_NIGHTBOT_USER']);
        parent::tearDown();
    }

    private function command(string $q, string $user = 'owner', string $userLevel = 'owner'): string
    {
        // nbheaders reads $_SERVER directly
        $_SERVER['HTTP_NIGHTBOT_CHANNEL'] = 'name=chan&displayName=Chan&provider=twitch&providerId=1';
        $_SERVER['HTTP_NIGHTBOT_USER'] = "name=$user&displayName=$user&provider=twitch&providerId=id-$user&userLevel=$userLevel";

        return $this->get('/?q='.urlencode($q))->assertOk()->assertCookieMissing(config('session.cookie'))->getContent();
    }

    public function test_only_nightbot_is_allowed(): void
    {
        $this->get('/?q=list')->assertOk()->assertSee('This command only works through Nightbot.');
        $this->get('/?q=')->assertOk()->assertSee('Invalid action');
        $this->get('/')->assertOk()->assertSee('Invalid request');
    }

    public function test_queue_flow(): void
    {
        $this->assertSame('@bob: Successfully joined queue, your position is #1', $this->command('join hi there', 'bob', 'everyone'));
        $this->travel(5)->seconds();
        $this->assertStringContainsString('position is #2', $this->command('join', 'amy', 'subscriber'));
        $this->assertStringContainsString('Next 2 persons in the queue: @bob, @amy', $this->command('who'));
        $this->assertStringContainsString('only available for moderators', $this->command('next', 'bob', 'everyone'));
        $this->assertStringContainsString('promoted amy', $this->command('promote 2'));
        $this->assertStringContainsString('position in queue is: #1', $this->command('position', 'amy', 'subscriber'));

        $id = Channel::whereNotNull('user_id')->sole()->id;
        $this->get("/$id")->assertOk()->assertSeeInOrder(['Queue list: Chan', 'amy', 'bob', 'hi there']);
        $this->get("/list/$id/chan")->assertOk()->assertSee('Queue list: Chan');

        $this->assertStringContainsString('@amy', $this->command('random 1 subscriber'));
        $this->assertStringContainsString('@bob, with message: "hi there"', $this->command('next'));
        $this->assertStringContainsString('queue is empty', $this->command('next'));
        $this->get("/$id")->assertOk()->assertSee('Queue is empty');
    }

    public function test_leading_at_signs_are_not_doubled(): void
    {
        $this->assertStringStartsWith('@bob: Successfully joined', $this->command('join', '@bob', 'everyone'));
        $this->assertStringEndsWith(': @bob', $this->command('who'));
        $this->assertStringEndsWith(': @bob', $this->command('next'));
    }

    public function test_adduser_accepts_a_leading_at_sign(): void
    {
        $this->command('join', 'bob', 'everyone');
        $this->assertStringContainsString('User "bob" already in queue', $this->command('adduser @bob'));
    }

    public function test_moderator_commands(): void
    {
        $this->assertStringContainsString('Successfully added queue "Fortnite"', $this->command('add Fortnite'));
        $this->assertStringContainsString('now the active queue', $this->command('set Fortnite'));
        $this->assertStringContainsString('now closed', $this->command('close'));
        $this->assertStringContainsString('currently closed', $this->command('join', 'bob', 'everyone'));
        $this->assertStringContainsString('now open', $this->command('open'));
        $this->assertStringContainsString('UserLevel to "moderator"', $this->command('ul moderator'));
        $this->assertStringContainsString('only open for "moderators"', $this->command('join', 'bob', 'everyone'));
        $this->assertStringContainsString('Successfully deleted', $this->command('del Fortnite'));
        $this->assertStringContainsString('limit to: 1', $this->command('setlimit 1'));
        $this->command('join', 'bob', 'everyone');
        $this->assertStringContainsString('currently full', $this->command('join', 'amy', 'everyone'));
        $this->assertStringContainsString('Successfully removed', $this->command('remove 1'));
    }

    public function test_non_numeric_arguments_do_not_crash(): void
    {
        $this->assertStringContainsString('unlimited', $this->command('setlimit abc'));
        $this->assertStringContainsString('no position specified', $this->command('remove'));
        $this->assertStringContainsString('no position specified', $this->command('remove abc'));
    }

    public function test_too_long_texts_are_rejected(): void
    {
        $this->assertStringContainsString('Max length of queue name is 150', $this->command('add '.str_repeat('x', 151)));
        $this->assertStringContainsString('Max length of user message is 100', $this->command('adduser bob '.str_repeat('x', 101)));
        $this->assertStringContainsString('Max length of user message is 100', $this->command('join '.str_repeat('x', 101)));
    }

    public function test_next_shows_every_user_it_removes(): void
    {
        foreach (['bob', 'amy', 'joe'] as $user) {
            $this->command('join '.str_repeat($user[0], 60), $user, 'everyone');
        }

        $reply = $this->command('next 3');

        foreach (['bob', 'amy', 'joe'] as $user) {
            $this->assertStringContainsString($user.', with message: "'.str_repeat($user[0], 60).'"', $reply);
        }
    }

    public function test_reply_limit_depends_on_where_the_message_was_sent(): void
    {
        $_SERVER['HTTP_NIGHTBOT_CHANNEL'] = 'name=chan&displayName=Chan&provider=youtube&providerId=1';

        foreach (['youtube' => 200, 'discord' => 400] as $provider => $limit) {
            $_SERVER['HTTP_NIGHTBOT_USER'] = "name=owner&displayName=owner&provider=$provider&providerId=1&userLevel=owner";

            $reply = $this->get('/?q=set%20'.str_repeat('x', 500))->assertOk()->getContent();

            $this->assertSame($limit, strlen($reply));
        }
    }
}
