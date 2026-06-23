<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenAiDiagnosisService
{
    /**
     * @param  string  $text        Teks medis hasil ekstraksi
     * @param  array   $patientData Data pasien: nama, umur, jenis_kelamin, tinggi_badan (cm), berat_badan (kg)
     */
    public function diagnose(string $text, array $patientData = []): array
    {
        $apiKey = config('services.openai.api_key');
        $model = config('services.openai.model', 'gpt-4.1-mini');
        $baseUrl = rtrim(config('services.openai.base_url', 'https://api.openai.com/v1'), '/');
        $timeout = (int) config('services.openai.timeout', 30);

        if (!$apiKey) {
            throw new RuntimeException('OpenAI API key belum diatur.');
        }

        $patientSection = $this->buildPatientSection($patientData);

        $system =
            'Anda adalah sistem pendukung keputusan klinis (Clinical Decision Support System) berbasis kecerdasan buatan. '
            . 'Output Anda akan dibaca langsung oleh dokter sebagai bahan pertimbangan diagnostik dan terapeutik, '
            . 'sehingga harus menggunakan terminologi medis yang akurat, berbasis bukti ilmiah (evidence-based medicine), '
            . 'dan mengacu pada panduan klinis terkini (PDPI, PAPDI, IDI, WHO, atau guideline internasional relevan). '
            . 'Selalu sertakan data antropometri dan status gizi pasien dalam analisis klinis jika tersedia. '
            . 'Output harus berupa JSON valid tanpa teks atau markdown tambahan.';

        $user =
            $patientSection
            . "=== DATA KLINIS PASIEN ===\n"
            . $text
            . "\n\n"
            . "Format output JSON yang diharapkan:\n"
            . '{"disease_name": "...", "possible_diseases": ["..."], "description": "...", "recommendations": ["..."]}'
            . "\n\nKetentuan ketat:\n"
            . "- disease_name: Nama diagnosis utama yang paling mungkin. Gunakan nomenklatur medis standar (ICD-10 compatible). Singkat, spesifik, dan dapat dikenali secara klinis.\n"
            . "- possible_diseases: Array 3–6 diagnosis banding (differential diagnosis) yang relevan secara klinis, disusun berdasarkan probabilitas dari tertinggi ke terendah. Jangan mengulang disease_name. Sertakan alasan singkat dalam tanda kurung jika membantu diferensiasi.\n"
            . "- description: Ringkasan 3–5 kalimat dalam bahasa Indonesia yang mencakup: (1) justifikasi diagnosis utama berdasarkan temuan klinis dan data pasien, (2) relevansi status antropometri/BMI terhadap kondisi, (3) mekanisme patofisiologi singkat yang relevan.\n"
            . "- recommendations: Array 8–12 poin rekomendasi klinis berbasis bukti yang diperuntukkan bagi dokter pemeriksa, bukan pasien. Gunakan bahasa medis profesional. Setiap poin harus mencakup salah satu dari:\n"
            . "  * Pemeriksaan penunjang yang direkomendasikan (laboratorium, radiologi, atau penunjang lain) beserta alasan klinisnya\n"
            . "  * Pilihan farmakoterapi lini pertama sesuai guideline (nama generik, golongan obat, indikasi), tanpa menyebutkan dosis spesifik\n"
            . "  * Tatalaksana non-farmakologis berbasis bukti (diet terapeutik, modifikasi gaya hidup, rehabilitasi)\n"
            . "  * Pertimbangan konsultasi spesialis atau rujukan jika diperlukan\n"
            . "  * Red flags / tanda bahaya yang memerlukan eskalasi tatalaksana segera (rawat inap, IGD, atau ICU)\n"
            . "  * Monitoring parameter klinis yang perlu dipantau selama tatalaksana\n"
            . "  * Pertimbangan khusus terkait profil pasien (usia, BMI, jenis kelamin, komorbiditas potensial)\n"
            . "- Gunakan bahasa yang objektif dan berbasis evidence (hindari pernyataan absolut tanpa dasar ilmiah).\n"
            . "- Output JSON saja (tanpa markdown, code block, atau teks di luar JSON).";

        $response = Http::timeout($timeout)
            ->withToken($apiKey)
            ->post($baseUrl . '/chat/completions', [
                'model'       => $model,
                'temperature' => 0.2,
                'messages'    => [
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user',   'content' => $user],
                ],
            ]);

        if (!$response->successful()) {
            throw new RuntimeException('OpenAI error: ' . $response->body());
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $parsed  = $this->parseJsonPayload($content);

        $diseaseName = trim((string) ($parsed['disease_name'] ?? ''));
        $description = trim((string) ($parsed['description'] ?? ''));

        $diagnosis = $description;
        if ($diseaseName !== '') {
            $diagnosis = $description !== ''
                ? "Diagnosis Utama: {$diseaseName}. {$description}"
                : "Diagnosis Utama: {$diseaseName}.";
        }

        return [
            'disease_name'      => $diseaseName,
            'possible_diseases' => $this->normalizePossibleDiseases($parsed['possible_diseases'] ?? []),
            'diagnosis'         => trim($diagnosis),
            'recommendations'   => $this->normalizeRecommendations($parsed['recommendations'] ?? []),
        ];
    }

    /**
     * Bangun bagian profil pasien untuk disertakan di prompt.
     */
    private function buildPatientSection(array $patientData): string
    {
        if (empty($patientData)) {
            return '';
        }

        $nama          = $patientData['nama']          ?? null;
        $umur          = isset($patientData['umur'])          ? (int) $patientData['umur']          : null;
        $jenisKelamin  = $patientData['jenis_kelamin'] ?? null;
        $tinggiBadan   = isset($patientData['tinggi_badan'])  ? (float) $patientData['tinggi_badan']  : null;
        $beratBadan    = isset($patientData['berat_badan'])   ? (float) $patientData['berat_badan']   : null;

        $lines = ["=== PROFIL PASIEN ==="];

        if ($nama)         $lines[] = "Nama            : {$nama}";
        if ($umur !== null) $lines[] = "Usia            : {$umur} tahun";
        if ($jenisKelamin) $lines[] = "Jenis Kelamin   : " . ucfirst($jenisKelamin);
        if ($tinggiBadan)  $lines[] = "Tinggi Badan    : {$tinggiBadan} cm";
        if ($beratBadan)   $lines[] = "Berat Badan     : {$beratBadan} kg";

        if ($tinggiBadan && $beratBadan && $tinggiBadan > 0) {
            $tinggiM = $tinggiBadan / 100;
            $bmi     = round($beratBadan / ($tinggiM * $tinggiM), 2);
            $bmiKategori = $this->getBmiCategory($bmi);
            $lines[] = "IMT (BMI)       : {$bmi} kg/m² ({$bmiKategori})";
        }

        $lines[] = ''; // baris kosong sebagai pemisah
        return implode("\n", $lines) . "\n";
    }

    /**
     * Kategori BMI berdasarkan klasifikasi WHO untuk populasi Asia.
     */
    private function getBmiCategory(float $bmi): string
    {
        return match (true) {
            $bmi < 18.5 => 'Underweight (Berat Badan Kurang)',
            $bmi < 23.0 => 'Normal',
            $bmi < 25.0 => 'Overweight (Kelebihan Berat Badan)',
            $bmi < 30.0 => 'Obese I (Obesitas Tingkat I)',
            default     => 'Obese II (Obesitas Tingkat II)',
        };
    }

    private function parseJsonPayload(string $content): array
    {
        $trimmed = trim($content);
        $cleaned = preg_replace('/^```(?:json)?|```$/m', '', $trimmed);
        $decoded = json_decode($cleaned, true);

        if (is_array($decoded)) {
            return $decoded;
        }

        if (preg_match('/{.*}/s', $cleaned, $match)) {
            $decoded = json_decode($match[0], true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return [];
    }

    private function normalizeRecommendations($value): array
    {
        if (!is_array($value)) {
            return [];
        }

        $normalized = array_values(array_filter(array_map('strval', $value), function ($item) {
            return trim($item) !== '';
        }));

        return $normalized;
    }

    private function normalizePossibleDiseases($value): array
    {
        if (!is_array($value)) {
            return [];
        }

        $normalized = array_values(array_filter(array_map('strval', $value), function ($item) {
            return trim($item) !== '';
        }));

        return $normalized;
    }
}
