<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Webmozart\Assert\Assert;

final class Api
{
    /** @param array<string, mixed> $errors */
    public static function clientError(string $message, array $errors = [], int $status = Response::HTTP_BAD_REQUEST): JsonResponse
    {
        Assert::range($status, 400, 499, 'Client HTTP status code can only be in a range of 400s');

        return response()->json(['message' => $message ?: 'client side error', 'errors' => (object) $errors], $status);
    }

    /** @param array<string, mixed> $errors */
    public static function serverError(string $message, array $errors = [], int $status = Response::HTTP_INTERNAL_SERVER_ERROR): JsonResponse
    {
        Assert::range($status, 500, 599, 'Server HTTP status code can only be in a range of 500s');

        return response()->json(['message' => $message ?: 'server side error', 'errors' => (object) $errors], $status);
    }

    /** @param array<string, mixed> $data */
    public static function success(?string $message = null, array $data = [], int $status = Response::HTTP_OK): JsonResponse
    {
        return response()->json(['message' => $message ?: 'success', 'data' => (object) $data], $status);
    }

    /** @param array<string, mixed> $data */
    public static function created(?string $message = null, array $data = []): JsonResponse
    {
        return response()->json(['message' => $message ?: 'resource created', 'data' => (object) $data], Response::HTTP_CREATED);
    }

    /** @param array<string, mixed> $data */
    public static function unauthenticated(?string $message = null, array $data = []): JsonResponse
    {
        return response()->json(['message' => $message ?: 'unauthenticated', 'data' => (object) $data], Response::HTTP_UNAUTHORIZED);
    }

    /** @param array<string, mixed> $data */
    public static function unauthorized(?string $message = null, array $data = []): JsonResponse
    {
        return response()->json(['message' => $message ?: 'unauthorized', 'data' => (object) $data], Response::HTTP_FORBIDDEN);
    }

    /** @param array<string, mixed> $data */
    public static function notFound(?string $message = null, array $data = []): JsonResponse
    {
        return response()->json(['message' => $message ?: 'resource not found', 'data' => (object) $data], Response::HTTP_NOT_FOUND);
    }

    /** @param array<string, mixed> $errors */
    public static function unprocessableEntity(?string $message = null, array $errors = []): JsonResponse
    {
        return response()->json(['message' => $message ?: 'unprocessable entity', 'errors' => (object) $errors], Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /** @param array<string, mixed> $errors */
    public static function tooManyRequests(?string $message = null, array $errors = []): JsonResponse
    {
        return response()->json(['message' => $message ?: 'too many requests', 'errors' => (object) $errors], Response::HTTP_TOO_MANY_REQUESTS);
    }

    /** @param array<string, mixed> $errors */
    public static function gone(?string $message = null, array $errors = []): JsonResponse
    {
        return response()->json(['message' => $message ?: 'resource gone', 'errors' => (object) $errors], Response::HTTP_GONE);
    }

    /** @param array<string, mixed> $data */
    public static function teapot(?string $message = null, array $data = []): JsonResponse
    {
        return response()->json(['message' => $message ?: "I'm a teapot", 'data' => (object) $data], Response::HTTP_I_AM_A_TEAPOT);
    }
}
