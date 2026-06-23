@php $isEdit = isset($pasien); @endphp

<div class="row g-3">

    {{-- ── Identitas ── --}}
    <div class="col-12">
        <div class="form-section-label">
            <i class="bi bi-person-badge me-2 text-primary"></i>Identitas Pasien
        </div>
    </div>

    <div class="col-12 col-md-6">
        <label for="no_rekam_medis" class="form-label pas-label">No Rekam Medis</label>
        <div class="input-group-custom">
            <span class="input-prefix"><i class="bi bi-card-text"></i></span>
            <input id="no_rekam_medis" name="no_rekam_medis" type="text"
                class="form-control pas-input @error('no_rekam_medis') is-invalid @enderror"
                value="{{ old('no_rekam_medis', $pasien->no_rekam_medis ?? '') }}"
                placeholder="Contoh: RM-2026-001">
        </div>
        @error('no_rekam_medis')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="nama" class="form-label pas-label">Nama Lengkap <span class="text-danger">*</span></label>
        <div class="input-group-custom">
            <span class="input-prefix"><i class="bi bi-person"></i></span>
            <input id="nama" name="nama" type="text"
                class="form-control pas-input @error('nama') is-invalid @enderror"
                value="{{ old('nama', $pasien->nama ?? '') }}"
                placeholder="Contoh: Siti Aisyah">
        </div>
        @error('nama')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>

    {{-- ── Demografi ── --}}
    <div class="col-12 mt-2">
        <div class="form-section-label">
            <i class="bi bi-person-vcard me-2 text-primary"></i>Data Demografi
        </div>
    </div>

    <div class="col-12 col-md-4">
        <label for="jenis_kelamin" class="form-label pas-label">Jenis Kelamin</label>
        <select id="jenis_kelamin" name="jenis_kelamin"
            class="form-select pas-input @error('jenis_kelamin') is-invalid @enderror">
            <option value="">— Pilih —</option>
            @foreach(['Laki-laki', 'Perempuan'] as $option)
                <option value="{{ $option }}"
                    {{ old('jenis_kelamin', $pasien->jenis_kelamin ?? '') === $option ? 'selected' : '' }}>
                    {{ $option }}
                </option>
            @endforeach
        </select>
        @error('jenis_kelamin')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="umur" class="form-label pas-label">Usia (tahun)</label>
        <div class="input-group-custom">
            <span class="input-prefix"><i class="bi bi-calendar3"></i></span>
            <input id="umur" name="umur" type="number" min="0" max="150"
                class="form-control pas-input @error('umur') is-invalid @enderror"
                value="{{ old('umur', $pasien->umur ?? '') }}"
                placeholder="Contoh: 35">
            <span class="input-suffix">th</span>
        </div>
        @error('umur')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="no_hp" class="form-label pas-label">No HP</label>
        <div class="input-group-custom">
            <span class="input-prefix"><i class="bi bi-telephone"></i></span>
            <input id="no_hp" name="no_hp" type="text"
                class="form-control pas-input @error('no_hp') is-invalid @enderror"
                value="{{ old('no_hp', $pasien->no_hp ?? '') }}"
                placeholder="08xxxxxxxxxx">
        </div>
        @error('no_hp')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>

    {{-- ── Antropometri ── --}}
    <div class="col-12 mt-2">
        <div class="form-section-label">
            <i class="bi bi-rulers me-2 text-primary"></i>Antropometri
        </div>
    </div>

    <div class="col-12 col-md-4">
        <label for="tinggi_badan" class="form-label pas-label">Tinggi Badan</label>
        <div class="input-group-custom">
            <span class="input-prefix"><i class="bi bi-arrows-vertical"></i></span>
            <input id="tinggi_badan" name="tinggi_badan" type="number" step="0.1" min="0" max="300"
                class="form-control pas-input @error('tinggi_badan') is-invalid @enderror"
                value="{{ old('tinggi_badan', $pasien->tinggi_badan ?? '') }}"
                placeholder="Contoh: 165"
                oninput="calcBmi()">
            <span class="input-suffix">cm</span>
        </div>
        @error('tinggi_badan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="berat_badan" class="form-label pas-label">Berat Badan</label>
        <div class="input-group-custom">
            <span class="input-prefix"><i class="bi bi-speedometer2"></i></span>
            <input id="berat_badan" name="berat_badan" type="number" step="0.1" min="0" max="500"
                class="form-control pas-input @error('berat_badan') is-invalid @enderror"
                value="{{ old('berat_badan', $pasien->berat_badan ?? '') }}"
                placeholder="Contoh: 60"
                oninput="calcBmi()">
            <span class="input-suffix">kg</span>
        </div>
        @error('berat_badan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-4">
        <label class="form-label pas-label">IMT (BMI)</label>
        <div class="bmi-display" id="bmi-display">
            <span id="bmi-value" class="bmi-value">—</span>
            <span id="bmi-label" class="bmi-cat"></span>
        </div>
        <div class="small text-muted mt-1" style="font-size:.75rem">Dihitung otomatis</div>
    </div>

    {{-- ── Alamat ── --}}
    <div class="col-12 mt-2">
        <div class="form-section-label">
            <i class="bi bi-geo-alt me-2 text-primary"></i>Lokasi
        </div>
    </div>

    <div class="col-12">
        <label for="alamat" class="form-label pas-label">Alamat</label>
        <textarea id="alamat" name="alamat" rows="2"
            class="form-control pas-input @error('alamat') is-invalid @enderror"
            placeholder="Alamat lengkap pasien">{{ old('alamat', $pasien->alamat ?? '') }}</textarea>
        @error('alamat')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
</div>

<div class="d-flex gap-2 mt-4 pt-3" style="border-top:1px solid #f1f5f9">
    <button type="submit" class="btn pas-btn-submit">
        <i class="bi bi-{{ $isEdit ? 'floppy' : 'person-plus' }} me-2"></i>
        {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Pasien' }}
    </button>
    <a href="{{ route('pasien.index') }}" class="btn pas-btn-cancel">
        <i class="bi bi-x-lg me-1"></i>Batal
    </a>
</div>

@push('styles')
<style>
    .form-section-label{
        font-size:.75rem;font-weight:700;color:#94a3b8;
        text-transform:uppercase;letter-spacing:.7px;
        padding-bottom:.4rem;border-bottom:1px solid #f1f5f9;
        margin-bottom:.25rem;
    }
    .pas-label{
        font-size:.83rem;font-weight:600;color:#475569;margin-bottom:.4rem;
    }
    .pas-input{
        border:1.5px solid #e2e8f0!important;border-radius:9px!important;
        font-size:.9rem;background:#fff!important;
        transition:border-color .2s,box-shadow .2s;
    }
    .pas-input:focus{
        border-color:#1d4ed8!important;
        box-shadow:0 0 0 3px rgba(29,78,216,.08)!important;
    }
    .input-group-custom{
        display:flex;align-items:center;
        border:1.5px solid #e2e8f0;border-radius:9px;overflow:hidden;
        background:#fff;transition:border-color .2s,box-shadow .2s;
    }
    .input-group-custom:focus-within{
        border-color:#1d4ed8;box-shadow:0 0 0 3px rgba(29,78,216,.08);
    }
    .input-prefix,.input-suffix{
        padding:0 10px;color:#94a3b8;font-size:.85rem;
        background:#f8fafc;white-space:nowrap;
        border:none;
    }
    .input-prefix{border-right:1px solid #e2e8f0}
    .input-suffix{border-left:1px solid #e2e8f0;font-size:.8rem}
    .input-group-custom .form-control{
        border:none!important;border-radius:0!important;
        box-shadow:none!important;background:transparent!important;
    }

    /* BMI display */
    .bmi-display{
        border:1.5px solid #e2e8f0;border-radius:9px;
        background:#f8fafc;padding:.55rem 1rem;
        display:flex;align-items:center;gap:8px;min-height:42px;
    }
    .bmi-value{font-weight:700;font-size:1rem;color:#1d4ed8}
    .bmi-cat{font-size:.75rem;color:#64748b}

    /* Buttons */
    .pas-btn-submit{
        background:linear-gradient(135deg,#1d4ed8,#0891b2);
        border:none;color:#fff;border-radius:9px;
        font-weight:600;padding:.6rem 1.4rem;transition:opacity .2s;
    }
    .pas-btn-submit:hover{opacity:.88;color:#fff}
    .pas-btn-cancel{
        border:1.5px solid #e2e8f0;color:#64748b;border-radius:9px;
        font-weight:500;padding:.6rem 1.2rem;background:#fff;transition:all .2s;
    }
    .pas-btn-cancel:hover{background:#f1f5f9;border-color:#cbd5e1}
</style>
@endpush

@push('scripts')
<script>
function calcBmi() {
    const tb = parseFloat(document.getElementById('tinggi_badan').value);
    const bb = parseFloat(document.getElementById('berat_badan').value);
    const valEl = document.getElementById('bmi-value');
    const catEl = document.getElementById('bmi-label');
    const box   = document.getElementById('bmi-display');

    if (tb > 0 && bb > 0) {
        const bmi = bb / Math.pow(tb / 100, 2);
        valEl.textContent = bmi.toFixed(1) + ' kg/m²';

        let cat, color;
        if      (bmi < 18.5) { cat = 'Underweight'; color = '#f59e0b'; }
        else if (bmi < 23.0) { cat = 'Normal';      color = '#16a34a'; }
        else if (bmi < 25.0) { cat = 'Overweight';  color = '#f97316'; }
        else if (bmi < 30.0) { cat = 'Obese I';     color = '#dc2626'; }
        else                  { cat = 'Obese II';    color = '#7f1d1d'; }

        catEl.textContent = cat;
        valEl.style.color = color;
        box.style.borderColor = color + '44';
    } else {
        valEl.textContent = '—';
        catEl.textContent = '';
        valEl.style.color = '#1d4ed8';
        box.style.borderColor = '#e2e8f0';
    }
}
// Init on edit page
document.addEventListener('DOMContentLoaded', calcBmi);
</script>
@endpush
