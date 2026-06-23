@extends('layouts.master')

@section('title', 'History Pasien')
@section('meta-tag')
    <meta name="description" content="Riwayat ekstraksi pasien">
@endsection

@section('subtitle', 'History ekstraksi medis pasien dan detail hasil ekstraksi untuk setiap dokumen medis yang diproses')

@section('content')
<section class="section">

    {{-- ── HERO BANNER PASIEN ── --}}
    <div class="hist-hero mb-4">
        <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div style="width:40px;height:40px;border-radius:10px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center">
                        <i class="bi bi-person-circle fs-4"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-5">{{ $pasien->nama }}</div>
                        <div style="opacity:.75;font-size:.82rem">Riwayat Ekstraksi Medis</div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-1">
                    @if($pasien->no_rekam_medis)
                        <span class="hist-hero-pill"><i class="bi bi-card-text me-1"></i>RM {{ $pasien->no_rekam_medis }}</span>
                    @endif
                    @if($pasien->jenis_kelamin)
                        <span class="hist-hero-pill">{{ ucfirst($pasien->jenis_kelamin) }}</span>
                    @endif
                    @if($pasien->umur)
                        <span class="hist-hero-pill"><i class="bi bi-person me-1"></i>{{ $pasien->umur }} th</span>
                    @endif
                    @if($pasien->tinggi_badan && $pasien->berat_badan)
                        @php
                            $tb = $pasien->tinggi_badan;
                            $bb = $pasien->berat_badan;
                            $bmi = $tb > 0 ? round($bb / pow($tb/100, 2), 1) : null;
                        @endphp
                        <span class="hist-hero-pill"><i class="bi bi-rulers me-1"></i>{{ $tb }} cm / {{ $bb }} kg{{ $bmi ? ' · BMI '.$bmi : '' }}</span>
                    @endif
                    @if($pasien->no_hp)
                        <span class="hist-hero-pill"><i class="bi bi-telephone me-1"></i>{{ $pasien->no_hp }}</span>
                    @endif
                </div>
            </div>
            <a href="{{ route('pasien.index') }}" class="btn btn-sm" style="background:rgba(255,255,255,.15);color:#fff;border-radius:8px;border:none">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        {{-- Alamat --}}
        @if($pasien->alamat)
            <div class="mt-3 pt-3" style="border-top:1px solid rgba(255,255,255,.15);font-size:.84rem;opacity:.8">
                <i class="bi bi-geo-alt me-1"></i>{{ $pasien->alamat }}
            </div>
        @endif
    </div>

    {{-- ── HISTORY CARDS ── --}}
    <div class="d-flex align-items-center gap-2 mb-3">
        <span class="fw-semibold text-dark"><i class="bi bi-clock-history me-2 text-primary"></i>History Ekstraksi</span>
        <span class="hist-count-badge">{{ $items->total() }} data</span>
    </div>

    @forelse($items as $index => $item)
        <div class="hist-card mb-4">

            {{-- Card header --}}
            <div class="hist-card-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="hist-card-num">{{ $items->firstItem() + $index }}</div>
                    <div>
                        <div style="font-size:.82rem;color:#64748b">{{ $item->created_at->format('d M Y · H:i') }}</div>
                        @if($item->disease_name)
                            <span class="hist-disease-badge">{{ $item->disease_name }}</span>
                        @else
                            <span class="hist-no-diagnosis"><i class="bi bi-clock me-1"></i>Belum didiagnosis</span>
                        @endif
                    </div>
                </div>
                <a href="{{ route('data-ekstraksi.show', $item) }}" class="btn hist-btn-detail">
                    <i class="bi bi-eye me-1"></i>Detail
                </a>
            </div>

            <div class="hist-card-body">
                <div class="row g-4">

                    {{-- LEFT: Original text + Diagnosis --}}
                    <div class="col-12 col-lg-7">

                        {{-- Teks original --}}
                        <div class="mb-4">
                            <div class="hist-section-label"><i class="bi bi-text-left me-1"></i>Teks Original</div>
                            <div class="hist-original-box" id="history-original-{{ $item->id }}"></div>
                        </div>

                        {{-- Diagnosis block --}}
                        <div class="hist-diagnosis-block">
                            <div class="hist-section-label mb-2">
                                <i class="bi bi-heart-pulse me-1 text-danger"></i>Diagnosis &amp; Rekomendasi Klinis
                                <span class="ms-2 badge {{ $item->diagnosis_text ? 'bg-success' : 'bg-warning text-dark' }}" style="font-size:.7rem">
                                    {{ $item->diagnosis_text ? 'Tersedia' : 'Belum ada' }}
                                </span>
                            </div>

                            @if($item->disease_name)
                                <div class="mb-2">
                                    <div class="hist-label-sm">Diagnosis Utama</div>
                                    <span class="hist-disease-badge-lg">{{ $item->disease_name }}</span>
                                </div>
                            @endif

                            <div class="{{ $item->diagnosis_text ? 'text-secondary' : 'text-muted fst-italic' }}" style="font-size:.88rem;line-height:1.7">
                                {{ $item->diagnosis_text ?? 'Belum ada diagnosis.' }}
                            </div>

                            @php $possibleDiseases = $item->possible_diseases ?? []; @endphp
                            @if(count($possibleDiseases))
                                <div class="mt-3">
                                    <div class="hist-label-sm"><i class="bi bi-diagram-3 me-1"></i>Diagnosis Banding</div>
                                    <div class="d-flex flex-wrap gap-1 mt-1">
                                        @foreach($possibleDiseases as $pd)
                                            <span class="hist-diff-pill">{{ $pd }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if(count($item->drug_recommendations ?? []))
                                <div class="mt-3">
                                    <div class="hist-label-sm"><i class="bi bi-list-check me-1"></i>Rekomendasi Klinis</div>
                                    @foreach(($item->drug_recommendations ?? []) as $drug)
                                        <div class="hist-rec-item">
                                            <div class="hist-rec-icon"><i class="bi bi-check-lg"></i></div>
                                            <span style="font-size:.85rem;line-height:1.6">{{ $drug }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- RIGHT: Entity table --}}
                    <div class="col-12 col-lg-5">
                        <div class="hist-label-sm mb-2"><i class="bi bi-tags me-1"></i>Entitas Terdeteksi <span class="ms-1" style="color:#94a3b8">({{ count($item->response_text['entities'] ?? []) }})</span></div>
                        <div style="border-radius:10px;overflow:hidden;border:1px solid #e2e8f0">
                            <table class="table table-sm mb-0 hist-entity-table">
                                <thead>
                                    <tr>
                                        <th>Entitas</th>
                                        <th>Label</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @forelse(($item->response_text['entities'] ?? []) as $ent)
                                    <tr>
                                        <td>{{ $ent['text'] ?? '' }}</td>
                                        <td><span class="ner-{{ strtoupper($ent['label'] ?? 'UNKNOWN') }}">{{ $ent['label'] ?? '' }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="2" class="text-muted">Tidak ada entitas.</td></tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @empty
        <div class="d-flex flex-column align-items-center justify-content-center text-muted py-5">
            <div style="width:64px;height:64px;border-radius:16px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;margin-bottom:1rem">
                <i class="bi bi-inbox fs-2" style="opacity:.35"></i>
            </div>
            <div class="fw-semibold mb-1">Belum ada riwayat ekstraksi</div>
            <div class="small">Mulai ekstraksi dari halaman Dashboard</div>
        </div>
    @endforelse

    @if($items->hasPages())
        <div class="mt-3">{{ $items->links() }}</div>
    @endif

</section>
@endsection

@push('styles')
<style>
    /* ── NER tokens ── */
    .ner-ANAT{background:#dbeafe;color:#1e40af;padding:1px 5px;border-radius:4px;font-weight:500}
    .ner-PROC{background:#ede9fe;color:#5b21b6;padding:1px 5px;border-radius:4px;font-weight:500}
    .ner-AGE {background:#dcfce7;color:#166534;padding:1px 5px;border-radius:4px;font-weight:500}
    .ner-DISO{background:#fee2e2;color:#991b1b;padding:1px 5px;border-radius:4px;font-weight:500}
    .ner-CHEM{background:#fef3c7;color:#92400e;padding:1px 5px;border-radius:4px;font-weight:500}
    .ner-DRTN{background:#cffafe;color:#155e75;padding:1px 5px;border-radius:4px;font-weight:500}
    .ner-FRKW{background:#f1f5f9;color:#334155;padding:1px 5px;border-radius:4px;font-weight:500}
    .ner-DRCN{background:#fae8ff;color:#701a75;padding:1px 5px;border-radius:4px;font-weight:500}
    .ner-UNKNOWN{background:#e2e8f0;color:#374151;padding:1px 5px;border-radius:4px;font-weight:500}

    /* ── Hero ── */
    .hist-hero{
        background:linear-gradient(135deg,#0f2044 0%,#1d4ed8 60%,#0891b2 100%);
        border-radius:16px;padding:1.75rem 2rem;color:#fff;
        box-shadow:0 8px 32px rgba(15,32,68,.2);
    }
    .hist-hero-pill{
        background:rgba(255,255,255,.15);border-radius:999px;
        padding:3px 12px;font-size:.78rem;font-weight:500;
    }

    /* ── Count badge ── */
    .hist-count-badge{
        background:#f1f5f9;border-radius:999px;
        padding:3px 12px;font-size:.78rem;color:#64748b;font-weight:500;
    }

    /* ── History card ── */
    .hist-card{
        border:1.5px solid #e2e8f0;border-radius:14px;
        background:#fff;box-shadow:0 2px 10px rgba(0,0,0,.04);
        overflow:hidden;
    }
    .hist-card-header{
        padding:.9rem 1.25rem;
        border-bottom:1px solid #f1f5f9;
        display:flex;align-items:center;justify-content:space-between;
        background:#fafbff;
    }
    .hist-card-num{
        width:28px;height:28px;border-radius:8px;
        background:#e0f2fe;color:#1d4ed8;
        display:flex;align-items:center;justify-content:center;
        font-size:.78rem;font-weight:700;flex-shrink:0;
    }
    .hist-card-body{padding:1.25rem}

    /* ── Disease badges ── */
    .hist-disease-badge{
        background:linear-gradient(135deg,#dbeafe,#e0f2fe);
        color:#1e40af;border:1px solid #bfdbfe;
        border-radius:6px;padding:2px 8px;
        font-size:.75rem;font-weight:600;display:inline-block;margin-top:2px;
    }
    .hist-disease-badge-lg{
        background:linear-gradient(135deg,#1d4ed8,#0891b2);
        color:#fff;border-radius:9px;
        padding:.4rem .9rem;font-size:.9rem;font-weight:700;
        display:inline-block;
    }
    .hist-no-diagnosis{
        font-size:.75rem;color:#94a3b8;font-style:italic;
    }

    /* ── Detail button ── */
    .hist-btn-detail{
        border:1.5px solid #dbeafe;color:#1d4ed8;
        border-radius:8px;font-size:.8rem;font-weight:600;
        padding:5px 14px;background:#eff6ff;transition:all .18s;
    }
    .hist-btn-detail:hover{background:#1d4ed8;color:#fff;border-color:#1d4ed8}

    /* ── Section labels ── */
    .hist-section-label{
        font-size:.78rem;font-weight:600;color:#64748b;
        text-transform:uppercase;letter-spacing:.5px;margin-bottom:.5rem;
    }
    .hist-label-sm{
        font-size:.75rem;font-weight:600;color:#94a3b8;
        text-transform:uppercase;letter-spacing:.5px;margin-bottom:.3rem;
    }

    /* ── Original box ── */
    .hist-original-box{
        background:#f8fafc;border-radius:10px;
        border:1px solid #e2e8f0;padding:.85rem 1rem;
        font-size:.9rem;line-height:1.75;
    }

    /* ── Diagnosis block ── */
    .hist-diagnosis-block{
        border:1.5px solid #e0f2fe;border-radius:12px;
        background:#f0f9ff;padding:1rem 1.25rem;
    }

    /* ── Diff pills ── */
    .hist-diff-pill{
        background:#fee2e2;color:#991b1b;
        border:1px solid #fecaca;border-radius:999px;
        padding:2px 10px;font-size:.75rem;font-weight:500;
    }

    /* ── Rec items ── */
    .hist-rec-item{
        display:flex;align-items:flex-start;gap:8px;
        padding:.45rem 0;border-bottom:1px solid #e0f2fe;
    }
    .hist-rec-item:last-child{border-bottom:none}
    .hist-rec-icon{
        width:22px;height:22px;border-radius:6px;
        background:#dbeafe;display:flex;align-items:center;
        justify-content:center;flex-shrink:0;margin-top:2px;
    }
    .hist-rec-icon i{color:#1d4ed8;font-size:.72rem}

    /* ── Entity table ── */
    .hist-entity-table thead th{
        background:#f1f5f9;font-size:.73rem;
        text-transform:uppercase;letter-spacing:.5px;
        color:#64748b;border-bottom:1px solid #e2e8f0;
        padding:.6rem .75rem;
    }
    .hist-entity-table td{padding:.5rem .75rem;vertical-align:middle}
</style>
@endpush

@push('scripts')
    @php
        $historyItems = $items->map(function ($item) {
            return [
                'id'            => $item->id,
                'original_text' => $item->original_text,
                'entities'      => $item->response_text['entities'] ?? [],
            ];
        })->values()->toArray();
    @endphp
    <script>
        (function () {
            const items = @json($historyItems);

            function escapeHtml(value) {
                return String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function renderHighlightedOriginal(text, entities) {
                if (!text) return '';
                const safeText = String(text);
                const spans = Array.isArray(entities) ? entities : [];

                const sorted = spans
                    .filter((ent) => Number.isInteger(ent.start_pos) && Number.isInteger(ent.end_pos) && ent.end_pos > ent.start_pos)
                    .sort((a, b) => a.start_pos - b.start_pos);

                let result = '';
                let cursor = 0;

                for (const ent of sorted) {
                    if (ent.start_pos < cursor || ent.start_pos > safeText.length) continue;
                    const start = Math.max(0, ent.start_pos);
                    const end   = Math.min(safeText.length, ent.end_pos);
                    const label = (ent.label || 'UNKNOWN').toUpperCase();
                    result += escapeHtml(safeText.slice(cursor, start));
                    result += `<span class="ner-${label}">${escapeHtml(safeText.slice(start, end))}</span>`;
                    cursor = end;
                }

                result += escapeHtml(safeText.slice(cursor));
                return result;
            }

            items.forEach((item) => {
                const container = document.getElementById(`history-original-${item.id}`);
                if (container) {
                    container.innerHTML = renderHighlightedOriginal(item.original_text, item.entities);
                }
            });
        })();
    </script>
@endpush
