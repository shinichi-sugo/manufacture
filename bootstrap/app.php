<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

if (isset($_SERVER['HTTP_HOST'])) {
    $domain = $_SERVER['HTTP_HOST'];
} else {
    $domain = 'local';
}

$routeFile = 'console.php';
if ($domain == 'mfc.toolcol.jp' || $domain == 'dev.mfc.toolcol.jp') {
    $routeFile = "front.php";
}
if ($domain == 'admin.mfc.toolcol.jp' || $domain == 'dev.admin.mfc.toolcol.jp') {
    $routeFile = "admin.php";
}

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/'.$routeFile,
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo(function (Request $request) {
            Session::put('login.redirect.url', $request->fullUrl());
            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
