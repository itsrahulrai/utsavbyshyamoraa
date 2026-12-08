<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'auth.admin' => \App\Http\Middleware\AdminAuthenticate::class,
        ]);

        // Razorpay server -> our server (no browser, so no CSRF token). Protected by signature check instead.
        $middleware->validateCsrfTokens(except: [
            'razorpay/webhook',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {

        // 1) EVERY error written to laravel.log now also carries: URL, user, IP, method, user-agent
        $exceptions->context(function () {
            try {
                $req = request();
                return [
                    'url'        => $req->fullUrl(),
                    'method'     => $req->method(),
                    'user_id'    => auth()->id(),
                    'ip'         => $req->ip(),
                    'user_agent' => substr((string) $req->userAgent(), 0, 200),
                ];
            } catch (\Throwable $e) {
                return [];
            }
        });

        // 2) "Page Expired" (419) = session/CSRF token expired -> friendly redirect instead of error page
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            if ($request->routeIs('checkout.razorpay.callback')) {
                // customer PAID but session died -> webhook will still confirm the order
                Log::channel('payments')->critical('Razorpay callback hit with expired session/CSRF (customer may have paid)', [
                    'razorpay_order_id'   => $request->input('razorpay_order_id'),
                    'razorpay_payment_id' => $request->input('razorpay_payment_id'),
                    'ip'                  => $request->ip(),
                ]);

                return redirect()->route('login')->with(
                    'error',
                    'Your session expired during payment. If money was deducted, your order will be confirmed automatically within a few minutes. Please login and check My Orders.'
                );
            }

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Session expired. Please refresh the page and try again.'], 419);
            }

            return redirect()->back()
                ->withInput($request->except(['_token', 'password', 'password_confirmation']))
                ->with('error', 'Your session expired. Please try again.');
        });
    })->create();
