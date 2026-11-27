<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
->withMiddleware(function (Middleware $middleware) {

    $middleware->redirectGuestsTo(
        fn (Request $request) => null
    );

})
->withExceptions(function (Exceptions $exceptions) {

    // Always return JSON for API requests
    $exceptions->shouldRenderJsonWhen(
        fn (Request $request, Throwable $e) =>
            $request->is('api/admin/*') || $request->expectsJson()
    );

    // Authentication errors: invalid or missing token
    $exceptions->render(function (
        AuthenticationException $e,
        Request $request
    ) {
        return response()->json([
            'status' => false,
            'message' => 'Unauthenticated. Invalid or missing token.',
        ], 401);
    });

    // Database errors
    $exceptions->render(function (
        QueryException $e,
        Request $request
    ) {
        $errorCode = $e->errorInfo[1] ?? null;

        if ($errorCode === 1062) {
            return response()->json([
                'status' => false,
                'message' => 'Duplicate record. This data already exists.',
            ], 409);
        }

        return response()->json([
            'status' => false,
            'message' => 'Database error occurred.',
        ], 500);
    });

})->create();