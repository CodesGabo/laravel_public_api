<?php

namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Services\ApiResponse;

class MainController extends Controller
{
    public function status()
    {
        return ApiResponse::sucess([
            'currentStatusString' => 'Api is Runnig',
            'serverDate' => now()->toDateString(),
            'serverTime' => now()->toTimeString(),
            'serverTimestamp' => now()->timestamp,
            'serverTimezone' => now()->timezoneName,
            'apiVersion' => 'v1'
        ]);
    }
}
