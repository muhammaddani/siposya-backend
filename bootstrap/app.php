<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // BE dibuka lewat agen ngrok di mesin yang sama: tanpa ini semua request ber-IP 127.0.0.1,
        // sehingga throttle & lockout login berlaku global (satu orang bisa mengunci semua).
        // Hanya proxy loopback yang dipercaya; klien luar tidak bisa memalsukan IP.
        $middleware->trustProxies(at: ['127.0.0.1', '::1']);

        $middleware->redirectGuestsTo(fn () => null);
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);
        
        $middleware->api(append: [
            \App\Http\Middleware\InjectDynamicPosyandu::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {

        // Tetap paksa JSON untuk API secara umum
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        // 1. Data Tidak Ditemukan (404)
        // Rute / id tidak ditemukan (mis. {id} non-numerik): pesan bawaan berbahasa Inggris.
        $exceptions->render(function (NotFoundHttpException $e, $request) {
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan.',
                ], 404);
            }
        });
        $exceptions->render(function (ModelNotFoundException $e, $request) {
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan.',
                ], 404);
            }
        });

        // 2. Token Sanctum Invalid / Kedaluwarsa (401)
        $exceptions->render(function (AuthenticationException $e, $request) {
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesi tidak valid atau sudah kadaluarsa.',
                ], 401);
            }
        });

        // 3. Validasi Form Gagal (422)
        $exceptions->render(function (ValidationException $e, $request) {
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'errors' => $e->errors(),
                ], 422);
            }
        });

        // 4. Kesalahan Database Umum atau Query Exception (500)
        $exceptions->render(function (QueryException $e, $request) {
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan pada database sistem.',
                    'error' => app()->isLocal() ? $e->getMessage() : null,
                ], 500);
            }
        });

    })->create();
