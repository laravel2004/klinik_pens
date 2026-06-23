@extends('layouts.master')

@section('title', 'Data Pasien')
@section('meta-tag')
    <meta name="description" content="Daftar pasien klinik">
@endsection

@section('subtitle', 'Data pasien klinik dan informasi terkait')

@section('content')
<section class="section">

    {{-- ── HERO ── --}}
    <div class="pas-hero mb-4">
        <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
            <div class="d-flex align-items-center gap-3">
                <div style="width:44px;height:44px;border-radius:11px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="bi bi-people fs-4"></i>
                </div>
                <div>
                    <div class="fw-bold fs-5">Data Pasien</div>
                    <div style="opacity:.75;font-size:.84rem">Kelola data pasien klinik</div>
                </div>
            </div>
            <a href="{{ route('pasien.create') }}" class="btn pas-btn-add">
                <i class="bi bi-plus-lg me-1"></i>Tambah Pasien
            </a>
        </div>
    </div>

    {{-- ── SUCCESS ALERT ── --}}
    @if(session('success'))
        <div class="pas-alert-success mb-3">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    {{-- ── SEARCH FILTER ── --}}
    <div class="pas-filter-card mb-4">
        <form method="GET" action="{{ route('pasien.index') }}" class="d-flex flex-wrap gap-3 align-items-end">
            <div style="flex:1;min-width:220px">
                <label for="search" class="form-label small fw-semibold text-muted text-uppercase" style="letter-spacing:.5px">
                    <i class="bi bi-search me-1"></i>Cari Pasien
                </label>
                <div class="pas-search-wrap">
                    <i class="bi bi-search pas-search-icon"></i>
                    <input
                        id="search"
                        name="search"
                        type="text"
                        class="form-control pas-search-input"
                        value="{{ $search ?? '' }}"
                        placeholder="Nama pasien atau No. Rekam Medis..."
                        autocomplete="off">
                    @if(!empty($search))
                        <a href="{{ route('pasien.index') }}" class="pas-search-clear" title="Hapus filter">
                            <i class="bi bi-x-circle-fill"></i>
                        </a>
                    @endif
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn pas-btn-apply">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                @if(!empty($search))
                    <a href="{{ route('pasien.index') }}" class="btn pas-btn-reset">
                        <i class="bi bi-x-lg me-1"></i>Reset
                    </a>
                @endif
            </div>
        </form>
        @if(!empty($search))
            <div class="mt-2" style="font-size:.8rem;color:#64748b">
                <i class="bi bi-info-circle me-1"></i>
                Menampilkan <strong>{{ $items->total() }}</strong> hasil untuk
                "<strong>{{ $search }}</strong>"
            </div>
        @endif
    </div>

    {{-- ── TABLE CARD ── --}}
    <div class="pas-table-card">
        <div class="pas-table-header">
            <span class="fw-semibold text-dark" style="font-size:.93rem">
                <i class="bi bi-person-lines-fill me-2 text-primary"></i>Daftar Pasien
            </span>
            <span class="pas-count-badge">{{ $items->total() }} pasien</span>
        </div>

        <div class="table-responsive">
            <table class="table pas-table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="width:50px">#</th>
                        <th>No RM</th>
                        <th>Nama Pasien</th>
                        <th>Kelamin</th>
                        <th>Umur</th>
                        <th>TB / BB</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($items as $index => $item)
                    <tr class="pas-row">
                        <td class="ps-4 text-muted" style="font-size:.82rem">{{ $items->firstItem() + $index }}</td>
                        <td>
                            @if($item->no_rekam_medis)
                                <span class="pas-rm-badge">{{ $item->no_rekam_medis }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark" style="font-size:.9rem">{{ $item->nama }}</div>
                        </td>
                        <td>
                            <span class="pas-gender-badge {{ $item->jenis_kelamin === 'Laki-laki' ? 'male' : 'female' }}">
                                <i class="bi bi-{{ $item->jenis_kelamin === 'Laki-laki' ? 'gender-male' : 'gender-female' }} me-1"></i>
                                {{ $item->jenis_kelamin }}
                            </span>
                        </td>
                        <td style="font-size:.88rem;color:#475569">{{ $item->umur }} th</td>
                        <td>
                            <div style="font-size:.85rem;color:#475569">{{ $item->tinggi_badan }} cm / {{ $item->berat_badan }} kg</div>
                            @php
                                $tb = $item->tinggi_badan;
                                $bb = $item->berat_badan;
                                $bmi = ($tb && $bb && $tb > 0) ? round($bb / pow($tb/100, 2), 1) : null;
                            @endphp
                            @if($bmi)
                                <div style="font-size:.75rem;color:#94a3b8">BMI {{ $bmi }}</div>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('pasien.history', $item) }}" class="btn pas-btn-action secondary">
                                    <i class="bi bi-clock-history"></i>
                                </a>
                                <a href="{{ route('pasien.edit', $item) }}" class="btn pas-btn-action primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('pasien.destroy', $item) }}" method="POST"
                                    onsubmit="return confirm('Hapus data pasien {{ addslashes($item->nama) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn pas-btn-action danger">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="d-flex flex-column align-items-center justify-content-center py-5 text-muted">
                                <div style="width:56px;height:56px;border-radius:14px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;margin-bottom:.75rem">
                                    <i class="bi bi-people fs-2" style="opacity:.35"></i>
                                </div>
                                <div class="fw-semibold mb-1">Belum ada data pasien</div>
                                <div class="small mb-3">Tambahkan pasien pertama untuk memulai</div>
                                <a href="{{ route('pasien.create') }}" class="btn pas-btn-add">
                                    <i class="bi bi-plus-lg me-1"></i>Tambah Pasien
                                </a>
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
    .pas-hero{
        background:linear-gradient(135deg,#0f2044 0%,#1d4ed8 60%,#0891b2 100%);
        border-radius:16px;padding:1.5rem 2rem;color:#fff;
        box-shadow:0 8px 32px rgba(15,32,68,.2);
    }
    .pas-filter-card{
        border:1.5px solid #e2e8f0;border-radius:14px;
        background:#fff;padding:1.1rem 1.5rem;
        box-shadow:0 2px 10px rgba(0,0,0,.04);
    }

    /* Search input wrapper */
    .pas-search-wrap{
        position:relative;display:flex;align-items:center;
    }
    .pas-search-icon{
        position:absolute;left:12px;color:#94a3b8;font-size:.88rem;pointer-events:none;z-index:2;
    }
    .pas-search-input{
        border:1.5px solid #e2e8f0!important;border-radius:10px!important;
        padding-left:36px!important;padding-right:36px!important;
        font-size:.9rem;background:#fff!important;
        transition:border-color .2s,box-shadow .2s;
    }
    .pas-search-input:focus{
        border-color:#1d4ed8!important;
        box-shadow:0 0 0 3px rgba(29,78,216,.08)!important;
    }
    .pas-search-clear{
        position:absolute;right:10px;color:#94a3b8;font-size:.95rem;
        display:flex;align-items:center;text-decoration:none;
        transition:color .15s;
    }
    .pas-search-clear:hover{color:#dc2626}

    .pas-btn-apply{
        background:linear-gradient(135deg,#1d4ed8,#0891b2);
        border:none;color:#fff;border-radius:9px;
        font-weight:600;padding:.5rem 1.1rem;font-size:.88rem;
        transition:opacity .2s;
    }
    .pas-btn-apply:hover{opacity:.88;color:#fff}
    .pas-btn-reset{
        border:1.5px solid #e2e8f0;color:#64748b;
        border-radius:9px;font-weight:500;
        padding:.5rem 1.1rem;font-size:.88rem;
        background:#fff;transition:all .2s;
    }
    .pas-btn-reset:hover{background:#f1f5f9;border-color:#cbd5e1}

    .pas-btn-add{
        background:rgba(255,255,255,.2);color:#fff;border:1.5px solid rgba(255,255,255,.3);
        border-radius:9px;font-weight:600;padding:.5rem 1.1rem;font-size:.88rem;
        transition:all .2s;backdrop-filter:blur(4px);
    }
    .pas-btn-add:hover{background:rgba(255,255,255,.3);color:#fff}

    .pas-alert-success{
        background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:10px;
        color:#166534;padding:.75rem 1rem;font-size:.9rem;
    }

    .pas-table-card{
        border:1.5px solid #e2e8f0;border-radius:14px;
        background:#fff;box-shadow:0 2px 10px rgba(0,0,0,.04);overflow:hidden;
    }
    .pas-table-header{
        padding:.85rem 1.5rem;border-bottom:1px solid #f1f5f9;
        display:flex;align-items:center;justify-content:space-between;
    }
    .pas-count-badge{
        background:#f1f5f9;border-radius:999px;
        padding:3px 12px;font-size:.78rem;color:#64748b;font-weight:500;
    }

    .pas-table thead th{
        background:#f8fafc;font-size:.74rem;text-transform:uppercase;
        letter-spacing:.6px;color:#64748b;border-bottom:1.5px solid #e2e8f0;
        padding:.75rem .75rem;font-weight:600;
    }
    .pas-row td{
        padding:.75rem .75rem;vertical-align:middle;border-bottom:1px solid #f8fafc;
    }
    .pas-row:last-child td{border-bottom:none}
    .pas-row:hover td{background:#fafbff}

    .pas-rm-badge{
        background:#f1f5f9;color:#475569;border-radius:6px;
        padding:2px 8px;font-size:.78rem;font-weight:600;font-family:monospace;
    }
    .pas-gender-badge{
        border-radius:999px;padding:3px 10px;font-size:.75rem;font-weight:600;
    }
    .pas-gender-badge.male{background:#dbeafe;color:#1e40af}
    .pas-gender-badge.female{background:#fce7f3;color:#9d174d}

    .pas-btn-action{
        width:32px;height:32px;padding:0;display:flex;align-items:center;
        justify-content:center;border-radius:8px;font-size:.8rem;transition:all .18s;
    }
    .pas-btn-action.secondary{border:1.5px solid #e2e8f0;color:#64748b;background:#fff}
    .pas-btn-action.secondary:hover{background:#f1f5f9;border-color:#cbd5e1}
    .pas-btn-action.primary{border:1.5px solid #dbeafe;color:#1d4ed8;background:#eff6ff}
    .pas-btn-action.primary:hover{background:#1d4ed8;color:#fff;border-color:#1d4ed8}
    .pas-btn-action.danger{border:1.5px solid #fee2e2;color:#dc2626;background:#fff5f5}
    .pas-btn-action.danger:hover{background:#dc2626;color:#fff;border-color:#dc2626}
</style>
@endpush
