<?php

namespace App\Http\Traits;

trait HandlesExceptions
{
    private function handleException($e){
        # future - can log and save it in DB
        return response()->json([
            'message' => $e->getMessage()
        ], 400);
    }
}
