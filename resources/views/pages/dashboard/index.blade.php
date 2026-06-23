@extends('layouts.master')

@section('title', 'Proses Ekstraksi Teks Medis')
@section('meta-tag')
    <meta name="description" content="Dashboard ekstraksi teks medis Klinik Pens Eksmed">
@endsection

@section('subtitle', 'Monitoring proses ekstraksi teks medis dan validasi dokumen')

@section('content')
<section class="section">

    {{-- ── HERO BANNER ── --}}
    <div class="dash-hero mb-4">
        <div class="d-flex align-items-center gap-3 mb-2">
            <div style="width:42px;height:42px;border-radius:10px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-activity fs-4"></i>
            </div>
            <div>
                <div class="fw-bold fs-5 mb-0">Ekstraksi Teks Medis</div>
                <div style="opacity:.75;font-size:.85rem">Clinical NER · Klinik Pens Eksmed</div>
            </div>
        </div>
        <p class="mb-0" style="opacity:.8;font-size:.9rem;max-width:560px">
            Input teks anamnesis atau gunakan <strong>Speech-to-Text</strong> untuk transkripsi otomatis, lalu ekstrak entitas medis secara instan.
        </p>
    </div>

    <div class="row g-4">
        {{-- ── LEFT: INPUT PANEL ── --}}
        <div class="col-12 col-xl-7">

            {{-- Pasien Selector (hidden until after extract) --}}
            <div id="pasien-wrapper" class="mb-3">
                <label class="form-label fw-semibold small text-muted text-uppercase" style="letter-spacing:.5px">
                    <i class="bi bi-person-circle me-1"></i>Pilih Pasien
                </label>
                <div class="pasien-select-wrapper">
                    <select id="pasien-input" class="form-select">
                        <option value="">— Pilih pasien —</option>
                        @forelse($pasiens ?? [] as $pasien)
                            <option value="{{ $pasien->id }}">
                                {{ $pasien->nama }}{{ $pasien->no_rekam_medis ? ' · RM ' . $pasien->no_rekam_medis : '' }}
                            </option>
                        @empty
                            <option value="" disabled>Belum ada pasien, tambah dulu.</option>
                        @endforelse
                    </select>
                </div>
                @if(empty($pasiens) || ($pasiens ?? collect())->isEmpty())
                    <small class="text-muted d-block mt-1">Silakan tambah pasien di menu Data Pasien.</small>
                @endif
            </div>

            {{-- Input Card --}}
            <div class="input-card p-4 mb-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="fw-semibold text-dark" style="font-size:.95rem">Input Teks Medis</div>
                        <div class="small text-muted">Ketik langsung atau gunakan mikrofon</div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span id="listening-indicator" class="badge bg-danger d-none" style="animation:pulse-red 1.2s infinite">
                            <i class="bi bi-circle-fill me-1" style="font-size:.5rem"></i>Live
                        </span>
                        <button type="button" id="mic-btn" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-mic-fill"></i>
                            <span class="ms-1">Mic</span>
                        </button>
                    </div>
                </div>

                <textarea id="text-input" class="form-control dash-textarea" rows="6"
                    placeholder="Contoh: Pasien mengeluh pusing, demam 3 hari, mual dan muntah..."></textarea>

                <div class="d-flex align-items-center justify-content-between mt-2 flex-wrap gap-2">
                    <div>
                        <span id="mic-status" class="status-chip ready">
                            <span class="dot"></span>Siap
                        </span>
                    </div>
                    <div id="mic-visual" class="small text-muted fst-italic">Transkrip sementara: -</div>
                </div>
            </div>

            {{-- Extract Button --}}
            <button id="extract-btn" data-url="{{ route('ner.predict') }}"
                class="btn btn-extract w-100 mb-2">
                <i class="bi bi-cpu me-2"></i>
                <span id="extract-btn-text">Mulai Ekstraksi</span>
                <span id="extract-btn-spinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
            </button>

            <div class="d-flex gap-2 align-items-center mb-3 flex-wrap">
                <span id="extract-status" class="status-chip ready"><span class="dot"></span>Siap</span>
                <span id="save-status" class="status-chip"><span class="dot"></span>Belum disimpan</span>
            </div>

            {{-- Save Button --}}
            <button id="save-btn"
                data-url="{{ route('data-ekstraksi.store') }}"
                data-show-template="{{ route('data-ekstraksi.show', ['dataEkstraksi' => '__ID__']) }}"
                class="btn btn-save-result w-100 d-none" disabled>
                <i class="bi bi-floppy me-2"></i>
                <span id="save-btn-text">Simpan & Lihat Detail</span>
                <span id="save-btn-spinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
            </button>
        </div>

        {{-- ── RIGHT: RESULT PANEL ── --}}
        <div class="col-12 col-xl-5">
            <div id="extract-results" class="d-none">
                <div class="result-panel">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-stars text-primary"></i>
                        <span class="fw-semibold text-dark">Hasil Ekstraksi</span>
                    </div>

                    {{-- Original text with NER highlights --}}
                    <div class="mb-3">
                        <div class="small fw-semibold text-muted text-uppercase mb-1" style="letter-spacing:.5px">
                            Teks Original
                        </div>
                        <div class="result-original-box">
                            <span id="result-original"></span>
                        </div>
                    </div>

                    {{-- Entity table --}}
                    <div class="small fw-semibold text-muted text-uppercase mb-2" style="letter-spacing:.5px">
                        Entitas Terdeteksi
                    </div>
                    <div class="table-responsive" style="border-radius:10px;overflow:hidden;border:1px solid #e2e8f0">
                        <table class="table table-sm mb-0 entity-table">
                            <thead>
                                <tr>
                                    <th>Entitas</th>
                                    <th>Label</th>
                                </tr>
                            </thead>
                            <tbody id="result-entities"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Empty state --}}
            <div id="empty-state" class="d-flex flex-column align-items-center justify-content-center text-center py-5 text-muted" style="min-height:280px">
                <div style="width:64px;height:64px;border-radius:16px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;margin-bottom:1rem">
                    <i class="bi bi-file-earmark-medical fs-2 text-primary" style="opacity:.4"></i>
                </div>
                <div class="fw-semibold mb-1">Belum ada hasil</div>
                <div class="small">Masukkan teks medis dan klik<br><em>Mulai Ekstraksi</em> untuk memulai</div>
            </div>
        </div>
    </div>

