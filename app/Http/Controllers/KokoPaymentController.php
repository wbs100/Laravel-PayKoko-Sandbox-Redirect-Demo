<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class KokoPaymentController extends Controller
{
    public function handleResponse(Request $request)
    {
        // Get all POST data from Koko
        $responseData = $request->all();

        // 🔥 Log the full response (Laravel will save it to storage/logs/laravel.log)
        Log::info('Koko Payment Response:', $responseData);

        // Optional: Save to database or check signature
        // Example: Payment::create(['data' => json_encode($responseData)]);

        // Send a response back to Koko
        return response()->json(['status' => 'ok']);
    }
}
