<?php

use App\Http\Middleware\CheckStatus;
use App\Http\Middleware\MaintenanceMode;
use App\Http\Middleware\RedirectIfAdmin;
use App\Http\Middleware\RedirectIfNotAdmin;
use App\Http\Middleware\RegistrationStep;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        using: function () {
            Route::namespace('App\Http\Controllers')->group(function () {
                Route::middleware(['web'])->namespace('Admin')->prefix('zuumyesadmin')->name('admin.')->group(base_path('routes/admin.php'));

                Route::middleware(['web', 'maintenance'])->namespace('Gateway')->prefix('ipn')->name('ipn.')->group(base_path('routes/ipn.php'));

                Route::middleware(['web', 'maintenance'])->prefix('user')->group(base_path('routes/user.php'));
                Route::middleware(['web', 'maintenance'])->group(base_path('routes/web.php'));
            });
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->group('web',[
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\HandleInertiaRequests::class,
        ]);
        $middleware->alias([
            'admin'                 => RedirectIfNotAdmin::class,
            'admin.guest'           => RedirectIfAdmin::class,
            'admin.permission'      => \App\Http\Middleware\AdminPermissionMiddleware::class,
            'auth'                  => \App\Http\Middleware\Authenticate::class,
            'guest'                 => \App\Http\Middleware\RedirectIfAuthenticated::class,
              
            'kyc'                   => \App\Http\Middleware\KycMiddleware::class,
            'registration.complete' => RegistrationStep::class,
            'check.status'          => CheckStatus::class,
            'maintenance'           => MaintenanceMode::class,
        ]);

        $middleware->validateCsrfTokens(
            except: ['user/deposit','ipn*']
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function () {
            if (request()->is('api/*')) {
                return true;
            }
        });

        $exceptions->respond(function (Response $response, Throwable $exception, Request $request) {
            $status = $response->getStatusCode();

            if (request()->is('api/*')) {
                if ($status === 401) {
                    $notify[] = 'Unauthorized request';
                    return response()->json([
                        'remark'  => 'unauthenticated',
                        'status'  => 'error',
                        'message' => ['error' => $notify],
                    ]);
                }
                return $response;
            }


            if (in_array($status, [500, 503, 404, 403, 419])) {
                $component = match ($status) {
                    404 => 'errors/404',
                    500, 503 => 'errors/500',
                    403 => 'errors/403',
                    419 => 'errors/419',
                    default => 'errors/error',
                };

                return Inertia::render($component, ['status' => $status])->toResponse($request)->setStatusCode($status);
            }

            if ($status === 419) {
                return back()->with(['message' => 'The page expired, please try again.']);
            }

            return $response;
        });
    })->create();
