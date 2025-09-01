<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;

class ProviderNotFoundException extends Exception
{
    protected $message = 'Поставщик не найден или недоступен.';

    public function render(Request $request): Response|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'error' => 'Provider not found',
                'message' => $this->message
            ], 404);
        }

        return response()->view('errors.404', [], 404);
    }
}
