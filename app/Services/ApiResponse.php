<?php

namespace App\Services;

class ApiResponse
{
    public static function sucess($data, $message = 'Sucess', $code = 200)
    {
        return response()->json([
            'status' => 'sucess',
            'message' => $message,
            'data' => $data,
        ],$code);
    }

    public static function error($message = 'An error occurred',$code = 400, $errors = [])
    {
        return response()->json([
            'status' => 'error',
            'message' => $message, 
            'errors' => $errors  
        ],$code);
    }
}