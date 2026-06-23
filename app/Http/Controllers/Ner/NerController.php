<?php

namespace App\Http\Controllers\Ner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class NerController extends Controller
{
    public function predict(Request $request)
    {
        $validated = $request->validate([
            'text' => 'required|string',
        ]);

        $baseUrl = rtrim(config('services.ner_api.base_url', 'http://127.0.0.1:8001'), '/');
        $endpoint = $baseUrl . '/predict';

        $response = Http::timeout(30)->post($endpoint, [
            'text' => $validated['text'],
        ]);

        if (!$response->successful()) {
            return response()->json([
                'message' => 'NER API gagal dihubungi.',
                'status' => $response->status(),
            ], 502);
        }

        return response()->json($response->json());
    }
}
