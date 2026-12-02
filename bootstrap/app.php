<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Belum login -> arahkan ke halaman login sesuai role
        $middleware->redirectGuestsTo(fn (Request $r) => $r->is('admin*')
            ? route('admin.login')
            : route('siswa.login'));

        // Sudah login tapi buka halaman login -> arahkan ke dashboard
        $middleware->redirectUsersTo(fn (Request $r) => $r->is('admin*')
            ? route('admin.dashboard')
            : route('siswa.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
