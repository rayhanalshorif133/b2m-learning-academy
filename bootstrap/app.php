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
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
        ]);
        // Guests on student pages go back to the landing page (with the login popup open).
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('student', 'student/*') ? '/?login=1' : '/login');
        $middleware->redirectUsersTo(fn (Request $request) => $request->user()?->is_admin ? '/admin/dashboard' : '/student/dashboard');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
