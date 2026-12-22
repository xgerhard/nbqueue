<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommandController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\QueueController;
use Illuminate\Support\Facades\Route;

Route::get('auth/{service}', [AuthController::class, 'AuthHandler']);

Route::get('install/auto', [InstallController::class, 'startAuto']);
Route::post('install/auto', [InstallController::class, 'installAuto']);
Route::get('install/manual', [InstallController::class, 'startManual']);

// No 'web' middleware: Nightbot sends no cookies, so every command would create a new session.
Route::withoutMiddleware('web')->group(function () {
    Route::get('/', [CommandController::class, 'QueryParser']);
    Route::get('list/{channelId}/{name?}', [QueueController::class, 'list']);
    Route::get('{channelId}/{name?}', [QueueController::class, 'list'])->whereNumber('channelId');
});
