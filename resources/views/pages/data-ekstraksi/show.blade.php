@extends('layouts.master')

@section('title', 'Detail Ekstraksi')
@section('meta-tag')
    <meta name="description" content="Detail data ekstraksi teks medis">
@endsection

@section('subtitle', 'Detail hasil ekstraksi teks medis dan diagnosis otomatis')

@section('content')
<section class="section">

    {{-- ── HERO ── --}}
    <div class="show-hero mb-4">
        <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="hero-badge"><i class="bi bi-file-earmark-medical me-1"></i>Hasil Ekstraksi</span>
                    <span class="hero-badge {{ $item->diagnosis_text ? '' : '' }}">
                        {{ $item->diagnosis_text ? '✓ Terdiagnosis' : '⏳ Belum Didiagnosis' }}
                    </span>
                </div>
                <div class="fw-bold fs-5 mb-1">{{ $item->pasien->nama ?? $item->nama ?? '-' }}</div>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    @if($item->pasien)
                        @if($item->pasien->no_rekam_medis)
                            <span class="hero-badge"><i class="bi bi-card-text me-1"></i>RM {{ $item->pasien->no_rekam_medis }}</span>
                        @endif
                        @if($item->pasien->umur)
                            <span class="hero-badge"><i class="bi bi-person me-1"></i>{{ $item->pasien->umur }} th</span>
                        @endif
                        @if($item->pasien->jenis_kelamin)
                            <span class="hero-badge">{{ ucfirst($item->pasien->jenis_kelamin) }}</span>
                        @endif
                        @php
                            $tb = $item->pasien->tinggi_badan;
                            $bb = $item->pasien->berat_badan;
                            $bmi = ($tb && $bb && $tb > 0) ? round($bb / pow($tb/100, 2), 1) : null;
                        @endphp
                        @if($tb && $bb)
                            <span class="hero-badge"><i class="bi bi-rulers me-1"></i>{{ $tb }} cm / {{ $bb }} kg{{ $bmi ? ' · BMI '.$bmi : '' }}</span>
                        @endif
                    @endif
                </div>
            </div>
            <a href="{{ route('data-ekstraksi.index') }}" class="btn btn-sm" style="background:rgba(255,255,255,.15);color:#fff;border-radius:8px;border:none">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    {{-- ── META ROW ── --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        <span class="meta-pill"><i class="bi bi-calendar3"></i>{{ $item->created_at->format('d M Y · H:i') }}</span>
        <span class="meta-pill"><i class="bi bi-tag"></i>{{ count($item->response_text['entities'] ?? []) }} entitas terdeteksi</span>
        @if($item->disease_name)
            <span class="meta-pill"><i class="bi bi-patch-check-fill" style="color:#1d4ed8"></i>{{ $item->disease_name }}</span>
        @endif
    </div>

    <div class="row g-4">

        {{-- ── LEFT COLUMN ── --}}
        <div class="col-12 col-xl-7">

            {{-- Teks Original --}}
            <div class="show-panel mb-4">
                <div class="show-panel-header">
                    <div>
                        <span class="fw-semibold text-dark" style="font-size:.9rem"><i class="bi bi-text-left me-2 text-primary"></i>Teks Original</span>
                        <div class="small text-muted mt-0">Entitas medis di-highlight otomatis</div>
                    </div>
                    <span class="meta-pill">{{ count($item->response_text['entities'] ?? []) }} entitas</span>
                </div>
                <div class="show-panel-body">
                    <div class="original-box" id="show-original"></div>
                </div>
            </div>

            {{-- Diagnosis Card --}}
            <div class="show-panel">
                <div class="show-panel-header">
                    <div>
                        <span class="fw-semibold text-dark" style="font-size:.9rem"><i class="bi bi-heart-pulse me-2 text-danger"></i>Diagnosis &amp; Rekomendasi Klinis</span>
                        <div class="small text-muted">Untuk pertimbangan dokter pemeriksa</div>
                    </div>
                    @if(!$item->diagnosis_text)
                        <button id="diagnosis-btn" data-url="{{ route('data-ekstraksi.diagnose', $item) }}" class="btn btn-diagnose">
                            <i class="bi bi-cpu me-1"></i>
                            <span id="diagnosis-btn-text">Generate Diagnosis</span>
                            <span id="diagnosis-btn-spinner" class="spinner-border spinner-border-sm ms-1 d-none" role="status" aria-hidden="true"></span>
                        </button>
                    @endif
                </div>
                <div class="show-panel-body">

                    {{-- Disease name --}}
                    @if($item->disease_name)
                        <div class="mb-3">
                            <div class="small fw-semibold text-muted text-uppercase mb-2" style="letter-spacing:.5px">Diagnosis Utama</div>
                            <span class="disease-name-badge" id="disease-name">{{ $item->disease_name }}</span>
                        </div>
                    @else
                        <span id="disease-name" class="d-none"></span>
                    @endif

                    {{-- Diagnosis text --}}
                    <div class="mb-3">
                        @if($item->disease_name || !$item->diagnosis_text)
                            <div class="small fw-semibold text-muted text-uppercase mb-1" style="letter-spacing:.5px">Deskripsi Klinis</div>
                        @endif
                        <div id="diagnosis-text" class="{{ $item->diagnosis_text ? 'text-secondary' : 'text-muted fst-italic' }}" style="font-size:.93rem;line-height:1.7">
                            {{ $item->diagnosis_text ?? 'Belum ada diagnosis. Klik Generate Diagnosis untuk memulai.' }}
                        </div>
                    </div>

                    {{-- Differential diagnosis --}}
                    <div id="possible-diseases" class="mb-3 {{ count($item->possible_diseases ?? []) ? '' : 'd-none' }}">
                        <div class="small fw-semibold text-muted text-uppercase mb-2" style="letter-spacing:.5px">
                            <i class="bi bi-diagram-3 me-1"></i>Diagnosis Banding
                        </div>
                        <div id="possible-diseases-list" class="d-flex flex-wrap gap-1">
                            @foreach(($item->possible_diseases ?? []) as $alt)
                                <span class="diff-pill">{{ $alt }}</span>
                            @endforeach
                        </div>
                    </div>

                    {{-- Recommendations --}}
                    <div id="diagnosis-drugs" class="{{ count($item->drug_recommendations ?? []) ? '' : 'd-none' }}">
                        <div class="small fw-semibold text-muted text-uppercase mb-2" style="letter-spacing:.5px">
                            <i class="bi bi-list-check me-1"></i>Rekomendasi Klinis
                        </div>
                        @foreach(($item->drug_recommendations ?? []) as $drug)
                            <div class="rec-item">
                                <div class="rec-icon"><i class="bi bi-check-lg"></i></div>
                                <span style="font-size:.9rem;line-height:1.6">{{ $drug }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div id="diagnosis-status" class="small text-muted mt-2"></div>
                </div>
            </div>
        </div>

        {{-- ── RIGHT COLUMN: ENTITY TABLE ── --}}
        <div class="col-12 col-xl-5">
            <div class="show-panel h-100">
                <div class="show-panel-header">
                    <div>
                        <span class="fw-semibold text-dark" style="font-size:.9rem"><i class="bi bi-tags me-2 text-primary"></i>Entitas Terdeteksi</span>
                        <div class="small text-muted">Hasil NER dari teks medis</div>
                    </div>
                    <span class="meta-pill">{{ count($item->response_text['entities'] ?? []) }} item</span>
                </div>
                <div class="show-panel-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0 entity-table">
                            <thead>
                                <tr>
                                    <th class="ps-3">Entitas</th>
                                    <th>Label</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse(($item->response_text['entities'] ?? []) as $ent)
                                <tr>
                                    <td class="ps-3">{{ $ent['text'] ?? '' }}</td>
                                    <td>
                                        <span class="ner-{{ strtoupper($ent['label'] ?? 'UNKNOWN') }}">{{ $ent['label'] ?? '' }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="text-muted ps-3 py-3">Tidak ada entitas terdeteksi.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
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
        .show-hero{
            background:linear-gradient(135deg,#0f2044 0%,#1d4ed8 60%,#0891b2 100%);
            border-radius:16px;padding:1.75rem 2rem;
            color:#fff;position:relative;overflow:hidden;
            box-shadow:0 8px 32px rgba(15,32,68,.22);
        }
        .show-hero::before{
            content:'';position:absolute;top:-50px;right:-50px;
            width:220px;height:220px;border-radius:50%;
            background:rgba(255,255,255,.06);
        }
        .show-hero .hero-badge{
            background:rgba(255,255,255,.15);border-radius:999px;
            padding:3px 12px;font-size:.78rem;font-weight:500;
        }

        /* ── Info meta row ── */
        .meta-pill{
            display:inline-flex;align-items:center;gap:6px;
            background:#f1f5f9;border-radius:999px;
            padding:4px 12px;font-size:.82rem;color:#475569;
        }
        .meta-pill i{color:#94a3b8;font-size:.85rem}

        /* ── Section cards ── */
        .show-panel{
            border:1.5px solid #e2e8f0;border-radius:14px;
            background:#fff;box-shadow:0 2px 10px rgba(0,0,0,.04);
        }
        .show-panel-header{
            padding:.85rem 1.25rem;
            border-bottom:1px solid #f1f5f9;
            display:flex;align-items:center;justify-content:space-between;
        }
        .show-panel-body{padding:1.25rem}

        /* ── Original text ── */
        .original-box{
            background:#f8fafc;border-radius:10px;
            border:1px solid #e2e8f0;
            padding:1rem 1.25rem;
            font-size:.95rem;line-height:1.8;
        }

        /* ── Diagnosis card ── */
        .diagnosis-card{
            border:1.5px solid #dbeafe;border-radius:14px;
            background:#eff6ff;padding:1.25rem 1.5rem;
        }
        .disease-name-badge{
            background:linear-gradient(135deg,#1d4ed8,#0891b2);
            color:#fff;border-radius:10px;
            padding:.5rem 1rem;font-size:1rem;font-weight:700;
            display:inline-block;letter-spacing:.2px;
        }

        /* ── Diff diagnosis pills ── */
        .diff-pill{
            background:#fee2e2;color:#991b1b;
            border:1px solid #fecaca;border-radius:999px;
            padding:3px 12px;font-size:.78rem;font-weight:500;
        }

        /* ── Recommendation list ── */
        .rec-item{
            display:flex;align-items:flex-start;gap:10px;
            padding:.6rem 0;border-bottom:1px solid #e0f2fe;
        }
        .rec-item:last-child{border-bottom:none}
        .rec-icon{
            width:26px;height:26px;border-radius:7px;
            background:#dbeafe;display:flex;align-items:center;
            justify-content:center;flex-shrink:0;margin-top:1px;
        }
        .rec-icon i{color:#1d4ed8;font-size:.8rem}

        /* ── Entity table ── */
        .entity-table thead th{
            background:#f1f5f9;font-size:.75rem;
            text-transform:uppercase;letter-spacing:.6px;
            color:#64748b;border-bottom:1px solid #e2e8f0;
        }

        /* ── Diagnose button ── */
        .btn-diagnose{
            background:linear-gradient(135deg,#1d4ed8,#0891b2);
            border:none;color:#fff;border-radius:9px;
            font-weight:600;padding:.5rem 1.1rem;
            font-size:.85rem;transition:opacity .2s;
        }
        .btn-diagnose:hover{opacity:.88;color:#fff}
        .btn-diagnose:disabled{opacity:.55}
    </style>
@endpush

@push('scripts')
    <script>
        (function () {
            const original = @json($item->original_text);
            const entities = @json($item->response_text['entities'] ?? []);
            const container = document.getElementById('show-original');
            const diagnosisBtn = document.getElementById('diagnosis-btn');
            const diagnosisText = document.getElementById('diagnosis-text');
            const diagnosisDrugs = document.getElementById('diagnosis-drugs');
            const diagnosisStatus = document.getElementById('diagnosis-status');
            const diseaseName = document.getElementById('disease-name');
            const possibleDiseases = document.getElementById('possible-diseases');
            const possibleDiseasesList = document.getElementById('possible-diseases-list');

            function escapeHtml(value) {
                return String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function renderHighlightedOriginal(text, spans) {
                if (!text) return '';
                const safeText = String(text);
                const sorted = (spans || [])
                    .filter((ent) => Number.isInteger(ent.start_pos) && Number.isInteger(ent.end_pos) && ent.end_pos > ent.start_pos)
                    .sort((a, b) => a.start_pos - b.start_pos);

                let result = '';
                let cursor = 0;

                for (const ent of sorted) {
                    if (ent.start_pos < cursor || ent.start_pos > safeText.length) {
                        continue;
                    }
                    const start = Math.max(0, ent.start_pos);
                    const end = Math.min(safeText.length, ent.end_pos);
                    const label = (ent.label || 'UNKNOWN').toUpperCase();
                    const klass = `ner-${label}`;

                    result += escapeHtml(safeText.slice(cursor, start));
                    result += `<span class="${klass}">${escapeHtml(safeText.slice(start, end))}</span>`;
                    cursor = end;
                }

                result += escapeHtml(safeText.slice(cursor));
                return result;
            }

            function setDiagnosisLoading(isLoading) {
                if (!diagnosisBtn) return;
                const spinner = document.getElementById('diagnosis-btn-spinner');
                diagnosisBtn.disabled = isLoading;
                spinner?.classList.toggle('d-none', !isLoading);
            }

            function renderDiagnosis(payload) {
                const diagnosis    = payload?.diagnosis_text || '';
                const drugs        = Array.isArray(payload?.drug_recommendations) ? payload.drug_recommendations : [];
                const disease      = payload?.disease_name || '';
                const alternatives = Array.isArray(payload?.possible_diseases) ? payload.possible_diseases : [];

                // Diagnosis text
                diagnosisText.textContent = diagnosis || 'Diagnosis tidak tersedia.';
                diagnosisText.classList.toggle('text-muted', !diagnosis);
                diagnosisText.classList.toggle('fst-italic', !diagnosis);
                diagnosisText.classList.toggle('text-secondary', !!diagnosis);

                // Disease name badge
                if (diseaseName) {
                    if (disease) {
                        diseaseName.textContent = disease;
                        diseaseName.className = 'disease-name-badge';
                        diseaseName.closest('.mb-3')?.classList.remove('d-none');
                    } else {
                        diseaseName.textContent = '';
                    }
                }

                // Differential diagnosis pills
                if (possibleDiseases && possibleDiseasesList) {
                    possibleDiseasesList.innerHTML = '';
                    alternatives.forEach((alt) => {
                        const span = document.createElement('span');
                        span.className = 'diff-pill';
                        span.textContent = alt;
                        possibleDiseasesList.appendChild(span);
                    });
                    possibleDiseases.classList.toggle('d-none', alternatives.length === 0);
                }

                // Recommendations as rec-item rows
                diagnosisDrugs.innerHTML = '';
                if (drugs.length) {
                    drugs.forEach((drug) => {
                        const div = document.createElement('div');
                        div.className = 'rec-item';
                        div.innerHTML = `<div class="rec-icon"><i class="bi bi-check-lg"></i></div>
                            <span style="font-size:.9rem;line-height:1.6">${escapeHtml(drug)}</span>`;
                        diagnosisDrugs.appendChild(div);
                    });
                }
                diagnosisDrugs.classList.toggle('d-none', drugs.length === 0);
            }

            if (container) {
                container.innerHTML = renderHighlightedOriginal(original, entities);
            }

            if (diagnosisBtn) {
                diagnosisBtn.addEventListener('click', async function () {
                    const url = diagnosisBtn.getAttribute('data-url');
                    if (!url) return;

                    setDiagnosisLoading(true);
                    diagnosisStatus.textContent = 'Memproses diagnosis...';

                    try {
                        const response = await fetch(url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                            }
                        });

                        const payload = await response.json();

                        if (!response.ok) {
                            diagnosisStatus.textContent = payload?.message || 'Gagal mengambil diagnosis.';
                            setDiagnosisLoading(false);
                            return;
                        }

                        renderDiagnosis(payload);
                        diagnosisStatus.textContent = 'Diagnosis tersimpan.';
                        diagnosisBtn.remove();
                    } catch (error) {
                        diagnosisStatus.textContent = 'Gagal memproses diagnosis.';
                    } finally {
                        setDiagnosisLoading(false);
                    }
                });
            }
        })();
    </script>
@endpush
