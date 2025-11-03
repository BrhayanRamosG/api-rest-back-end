<?php

namespace App\Exceptions;

use App\Exceptions\Traits\ApiResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class ExceptionHandler
{
    use ApiResponse;

    public static function register($exceptions): void
    {
        $handler = new static();

        // CustomException
        $exceptions->render(function (CustomException $e) use ($handler) {
            return $handler->errorResponse($e->getMessage(), $e->getStatusCode());
        });

        // Errores de validación
        $exceptions->render(function (ValidationException $e) use ($handler) {
            return $handler->errorResponse('Errores de validación.', 400, $e->errors());
        });

        // Recurso no encontrado
        $exceptions->render(function (NotFoundHttpException $_) use ($handler) {
            return $handler->errorResponse('Recurso no encontrado.', 404);
        });

        // Errores no controlados
        $exceptions->render(function (Throwable $e) use ($handler) {
            return $handler->errorResponse(
                'Error interno del servidor.',
                500,
                config('app.debug') ? $e->getMessage() : null
            );
        });
    }
}
