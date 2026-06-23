<?php

namespace App\Http\Controllers\DataEkstraksi;

use App\Http\Controllers\Controller;
use App\Models\DataEkstraksi;
use App\Models\Pasien;
use App\Services\OpenAiDiagnosisService;
use Illuminate\Http\Request;
use Throwable;

class DataEkstraksiController extends Controller
{
    public function index(Request $request)
    {
        $pasienId = $request->query('pasien_id');

        $items = DataEkstraksi::query()
            ->with('pasien')
            ->when($pasienId, function ($query) use ($pasienId) {
                $query->where('pasien_id', $pasienId);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $pasiens = Pasien::query()
            ->orderBy('nama')
            ->get();

        return view('pages.data-ekstraksi.index', compact('items', 'pasiens', 'pasienId'));
    }

    public function show(DataEkstraksi $dataEkstraksi)
    {
        return view('pages.data-ekstraksi.show', [
            'item' => $dataEkstraksi,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'original_text' => 'required|string',
            'response_text' => 'required|array',
        ]);

        $pasien = Pasien::find($validated['pasien_id']);
        $validated['nama'] = $pasien?->nama ?? '';

        $saved = DataEkstraksi::create($validated);

        return response()->json([
            'id' => $saved->id,
            'message' => 'Data ekstraksi tersimpan.',
        ]);
    }

    public function diagnose(DataEkstraksi $dataEkstraksi, OpenAiDiagnosisService $service)
    {
        if ($dataEkstraksi->diagnosis_text) {
            return response()->json([
                'disease_name' => $dataEkstraksi->disease_name,
                'possible_diseases' => $dataEkstraksi->possible_diseases ?? [],
                'diagnosis_text' => $dataEkstraksi->diagnosis_text,
                'drug_recommendations' => $dataEkstraksi->drug_recommendations ?? [],
                'status' => 'exists',
            ]);
        }

        $processedText = $this->getProcessedText($dataEkstraksi);
        if (!$processedText) {
            return response()->json([
                'message' => 'Teks hasil olahan tidak tersedia untuk diagnosis.',
            ], 422);
        }

        $pasien      = $dataEkstraksi->pasien;
        $patientData = $pasien ? [
            'nama'         => $pasien->nama,
            'umur'         => $pasien->umur,
            'jenis_kelamin'=> $pasien->jenis_kelamin,
            'tinggi_badan' => $pasien->tinggi_badan,
            'berat_badan'  => $pasien->berat_badan,
        ] : [];

        try {
            $result = $service->diagnose($processedText, $patientData);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Gagal memproses diagnosis.',
            ], 500);
        }

        if ($result['diagnosis'] === '') {
            return response()->json([
                'message' => 'Diagnosis tidak tersedia.',
            ], 422);
        }

        $dataEkstraksi->update([
            'disease_name' => $result['disease_name'] ?? null,
            'possible_diseases' => $result['possible_diseases'] ?? [],
            'diagnosis_text' => $result['diagnosis'],
            'drug_recommendations' => $result['recommendations'],
        ]);

        return response()->json([
            'disease_name' => $dataEkstraksi->disease_name,
            'possible_diseases' => $dataEkstraksi->possible_diseases ?? [],
            'diagnosis_text' => $dataEkstraksi->diagnosis_text,
            'drug_recommendations' => $dataEkstraksi->drug_recommendations ?? [],
            'status' => 'created',
        ]);
    }

    private function getProcessedText(DataEkstraksi $dataEkstraksi): ?string
    {
        $payload = $dataEkstraksi->response_text ?? [];
        $keys = [
            'processed_text',
            'cleaned_text',
            'normalized_text',
            'text',
            'input_text',
            'preprocessed_text',
        ];

        foreach ($keys as $key) {
            $value = data_get($payload, $key);
            if (is_string($value) && trim($value) !== '') {
                return $value;
            }
        }

        return null;
    }
}
