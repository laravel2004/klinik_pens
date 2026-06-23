<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DataEkstraksi;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->get('search', ''));

        $items = Pasien::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('no_rekam_medis', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->appends(['search' => $search]);

        return view('pages.pasien.index', compact('items', 'search'));
    }

    public function create()
    {
        return view('pages.pasien.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validatePayload($request);

        Pasien::create($validated);

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function edit(Pasien $pasien)
    {
        return view('pages.pasien.edit', compact('pasien'));
    }

    public function update(Request $request, Pasien $pasien)
    {
        $validated = $this->validatePayload($request, $pasien->id);

        $pasien->update($validated);

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Pasien $pasien)
    {
        $pasien->delete();

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }

    public function history(Pasien $pasien)
    {
        $items = DataEkstraksi::query()
            ->where('pasien_id', $pasien->id)
            ->latest()
            ->paginate(10);

        return view('pages.pasien.history', compact('pasien', 'items'));
    }

    private function validatePayload(Request $request, ?int $pasienId = null): array
    {
        return $request->validate([
            'no_rekam_medis' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('pasiens', 'no_rekam_medis')->ignore($pasienId),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'umur' => ['required', 'integer', 'min:0', 'max:150'],
            'tinggi_badan' => ['required', 'numeric', 'min:0', 'max:300'],
            'berat_badan' => ['required', 'numeric', 'min:0', 'max:500'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ]);
    }
}
