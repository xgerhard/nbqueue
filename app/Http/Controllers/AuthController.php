<?php

namespace App\Http\Controllers;

use App\Services\OAuthHandler;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function AuthHandler(Request $request, $strService)
    {
        try
        {
            $OAuthHandler = new OAuthHandler($strService);
            return $OAuthHandler->runAuth($request);
        }
        catch(Exception $e)
        {
            Log::error($e);
            return 'Something went wrong, please try again later.';
        }
    }
}
