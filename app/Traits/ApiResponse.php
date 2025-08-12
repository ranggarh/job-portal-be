<?php

namespace App\Traits;

trait ApiResponse {
    protected function success($message, $data = [], $status = 200) {
        return response()->json([
            'status' => $status,
            'message' => $message,
            'data' => $data
        ], $status);
    }

    protected function error($message, $status = 500, $data = []) {
        return response()->json([
            'status' => $status,
            'message' => $message,
            'data' => $data
        ], $status);
    }
}
