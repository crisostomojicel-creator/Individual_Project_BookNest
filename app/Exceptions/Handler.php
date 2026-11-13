<?php

namespace App\Exceptions;

use App\Traits\ApiResponses;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Throwable;

class Handler extends ExceptionHandler
{
    use ApiResponses;

    public function render($request, Throwable $exception)
    {
        if ($request->is('api/*')) {
            // Validation errors (422)
            if ($exception instanceof ValidationException) {
                $errors = [];

                foreach ($exception->errors() as $field => $messages) {
                    foreach ($messages as $message) {
                        $errors[] = [
                            'status' => 422,
                            'message' => $message,
                            'source' => $field,
                        ];
                    }
                }

                return $this->error($errors, 422);
            }

            // Model not found (404)
            if ($exception instanceof ModelNotFoundException) {
                return $this->error([
                    [
                        'status' => 404,
                        'message' => 'Resource not found.',
                        'source' => $exception->getModel(),
                    ],
                ], 404);
            }

            // Route not found (404)
            if ($exception instanceof NotFoundHttpException) {
                return $this->error([
                    [
                        'status' => 404,
                        'message' => 'Route not found.',
                        'source' => 'Route',
                    ],
                ], 404);
            }

            // Wrong HTTP method (405)
            if ($exception instanceof MethodNotAllowedHttpException) {
                return $this->error([
                    [
                        'status' => 405,
                        'message' => 'Method not allowed.',
                        'source' => 'Route',
                    ],
                ], 405);
            }

            // Unauthenticated (401)
            if ($exception instanceof AuthenticationException) {
                return $this->error([
                    [
                        'status' => 401,
                        'message' => 'Unauthenticated.',
                        'source' => '',
                    ],
                ], 401);
            }
        }

        return parent::render($request, $exception);
    }
}
