@extends('layouts.master')

@section('title', 'Riwayat Ekstraksi')
@section('meta-tag')
    <meta name="description" content="Daftar data ekstraksi teks medis">
@endsection

@section('subtitle', 'Riwayat ekstraksi teks medis dan validasi dokumen')

@section('content')
<section class="section">

    {{-- ── HERO ── --}}
    <div class="idx-hero mb-4">
        <div class="d-flex align-items-center gap-3">
            <div style="width:44px;height:44px;border-radius:11px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="bi bi-database fs-4"></i>
            </div>
            <div>
                <div class="fw-bold fs-5">Riwayat Ekstraksi</div>
                <div style="opacity:.75;font-size:.85rem">Daftar seluruh hasil ekstraksi teks medis tersimpan</div>
            </div>
        </div>
    </div>

    {{-- ── FILTER CARD ── --}}
    <div class="idx-filter-card mb-4">
        <form method="GET" class="d-flex flex-wrap gap-3 align-items-end">
            <div style="flex:1;min-width:220px">
                <label for="pasien_id" class="form-label small fw-semibold text-muted text-uppercase" style="letter-spacing:.5px">
                    <i class="bi bi-person me-1"></i>Filter Pasien
                </label>
                <select id="pasien_id" name="pasien_id" class="form-select idx-select">
                    <option value="">— Semua pasien —</option>
                    @foreach(($pasiens ?? []) as $pasien)
                        <option value="{{ $pasien->id }}" {{ (string) $pasienId === (string) $pasien->id ? 'selected' : '' }}>
                            {{ $pasien->nama }}{{ $pasien->no_rekam_medis ? ' · RM ' . $pasien->no_rekam_medis : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn idx-btn-apply">
                    <i class="bi bi-funnel me-1"></i>Terapkan
                </button>
                <a href="{{ route('data-ekstraksi.index') }}" class="btn idx-btn-reset">
                    <i class="bi bi-x-lg me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>

    {{-- ── TABLE CARD ── --}}
    <div class="idx-table-card">
        <div class="idx-table-header">
            <div>
                <span class="fw-semibold text-dark" style="font-size:.93rem"><i class="bi bi-list-ul me-2 text-primary"></i>Daftar Ekstraksi</span>
            </div>
            <span class="idx-count-badge">{{ $items->total() }} data</span>
        </div>

        <div class="table-responsive">
            <table class="table idx-table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="width:50px">#</th>
                        <th>Pasien</th>
                        <th>Diagnosis Utama</th>
                        <th>Cuplikan Teks</th>
                        <th>Dibuat</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($items as $index => $item)
                    <tr class="idx-row">
                        <td class="ps-4 text-muted" style="font-size:.82rem">{{ $items->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-semibold text-dark" style="font-size:.88rem">{{ $item->pasien->nama ?? $item->nama ?? '-' }}</div>
                            @if($item->pasien?->no_rekam_medis)
                                <div class="small text-muted">RM {{ $item->pasien->no_rekam_medis }}</div>
                            @endif
                        </td>
                        <td>
                            @if($item->disease_name)
                                <span class="idx-disease-badge">{{ $item->disease_name }}</span>
                            @else
                                <span class="idx-no-diagnosis">
                                    <i class="bi bi-clock me-1"></i>Belum didiagnosis
                                </span>
                            @endif
                        </td>
                        <td style="max-width:280px">
                            <span class="text-muted" style="font-size:.85rem;line-height:1.5">
                                {{ \Illuminate\Support\Str::limit($item->original_text, 90) }}
                            </span>
                        </td>
                        <td>
                            <div style="font-size:.83rem;color:#64748b">{{ $item->created_at->format('d M Y') }}</div>
                            <div style="font-size:.78rem;color:#94a3b8">{{ $item->created_at->format('H:i') }}</div>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('data-ekstraksi.show', $item) }}" class="btn idx-btn-detail">
                                <i class="bi bi-eye me-1"></i>Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="d-flex flex-column align-items-center justify-content-center py-5 text-muted">
                                <div style="width:56px;height:56px;border-radius:14px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;margin-bottom:.75rem">
                                    <i class="bi bi-inbox fs-2" style="opacity:.35"></i>
                                </div>
                                <div class="fw-semibold mb-1">Belum ada data ekstraksi</div>
                                <div class="small">Mulai ekstraksi dari halaman Dashboard</div>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div class="px-4 py-3 border-top" style="border-color:#f1f5f9!important">
                {{ $items->links() }}
            </div>
        @endif
    </div>

</section>
@endsection

@push('styles')
<style>
    /* ── Hero ── */
    .idx-hero{
        background:linear-gradient(135deg,#0f2044 0%,#1d4ed8 60%,#0891b2 100%);
        border-radius:16px;padding:1.5rem 2rem;color:#fff;
        box-shadow:0 8px 32px rgba(15,32,68,.2);
    }

    /* ── Filter card ── */
    .idx-filter-card{
        border:1.5px solid #e2e8f0;border-radius:14px;
        background:#fff;padding:1.25rem 1.5rem;
        box-shadow:0 2px 10px rgba(0,0,0,.04);
    }
    .idx-select{
        border:1.5px solid #e2e8f0!important;border-radius:9px!important;
        font-size:.9rem;
    }
    .idx-btn-apply{
        background:linear-gradient(135deg,#1d4ed8,#0891b2);
        border:none;color:#fff;border-radius:9px;
        font-weight:600;padding:.5rem 1.1rem;font-size:.88rem;
        transition:opacity .2s;
    }
    .idx-btn-apply:hover{opacity:.88;color:#fff}
    .idx-btn-reset{
        border:1.5px solid #e2e8f0;color:#64748b;
        border-radius:9px;font-weight:500;
        padding:.5rem 1.1rem;font-size:.88rem;
        background:#fff;transition:all .2s;
    }
    .idx-btn-reset:hover{background:#f1f5f9;border-color:#cbd5e1}

    /* ── Table card ── */
    .idx-table-card{
        border:1.5px solid #e2e8f0;border-radius:14px;
        background:#fff;box-shadow:0 2px 10px rgba(0,0,0,.04);
        overflow:hidden;
    }
    .idx-table-header{
        padding:.85rem 1.5rem;
        border-bottom:1px solid #f1f5f9;
        display:flex;align-items:center;justify-content:space-between;
    }
    .idx-count-badge{
        background:#f1f5f9;border-radius:999px;
        padding:3px 12px;font-size:.78rem;color:#64748b;font-weight:500;
    }

    /* ── Table ── */
    .idx-table thead th{
        background:#f8fafc;font-size:.74rem;
        text-transform:uppercase;letter-spacing:.6px;
        color:#64748b;border-bottom:1.5px solid #e2e8f0;
        padding:.75rem .75rem;font-weight:600;
    }
    .idx-row td{
        padding:.75rem .75rem;vertical-align:middle;
        border-bottom:1px solid #f8fafc;
    }
    .idx-row:last-child td{border-bottom:none}
    .idx-row:hover td{background:#fafbff}

    /* ── Disease badge ── */
    .idx-disease-badge{
        background:linear-gradient(135deg,#dbeafe,#e0f2fe);
        color:#1e40af;border:1px solid #bfdbfe;
        border-radius:7px;padding:3px 10px;
        font-size:.78rem;font-weight:600;
        display:inline-block;
    }
    .idx-no-diagnosis{
        color:#94a3b8;font-size:.8rem;font-style:italic;
    }

    /* ── Detail button ── */
    .idx-btn-detail{
        border:1.5px solid #dbeafe;color:#1d4ed8;
        border-radius:8px;font-size:.8rem;font-weight:600;
        padding:4px 12px;background:#eff6ff;
        transition:all .18s;
    }
    .idx-btn-detail:hover{background:#1d4ed8;color:#fff;border-color:#1d4ed8}
</style>
@endpush
