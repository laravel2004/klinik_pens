<?php

namespace App\Http\Controllers\Speech;

use App\Http\Controllers\Controller;
use Google\Cloud\Speech\V1\RecognitionAudio;
use Google\Cloud\Speech\V1\RecognitionConfig;
use Google\Cloud\Speech\V1\RecognitionConfig\AudioEncoding;
use Google\Cloud\Speech\V1\SpeechClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SpeechToTextController extends Controller
{
    public function transcribe(Request $request)
    {
        $validated = $request->validate([
            'audio' => 'required|file|max:20480|mimes:wav,flac,ogg,oga,opus,webm,mp3,m4a',
        ]);

        $file = $validated['audio'];
        $content = file_get_contents($file->getRealPath());

        $encoding = $this->resolveEncoding(
            (string) $file->getClientOriginalExtension(),
            (string) $file->getClientMimeType()
        );

        try {
            $speech = new SpeechClient();

            $config = new RecognitionConfig([
                'encoding' => $encoding,
                'language_code' => config('services.google_speech.language', 'id-ID'),
                'enable_automatic_punctuation' => true,
                'model' => config('services.google_speech.model', 'latest_long'),
            ]);

            $audio = new RecognitionAudio([
                'content' => $content,
            ]);

            $response = $speech->recognize($config, $audio);
            $speech->close();

            $transcript = '';
            $confidence = null;

            foreach ($response->getResults() as $result) {
                $alternatives = $result->getAlternatives();
                if ($alternatives->count() > 0) {
                    $top = $alternatives[0];
                    $transcript .= $top->getTranscript() . ' ';
                    $confidence = $top->getConfidence();
                }
            }

            return response()->json([
                'transcript' => trim($transcript),
                'confidence' => $confidence ? round($confidence * 100, 2) : null,
            ]);
        } catch (\Throwable $e) {
            Log::error('Google Speech-to-Text failed', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Transkripsi gagal. Cek konfigurasi Google Speech-to-Text.',
            ], 500);
        }
    }

    private function resolveEncoding(string $extension, string $mimeType): int
    {
        $extension = strtolower($extension);
        $mimeType = strtolower($mimeType);

        if (in_array($extension, ['wav', 'wave'], true) || str_contains($mimeType, 'wav')) {
            return AudioEncoding::LINEAR16;
        }
        if (in_array($extension, ['flac'], true) || str_contains($mimeType, 'flac')) {
            return AudioEncoding::FLAC;
        }
        if (in_array($extension, ['ogg', 'oga', 'opus'], true) || str_contains($mimeType, 'ogg')) {
            return AudioEncoding::OGG_OPUS;
        }
        if (in_array($extension, ['webm'], true) || str_contains($mimeType, 'webm')) {
            return AudioEncoding::WEBM_OPUS;
        }
        if (in_array($extension, ['mp3'], true) || str_contains($mimeType, 'mp3')) {
            return AudioEncoding::MP3;
        }
        if (in_array($extension, ['m4a'], true) || str_contains($mimeType, 'm4a')) {
            return AudioEncoding::MP3;
        }

        return AudioEncoding::ENCODING_UNSPECIFIED;
    }
}
