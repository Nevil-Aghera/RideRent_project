<?php

use App\Http\Middleware\AdminMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(function (\Illuminate\Http\Request $request) {
            if ($request->is('user-admin*') || $request->is('uer-admin*') || $request->is('userr-admin*') || $request->is('ueradmin*')) {
                return route('super-admin.login');
            }
            if ($request->is('super-admin*') || $request->is('admin*') || $request->is('supar-admin*')) {
                return route('super-admin.login');
            }
            if ($request->is('user*') || $request->is('owner*')) {
                return route('user.login');
            }
            if ($request->is('agent*')) {
                return route('agent.login');
            }
            return route('super-admin.login');
        });
        $middleware->validateCsrfTokens(except: [
            'super-admin/login',
            'user-admin/login',
            'admin/login',
        ]);
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'super_admin' => AdminMiddleware::class,
            'user_admin' => \App\Http\Middleware\UserAdminMiddleware::class,
            'owner' => \App\Http\Middleware\OwnerMiddleware::class,
            'sub_agent' => \App\Http\Middleware\SubAgentMiddleware::class,
            'role' => \App\Http\Middleware\RoleOrAgentMiddleware::class,
            'role.check' => \App\Http\Middleware\RoleOrAgentMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function (\Illuminate\Http\Request $request, \Throwable $e) {
            if ($request->is('api') || $request->is('api/*')) {
                return true;
            }
            return $request->expectsJson();
        });

        // 1. Handle HTTP 419 (Laravel prepares TokenMismatchException into HttpException 419 before render callbacks)
        $exceptions->render(function (HttpException $e, \Illuminate\Http\Request $request) {
            if ($e->getStatusCode() === 419) {
                if ($request->is('user-admin*') || $request->is('uer-admin*') || $request->is('userr-admin*')) {
                    $target = route('user-admin.login');
                    $defaults = ['login' => 'useradmin', 'password' => '1234'];
                } elseif ($request->is('owner*')) {
                    $target = route('owner.login');
                    $defaults = [];
                } elseif ($request->is('agent*')) {
                    $target = route('agent.login');
                    $defaults = [];
                } else {
                    $target = route('super-admin.login');
                    $defaults = ['login' => 'superadmin', 'password' => '1234'];
                }
                return redirect()->to($target)
                    ->withInput($defaults)
                    ->with('error', 'Your session expired. Please sign in again.');
            }
        });

        // 2. Direct TokenMismatchException handler fallback
        $exceptions->render(function (TokenMismatchException $e, \Illuminate\Http\Request $request) {
            $target = $request->is('agent*') ? route('agent.login') : route('admin.login');
            return redirect()->to($target)
                ->withInput($request->except('password', 'password_confirmation', '_token'))
                ->with('error', 'Your session expired. Please sign in again.');
        });
    })->create();
