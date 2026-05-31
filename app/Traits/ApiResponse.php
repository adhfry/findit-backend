<?php
namespace App\Traits;

trait ApiResponse
{
    protected function sendResponse($data, $message, $code = 200)
    {
        return response()->json([
            'status'  => 'success',
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    protected function sendError($message, $code = 404, $errors = [])
    {
        $response = [
            'status'  => 'error',
            'message' => $message,
        ];

        if (! empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }
}
