<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    public function render($request, Throwable $e)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return $this->handleApiException($request, $e);
        }

        return parent::render($request, $e);
    }

    private function handleApiException($request, Throwable $e)
    {
        if ($e instanceof ValidationException) {
            return response()->json([
                'error' => [
                    'message' => 'The given data was invalid.',
                    'code'    => 'VALIDATION_ERROR',
                    'details' => $e->errors(),
                ],
            ], 422);
        }

        if ($e instanceof AuthenticationException) {
            return response()->json([
                'error' => [
                    'message' => 'Unauthenticated.',
                    'code'    => 'UNAUTHENTICATED',
                    'details' => [],
                ],
            ], 401);
        }

        if ($e instanceof HttpException) {
            return response()->json([
                'error' => [
                    'message' => $e->getMessage() ?: 'HTTP error.',
                    'code'    => 'HTTP_ERROR',
                    'details' => [],
                ],
            ], $e->getStatusCode());
        }

        return response()->json([
            'error' => [
                'message' => 'Server error.',
                'code'    => 'SERVER_ERROR',
                'details' => [],
            ],
        ], 500);
    }
}