</section>
@endsection

@push('styles')
    <style>
        /* ── NER highlight tokens ── */
        .ner-token{padding:1px 5px;border-radius:4px;font-weight:500;font-size:.88em}
        .ner-ANAT{background:#dbeafe;color:#1e40af}
        .ner-PROC{background:#ede9fe;color:#5b21b6}
        .ner-AGE {background:#dcfce7;color:#166534}
        .ner-DISO{background:#fee2e2;color:#991b1b}
        .ner-CHEM{background:#fef3c7;color:#92400e}
        .ner-DRTN{background:#cffafe;color:#155e75}
        .ner-FRKW{background:#f1f5f9;color:#334155}
        .ner-DRCN{background:#fae8ff;color:#701a75}
        .ner-UNKNOWN{background:#e2e8f0;color:#374151}

        /* ── Dashboard hero panel ── */
        .dash-hero{
            background: linear-gradient(135deg,#1e3a5f 0%,#1d4ed8 60%,#0891b2 100%);
            border-radius:16px;
            padding:2rem 2rem 1.6rem;
            color:#fff;
            position:relative;
            overflow:hidden;
            box-shadow:0 8px 32px rgba(30,58,95,.25);
        }
        .dash-hero::before{
            content:'';position:absolute;top:-60px;right:-60px;
            width:260px;height:260px;border-radius:50%;
            background:rgba(255,255,255,.06);
        }
        .dash-hero::after{
            content:'';position:absolute;bottom:-80px;right:80px;
            width:180px;height:180px;border-radius:50%;
            background:rgba(255,255,255,.04);
        }

        /* ── Input card ── */
        .input-card{
            border:1.5px solid #e2e8f0;
            border-radius:14px;
            background:#fff;
            box-shadow:0 2px 12px rgba(0,0,0,.05);
            transition:box-shadow .2s;
        }
        .input-card:focus-within{box-shadow:0 4px 24px rgba(29,78,216,.12)}

        .dash-textarea{
            border:none!important;
            border-radius:10px!important;
            background:#f8fafc!important;
            font-size:.95rem;
            resize:vertical;
            min-height:130px;
        }
        .dash-textarea:focus{background:#fff!important;box-shadow:none!important}

        /* ── Mic button ── */
        #mic-btn{border-radius:8px;font-weight:500;transition:all .2s}
        #mic-btn.btn-danger{animation:pulse-red 1.2s infinite}
        @keyframes pulse-red{
            0%,100%{box-shadow:0 0 0 0 rgba(220,38,38,.4)}
            50%{box-shadow:0 0 0 8px rgba(220,38,38,0)}
        }

        /* ── Action buttons ── */
        .btn-extract{
            background:linear-gradient(135deg,#1d4ed8,#0891b2);
            border:none;color:#fff;border-radius:10px;
            font-weight:600;letter-spacing:.3px;
            padding:.65rem 1.5rem;transition:opacity .2s,transform .15s;
        }
        .btn-extract:hover{opacity:.9;transform:translateY(-1px);color:#fff}
        .btn-extract:disabled{opacity:.6;transform:none}

        .btn-save-result{
            border:1.5px solid #16a34a;color:#16a34a;
            border-radius:10px;font-weight:600;
            padding:.65rem 1.5rem;transition:all .2s;
            background:transparent;
        }
        .btn-save-result:hover{background:#16a34a;color:#fff}

        /* ── Result panel ── */
        .result-panel{
            border:1.5px solid #e0f2fe;
            border-radius:14px;background:#f0f9ff;
            padding:1.25rem 1.5rem;
        }
        .result-original-box{
            background:#fff;border-radius:10px;
            border:1px solid #e2e8f0;
            padding:1rem 1.25rem;
            font-size:.95rem;line-height:1.7;
        }

        /* ── Entity table ── */
        .entity-table thead th{
            background:#f1f5f9;font-size:.78rem;
            text-transform:uppercase;letter-spacing:.6px;
            color:#64748b;border-bottom:1px solid #e2e8f0;
        }
        .entity-badge{
            font-size:.72rem;font-weight:600;
            padding:2px 8px;border-radius:999px;
        }

        /* ── Status chips ── */
        .status-chip{
            display:inline-flex;align-items:center;gap:6px;
            font-size:.78rem;color:#64748b;
            background:#f1f5f9;border-radius:999px;
            padding:3px 10px;
        }
        .status-chip .dot{width:7px;height:7px;border-radius:50%;background:#94a3b8}
        .status-chip.ready .dot{background:#22c55e}
        .status-chip.error .dot{background:#ef4444}
        .status-chip.loading .dot{background:#f59e0b;animation:blink .8s infinite}
        @keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}

        /* ── Pasien select ── */
        .pasien-select-wrapper{
            border:1.5px solid #e2e8f0;border-radius:10px;
            background:#fff;overflow:hidden;
        }
        .pasien-select-wrapper select{
            border:none!important;border-radius:0!important;
            background:transparent!important;padding:.6rem 1rem;
        }
    </style>
@endpush

@push('scripts')
    <script>
        (function () {
            const micBtn = document.getElementById('mic-btn');
            const textInput = document.getElementById('text-input');
            const micStatus = document.getElementById('mic-status');
            const listeningIndicator = document.getElementById('listening-indicator');
            const micVisual = document.getElementById('mic-visual');
            const extractBtn = document.getElementById('extract-btn');
            const extractBtnText = document.getElementById('extract-btn-text');
            const extractBtnSpinner = document.getElementById('extract-btn-spinner');
            const extractStatus = document.getElementById('extract-status');
            const extractResults = document.getElementById('extract-results');
            const resultOriginal = document.getElementById('result-original');
            const resultEntities = document.getElementById('result-entities');
            const pasienWrapper = document.getElementById('pasien-wrapper');
            const pasienInput = document.getElementById('pasien-input');
            const saveBtn = document.getElementById('save-btn');
            const saveBtnText = document.getElementById('save-btn-text');
            const saveBtnSpinner = document.getElementById('save-btn-spinner');
            const saveStatus = document.getElementById('save-status');
            let lastResponse = null;

            function setStatus(el, text, isError) {
                if (!el) return;
                // support both plain text elements and status-chip elements
                const textNode = el.querySelector ? el.querySelector('span:not(.dot)') : null;
                if (textNode) {
                    textNode.textContent = text;
                } else {
                    el.textContent = `Status: ${text}`;
                }
                el.classList.toggle('error', !!isError);
                el.classList.toggle('ready', !isError);
            }

            function toggleListening(isOn) {
                if (!listeningIndicator) return;
                listeningIndicator.classList.toggle('d-none', !isOn);
                micBtn.classList.toggle('btn-outline-primary', !isOn);
                micBtn.classList.toggle('btn-danger', isOn);
                micBtn.innerHTML = isOn
                    ? '<i class="bi bi-stop-fill"></i><span class="ms-1">Stop</span>'
                    : '<i class="bi bi-mic-fill"></i><span class="ms-1">Mic</span>';
                if (!isOn && micVisual) {
                    micVisual.textContent = 'Transkrip sementara: -';
                }
            }

            function isSecureContextOk() {
                return window.isSecureContext || location.hostname === 'localhost' || location.hostname === '127.0.0.1';
            }

            async function requestMicPermission() {
                if (!navigator.mediaDevices?.getUserMedia) {
                    setStatus(micStatus, 'browser tidak mendukung akses mic.', true);
                    return false;
                }
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                    stream.getTracks().forEach((track) => track.stop());
                    return true;
                } catch (err) {
                    setStatus(micStatus, 'izin mic ditolak atau belum diberikan.', true);
                    return false;
                }
            }

            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            let recognition = null;
            let isListening = false;
            let liveFinalBuffer = '';

            if (SpeechRecognition) {
                recognition = new SpeechRecognition();
                recognition.lang = 'id-ID';
                recognition.interimResults = true;
                recognition.continuous = true;

                recognition.onstart = function () {
                    isListening = true;
                    liveFinalBuffer = '';
                    toggleListening(true);
                    setStatus(micStatus, 'mendengarkan...');
                };

                recognition.onend = function () {
                    isListening = false;
                    toggleListening(false);
                    setStatus(micStatus, 'siap');
                };

                recognition.onerror = function () {
                    setStatus(micStatus, 'terjadi kesalahan saat mendengarkan.', true);
                };

                recognition.onresult = function (event) {
                    let finalTranscript = '';
                    let interimTranscript = '';

                    for (let i = event.resultIndex; i < event.results.length; i++) {
                        const transcript = event.results[i][0].transcript;
                        if (event.results[i].isFinal) {
                            finalTranscript += transcript + ' ';
                        } else {
                            interimTranscript += transcript + ' ';
                        }
                    }

                    const finalChunk = finalTranscript.trim();
                    if (finalChunk) {
                        liveFinalBuffer = `${liveFinalBuffer} ${finalChunk}`.trim();
                        textInput.value = (textInput.value + ' ' + finalChunk).trim();
                    }

                    if (micVisual) {
                        const interimChunk = interimTranscript.trim();
                        const liveText = `${liveFinalBuffer} ${interimChunk}`.trim();
                        micVisual.textContent = liveText ? `Transkrip sementara: ${liveText}` : 'Transkrip sementara: -';
                    }
                };
            } else {
                micBtn.disabled = true;
                setStatus(micStatus, 'Speech-to-Text tidak didukung di browser ini.', true);
            }

            micBtn.addEventListener('click', async function () {
                if (!isSecureContextOk()) {
                    setStatus(micStatus, 'butuh HTTPS atau localhost untuk akses mic.', true);
                    return;
                }
                if (!recognition) return;

                try {
                    if (isListening) {
                        recognition.stop();
                        return;
                    }
                    const granted = await requestMicPermission();
                    if (!granted) return;
                    recognition.start();
                } catch (e) {
                    setStatus(micStatus, 'gagal memulai (cek izin mic).', true);
                }
            });

            function setExtractLoading(isLoading) {
                extractBtn.disabled = isLoading;
                extractBtnText.textContent = isLoading ? 'Memproses...' : 'Mulai Ekstraksi';
                extractBtnSpinner.classList.toggle('d-none', !isLoading);
            }

            function setExtractStatus(text, isError) {
                const el = extractStatus;
                const textNode = el.querySelector ? el.querySelector('span:not(.dot)') : null;
                if (textNode) textNode.textContent = text;
                else el.textContent = `Status: ${text}`;
                el.classList.toggle('error', !!isError);
                el.classList.toggle('ready', !isError);
            }

            function clearResults() {
                extractResults.classList.add('d-none');
                const emptyState = document.getElementById('empty-state');
                if (emptyState) emptyState.classList.remove('d-none');
                pasienWrapper?.classList.add('d-none');
                resultOriginal.textContent = '';
                resultEntities.innerHTML = '';
            }

            function escapeHtml(value) {
                return value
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

            function setSaveLoading(isLoading) {
                saveBtn.disabled = isLoading;
                saveBtnText.textContent = isLoading ? 'Menyimpan...' : 'Simpan';
                saveBtnSpinner.classList.toggle('d-none', !isLoading);
            }

            function setSaveStatus(text, isError) {
                const el = saveStatus;
                const textNode = el.querySelector ? el.querySelector('span:not(.dot)') : null;
                if (textNode) textNode.textContent = text;
                else el.textContent = `Status simpan: ${text}`;
                el.classList.toggle('error', !!isError);
                el.classList.toggle('ready', !isError && text === 'berhasil');
            }

            function resetSaveState() {
                lastResponse = null;
                saveBtn.disabled = true;
                saveBtn.classList.add('d-none');
                setSaveStatus('-', false);
            }

            extractBtn.addEventListener('click', async function () {
                const text = textInput.value.trim();
                if (!text) {
                    setExtractStatus('isi teks terlebih dahulu.', true);
                    return;
                }

                const url = extractBtn.getAttribute('data-url');
                setExtractLoading(true);
                clearResults();
                resetSaveState();
                setExtractStatus('mengirim ke NER API...', false);

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                        },
                        body: JSON.stringify({ text })
                    });

                    if (!response.ok) {
                        throw new Error('Gagal memanggil NER API');
                    }

                    const data = await response.json();
                    const entities = Array.isArray(data.entities) ? data.entities : [];

                    lastResponse = data;
                    saveBtn.disabled = false;
                    saveBtn.classList.remove('d-none');

                    resultOriginal.innerHTML = renderHighlightedOriginal(data.original_text ?? '', entities);

                    if (entities.length === 0) {
                        resultEntities.innerHTML = '<tr><td colspan="4" class="text-muted">Tidak ada entitas terdeteksi.</td></tr>';
                    } else {
                        resultEntities.innerHTML = entities.map((ent) => {
                            const pos = `${ent.start_pos}-${ent.end_pos}`;
                            return `<tr>
                                <td>${ent.text}</td>
                                <td>${ent.label}</td>
                            </tr>`;
                        }).join('');
                    }

                    extractResults.classList.remove('d-none');
                    const emptyState = document.getElementById('empty-state');
                    if (emptyState) emptyState.classList.add('d-none');
                    setExtractStatus('selesai', false);
                } catch (err) {
                    setExtractStatus('gagal memproses.', true);
                    saveBtn.disabled = true;
                    saveBtn.classList.add('d-none');
                } finally {
                    setExtractLoading(false);
                }
            });

            saveBtn.addEventListener('click', async function () {
                const pasienId = pasienInput?.value?.trim();
                if (!pasienId) {
                    setSaveStatus('pasien wajib dipilih.', true);
                    return;
                }
                if (!lastResponse) {
                    setSaveStatus('belum ada hasil ekstraksi.', true);
                    return;
                }

                setSaveLoading(true);
                setSaveStatus('menyimpan...', false);

                try {
                    const response = await fetch(saveBtn.getAttribute('data-url'), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                        },
                        body: JSON.stringify({
                            pasien_id: pasienId,
                            original_text: lastResponse.original_text ?? textInput.value.trim(),
                            response_text: lastResponse
                        })
                    });

                    if (!response.ok) {
                        throw new Error('Gagal menyimpan');
                    }

                    const payload = await response.json();
                    setSaveStatus('berhasil', false);

                    if (payload?.id) {
                        const template = saveBtn.getAttribute('data-show-template');
                        if (template) {
                            window.location.href = template.replace('__ID__', payload.id);
                        }
                    }
                } catch (err) {
                    setSaveStatus('gagal menyimpan.', true);
                } finally {
                    setSaveLoading(false);
                }
            });
        })();
    </script>
@endpush
