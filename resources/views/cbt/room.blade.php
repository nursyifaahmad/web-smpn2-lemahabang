@extends('cbt.layout')

@section('title', 'Ruang Ujian: ' . $exam->title)

@section('content')
<style>
    .cbt-rich-content p {
        margin-top: 0;
        margin-bottom: 0.5rem;
    }
    .cbt-rich-content p:last-child {
        margin-bottom: 0;
    }
    .cbt-rich-content ul {
        list-style-type: disc;
        padding-left: 1.4rem;
        margin: 0.4rem 0 0.6rem;
    }
    .cbt-rich-content ol {
        list-style-type: decimal;
        padding-left: 1.4rem;
        margin: 0.4rem 0 0.6rem;
    }
    .cbt-rich-content li {
        margin-bottom: 0.25rem;
    }
    .cbt-rich-content table {
        width: 100%;
        border-collapse: collapse;
        margin: 0.65rem 0;
        font-size: 0.875em;
        display: block;
        overflow-x: auto;
    }
    @media (min-width: 640px) {
        .cbt-rich-content table {
            display: table;
        }
    }
    .cbt-rich-content th,
    .cbt-rich-content td {
        border: 1px solid #cbd5e1;
        padding: 0.45rem 0.65rem;
        text-align: left;
        vertical-align: top;
    }
    .cbt-rich-content th {
        background-color: #f1f5f9;
        font-weight: 700;
    }
    .cbt-rich-content img {
        max-width: 100%;
        height: auto;
        border-radius: 0.5rem;
        margin: 0.35rem 0;
    }
    .cbt-rich-content blockquote {
        border-left: 3px solid #94a3b8;
        padding-left: 0.75rem;
        color: #475569;
        margin: 0.5rem 0;
    }
    .cbt-rich-content sup {
        font-size: 0.75em;
        vertical-align: super;
    }
    .cbt-rich-content sub {
        font-size: 0.75em;
        vertical-align: sub;
    }
</style>
<div id="cbtApp" class="max-w-4xl mx-auto px-3 sm:px-4 py-3 sm:py-6 select-none relative min-h-[85vh] flex flex-col justify-between">
    
    <!-- Top Bar: Mapel, Timer, & Tombol Daftar Soal -->
    <div class="bg-white rounded-2xl border border-slate-200 p-3 sm:p-4 shadow-sm mb-4 sticky top-16 z-20">
        <div class="flex items-center justify-between gap-2">
            <div>
                <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded bg-blue-100 text-blue-800">
                    {{ $exam->subject->code ?? 'MAPEL' }}
                </span>
                <h2 class="text-xs sm:text-sm font-bold text-slate-900 mt-1 line-clamp-1">{{ $exam->title }}</h2>
            </div>

            <!-- Timer Countdown -->
            <div class="flex items-center space-x-2">
                <div class="bg-slate-900 text-white px-3 py-1.5 rounded-xl flex items-center space-x-1.5 shadow-inner">
                    <svg class="w-4 h-4 text-amber-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span id="examTimer" class="font-mono text-xs sm:text-sm font-black tracking-wider">--:--:--</span>
                </div>

                <!-- Tombol Buka Modal Grid Soal -->
                <button 
                    onclick="openGridModal()" 
                    class="bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold px-3 py-1.5 rounded-xl text-xs flex items-center space-x-1 border border-blue-200 transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                    </svg>
                    <span class="hidden sm:inline">Daftar Soal</span>
                </button>
            </div>
        </div>

        <!-- Indikator Pelanggaran Layar -->
        <div class="mt-2.5 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
            <div class="flex items-center space-x-1.5">
                <span class="text-slate-500">Status Keamanan:</span>
                <span id="violationBadge" class="font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                    Aman (0/{{ $maxViolations }} Pelanggaran)
                </span>
            </div>
            <div id="saveStatus" class="text-slate-400 font-medium text-[10px] flex items-center space-x-1">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                <span>Tersimpan Otomatis</span>
            </div>
        </div>
    </div>

    <!-- Area Lembar Soal -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 shadow-sm flex-grow mb-4 flex flex-col justify-between">
        <div>
            <!-- Nomor Soal & Flag Ragu -->
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <div class="flex items-center space-x-2">
                    <span class="w-8 h-8 rounded-xl bg-blue-700 text-white font-black text-sm flex items-center justify-center shadow-sm">
                        <span id="currentQuestionNumber">1</span>
                    </span>
                    <span class="text-xs font-bold text-slate-600">dari <span id="totalQuestionsCount">0</span> Soal</span>
                </div>

                <!-- Tombol Checkbox Ragu-Ragu -->
                <button 
                    id="btnDoubtful" 
                    onclick="toggleDoubtful()" 
                    class="px-3 py-1.5 rounded-xl border border-amber-300 text-amber-700 bg-amber-50 hover:bg-amber-100 text-xs font-bold flex items-center space-x-1.5 transition"
                >
                    <input type="checkbox" id="checkboxDoubtful" class="rounded text-amber-500 focus:ring-0 pointer-events-none">
                    <span>Ragu-Ragu</span>
                </button>
            </div>

            <!-- Teks Pertanyaan & Gambar -->
            <div class="prose max-w-none text-slate-800 text-sm sm:text-base leading-relaxed mb-6">
                <div id="questionText" class="font-medium cbt-rich-content">Memuat soal...</div>
                <div id="questionImageContainer" class="mt-3 hidden">
                    <img id="questionImage" src="" alt="Gambar Soal" class="max-h-64 rounded-xl border border-slate-200 shadow-sm mx-auto">
                </div>
            </div>

            <!-- Pilihan Jawaban (A, B, C, D) -->
            <div id="optionsContainer" class="space-y-3">
                <!-- Diisi via JavaScript -->
            </div>
        </div>

        <!-- Tombol Navigasi Bawah -->
        <div class="mt-8 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
            <button 
                id="btnPrev" 
                onclick="prevQuestion()" 
                class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-bold text-xs sm:text-sm hover:bg-slate-50 transition flex items-center space-x-1"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span>Sebelumnya</span>
            </button>

            <button 
                id="btnNext" 
                onclick="nextQuestion()" 
                class="px-5 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs sm:text-sm shadow transition flex items-center space-x-1"
            >
                <span>Selanjutnya</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>

            <button 
                id="btnFinish" 
                onclick="openFinishModal()" 
                class="hidden px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm shadow transition flex items-center space-x-1"
            >
                <span>Selesaikan Ujian</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </button>
        </div>
    </div>
</div>

<!-- ================= MODAL FULLSCREEN ENFORCEMENT ================= -->
<div id="fullscreenModal" class="fixed inset-0 z-50 bg-slate-900/90 backdrop-blur-md flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl">
        <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
            </svg>
        </div>
        <h3 class="text-lg font-black text-slate-800">Mode Layar Penuh Ujian</h3>
        <p class="text-xs text-slate-500 mt-2 leading-relaxed">
            Demi menjaga integritas ujian, halaman soal wajib berjalan dalam mode layar penuh (*Fullscreen*). Dilarang membuka aplikasi lain atau notifikasi.
        </p>
        <button 
            onclick="enterExamFullscreen()" 
            class="mt-6 w-full py-3.5 bg-blue-700 hover:bg-blue-800 text-white font-bold rounded-2xl text-xs sm:text-sm shadow-lg transition active:scale-[0.98]"
        >
            Buka Lembar Ujian Sekarang
        </button>
    </div>
</div>

<!-- ================= MODAL PERINGATAN PELANGGARAN ================= -->
<div id="violationWarningModal" class="fixed inset-0 z-50 hidden bg-rose-950/80 backdrop-blur-md flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border-4 border-rose-500 animate-bounce">
        <div class="w-16 h-16 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-3">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
        </div>
        <h3 id="violationTitle" class="text-base font-black text-rose-700">Peringatan Kecurangan!</h3>
        <p id="violationDesc" class="text-xs text-slate-600 mt-2 leading-relaxed">
            Anda terdeteksi meninggalkan layar ujian.
        </p>
        <div class="mt-4 p-2.5 bg-rose-50 rounded-xl text-rose-800 text-xs font-bold">
            Pelanggaran: <span id="violationCurrentCount">1</span> dari {{ $maxViolations }} Toleransi
        </div>
        <button 
            onclick="closeViolationWarning()" 
            class="mt-5 w-full py-3 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-xs shadow transition"
        >
            Saya Mengerti & Kembali Mengerjakan
        </button>
    </div>
</div>

<!-- ================= MODAL LAYAR TERKUNCI (LOCKDOWN) ================= -->
<div id="lockdownModal" class="fixed inset-0 z-50 hidden bg-rose-900 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border-4 border-rose-600">
        <div class="w-16 h-16 rounded-full bg-rose-600 text-white flex items-center justify-center mx-auto mb-3 shadow-lg">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
        </div>
        <h3 class="text-lg font-black text-rose-700">UJIAN TERKUNCI!</h3>
        <p class="text-xs text-slate-600 mt-2 leading-relaxed">
            Ujian Anda telah terkunci secara otomatis karena telah melebihi batas toleransi kecurangan (beralih tab / aplikasi lain).
        </p>
        <p class="text-xs font-bold text-slate-800 mt-3">
            Silakan panggil Pengawas Ruang untuk membuka kunci lembar ujian Anda.
        </p>

        <div id="unlockAlert" class="hidden mt-3 p-2 bg-rose-50 text-rose-700 text-xs rounded-xl font-medium"></div>

        <form id="unlockForm" onsubmit="submitUnlock(event)" class="mt-4 pt-3 border-t border-slate-100">
            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">
                PIN Buka Kunci Pengawas:
            </label>
            <input 
                type="password" 
                id="supervisorPin" 
                required 
                maxlength="10" 
                placeholder="PIN Pengawas Ruang" 
                class="w-full text-center text-lg font-mono font-bold tracking-widest py-2.5 border-2 border-slate-300 rounded-xl focus:border-rose-600 focus:ring-0 mb-3"
            >
            <button 
                type="submit" 
                id="btnUnlock"
                class="w-full py-3 bg-slate-900 hover:bg-black text-white font-bold rounded-xl text-xs shadow transition"
            >
                Buka Kunci Ujian
            </button>
        </form>
    </div>
</div>

<!-- ================= MODAL DAFTAR NOMOR SOAL (GRID) ================= -->
<div id="gridModal" class="fixed inset-0 z-40 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-5 sm:p-6 shadow-2xl flex flex-col max-h-[85vh]">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Daftar Butir Soal</h3>
                <p class="text-[11px] text-slate-500">Ketuk nomor untuk langsung menuju soal tersebut.</p>
            </div>
            <button onclick="closeGridModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center">
                ✕
            </button>
        </div>

        <!-- Legenda Warna -->
        <div class="flex items-center gap-3 py-3 border-b border-slate-100 text-[10px] text-slate-600">
            <div class="flex items-center space-x-1">
                <span class="w-3.5 h-3.5 rounded bg-blue-600"></span>
                <span>Aktif</span>
            </div>
            <div class="flex items-center space-x-1">
                <span class="w-3.5 h-3.5 rounded bg-emerald-600"></span>
                <span>Dijawab</span>
            </div>
            <div class="flex items-center space-x-1">
                <span class="w-3.5 h-3.5 rounded bg-amber-400"></span>
                <span>Ragu</span>
            </div>
            <div class="flex items-center space-x-1">
                <span class="w-3.5 h-3.5 rounded bg-slate-200"></span>
                <span>Belum</span>
            </div>
        </div>

        <!-- Grid Buttons -->
        <div id="questionGridContainer" class="grid grid-cols-5 sm:grid-cols-8 gap-2 py-4 overflow-y-auto">
            <!-- Diisi via JS -->
        </div>

        <div class="pt-3 border-t border-slate-100">
            <button onclick="closeGridModal()" class="w-full py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- ================= MODAL SELESAI UJIAN ================= -->
<div id="finishModal" class="fixed inset-0 z-40 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl">
        <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <h3 class="text-base font-black text-slate-800">Konfirmasi Selesai Ujian</h3>
        <p class="text-xs text-slate-500 mt-1">Pastikan Anda telah memeriksa semua butir soal.</p>

        <div class="my-4 p-3 bg-slate-50 rounded-2xl border border-slate-100 text-xs text-left space-y-1.5">
            <div class="flex justify-between">
                <span class="text-slate-500">Total Soal:</span>
                <span class="font-bold text-slate-800" id="summaryTotal">0</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Sudah Dijawab:</span>
                <span class="font-bold text-emerald-600" id="summaryAnswered">0</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Belum Dijawab:</span>
                <span class="font-bold text-rose-600" id="summaryUnanswered">0</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Masih Ragu-Ragu:</span>
                <span class="font-bold text-amber-600" id="summaryDoubtful">0</span>
            </div>
        </div>

        <div class="flex items-center space-x-2">
            <button 
                onclick="closeFinishModal()" 
                class="w-1/2 py-2.5 border border-slate-200 text-slate-600 text-xs font-bold rounded-xl hover:bg-slate-50"
            >
                Cek Lagi
            </button>
            <button 
                onclick="submitFinishExam()" 
                id="btnConfirmFinish"
                class="w-1/2 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow"
            >
                Ya, Kumpulkan
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Inisialisasi Data dari Server
    const EXAM_ID = {{ $exam->id }};
    const MAX_VIOLATIONS = {{ $maxViolations }};
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;
    const questions = {!! $questionsJson !!};
    let savedAnswers = {!! $savedAnswersJson !!};
    let remainingSeconds = {{ $remainingSeconds }};
    let currentIdx = 0;
    let violationCount = {{ $attempt->violation_count }};
    let isLocked = {{ $attempt->is_locked ? 'true' : 'false' }};
    let isFinished = false;

    // Cache LocalStorage Key
    const LS_KEY = `cbt_exam_${EXAM_ID}_answers`;
    
    // Sinkronisasi dengan localStorage jika ada data lokal yang lebih baru
    try {
        const local = localStorage.getItem(LS_KEY);
        if (local) {
            const parsed = JSON.parse(local);
            savedAnswers = Object.assign({}, savedAnswers, parsed);
        }
    } catch(e) {}

    document.getElementById('totalQuestionsCount').textContent = questions.length;

    // Inisialisasi Audio Peringatan Synthesizer (Bebas aset eksternal)
    function playWarningBeep() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sawtooth';
            osc.frequency.setValueAtTime(800, ctx.currentTime);
            osc.frequency.exponentialRampToValueAtTime(300, ctx.currentTime + 0.4);
            gain.gain.setValueAtTime(0.3, ctx.currentTime);
            gain.gain.linearRampToValueAtTime(0.01, ctx.currentTime + 0.4);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.4);
        } catch(e) {}
    }

    // ================= FULLSCREEN & LOCKDOWN =================
    let hasEnteredExam = false;

    function isFullscreen() {
        return !!(document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || document.msFullscreenElement);
    }

    function enterExamFullscreen() {
        const elem = document.documentElement;
        if (elem.requestFullscreen) {
            elem.requestFullscreen().catch(() => {});
        } else if (elem.webkitRequestFullscreen) {
            elem.webkitRequestFullscreen();
        } else if (elem.mozRequestFullScreen) {
            elem.mozRequestFullScreen();
        } else if (elem.msRequestFullscreen) {
            elem.msRequestFullscreen();
        }
        hasEnteredExam = true;
        document.getElementById('fullscreenModal').classList.add('hidden');
        renderQuestion(currentIdx);
    }

    if (isLocked) {
        document.getElementById('lockdownModal').classList.remove('hidden');
    }


    // ================= TIMER COUNTDOWN =================
    function startTimer() {
        const timerEl = document.getElementById('examTimer');
        const interval = setInterval(() => {
            if (isFinished || isLocked) return;

            if (remainingSeconds <= 0) {
                clearInterval(interval);
                timerEl.textContent = '00:00:00';
                autoSubmitWhenTimeOut();
                return;
            }

            remainingSeconds--;
            const h = Math.floor(remainingSeconds / 3600);
            const m = Math.floor((remainingSeconds % 3600) / 60);
            const s = remainingSeconds % 60;
            timerEl.textContent = 
                `${h.toString().padStart(2, '0')}:${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;

            if (remainingSeconds <= 300) { // < 5 Menit
                timerEl.parentElement.classList.remove('bg-slate-900');
                timerEl.parentElement.classList.add('bg-rose-600', 'animate-pulse');
            }
        }, 1000);
    }
    startTimer();

    // ================= RENDER SOAL & OPSI =================
    function renderQuestion(idx) {
        if (!questions || questions.length === 0) return;
        currentIdx = idx;
        const q = questions[idx];

        document.getElementById('currentQuestionNumber').textContent = idx + 1;
        document.getElementById('questionText').innerHTML = q.text;

        const imgContainer = document.getElementById('questionImageContainer');
        const imgEl = document.getElementById('questionImage');
        if (q.image) {
            imgEl.src = q.image;
            imgContainer.classList.remove('hidden');
        } else {
            imgContainer.classList.add('hidden');
        }

        const ans = savedAnswers[q.id] || {};
        const isDoubt = !!ans.is_doubtful;
        document.getElementById('checkboxDoubtful').checked = isDoubt;
        const btnDoubtful = document.getElementById('btnDoubtful');
        if (isDoubt) {
            btnDoubtful.classList.add('bg-amber-400', 'text-amber-950', 'border-amber-500');
            btnDoubtful.classList.remove('bg-amber-50', 'text-amber-700');
        } else {
            btnDoubtful.classList.remove('bg-amber-400', 'text-amber-950', 'border-amber-500');
            btnDoubtful.classList.add('bg-amber-50', 'text-amber-700');
        }

        // Render Opsi Jawaban
        const container = document.getElementById('optionsContainer');
        container.innerHTML = '';

        q.options.forEach((opt, optIndex) => {
            const isSelected = ans.selected_option_id === opt.id;
            const optLetter = String.fromCharCode(65 + optIndex); // A, B, C, D

            const btn = document.createElement('div');
            btn.className = `p-3.5 sm:p-4 rounded-2xl border-2 transition cursor-pointer flex items-center space-x-3 ${
                isSelected 
                    ? 'border-blue-600 bg-blue-50/80 shadow-sm' 
                    : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50'
            }`;
            btn.onclick = () => selectOption(q.id, opt.id);

            btn.innerHTML = `
                <div class="w-8 h-8 rounded-xl font-black text-xs sm:text-sm flex items-center justify-center flex-shrink-0 transition ${
                    isSelected ? 'bg-blue-600 text-white shadow' : 'bg-slate-100 text-slate-700 border border-slate-200'
                }">
                    ${optLetter}
                </div>
                <div class="text-xs sm:text-sm font-semibold text-slate-800 leading-snug flex-grow cbt-rich-content">
                    ${opt.text}
                    ${opt.image ? `<img src="${opt.image}" class="mt-2 max-h-40 rounded-lg">` : ''}
                </div>
            `;
            container.appendChild(btn);
        });

        // Kontrol Tombol Bawah
        const btnPrev = document.getElementById('btnPrev');
        const btnNext = document.getElementById('btnNext');
        const btnFinish = document.getElementById('btnFinish');

        btnPrev.disabled = idx === 0;
        btnPrev.style.opacity = idx === 0 ? '0.4' : '1';

        if (idx === questions.length - 1) {
            btnNext.classList.add('hidden');
            btnFinish.classList.remove('hidden');
        } else {
            btnNext.classList.remove('hidden');
            btnFinish.classList.add('hidden');
        }
    }

    function prevQuestion() {
        if (currentIdx > 0) renderQuestion(currentIdx - 1);
    }

    function nextQuestion() {
        if (currentIdx < questions.length - 1) renderQuestion(currentIdx + 1);
    }

    // ================= SIMPAN JAWABAN =================
    async function selectOption(questionId, optionId) {
        if (!savedAnswers[questionId]) savedAnswers[questionId] = {};
        savedAnswers[questionId].selected_option_id = optionId;

        // Simpan lokal instan (0 milidetik)
        try {
            localStorage.setItem(LS_KEY, JSON.stringify(savedAnswers));
        } catch(e) {}

        renderQuestion(currentIdx);
        syncAnswerToServer(questionId);
    }

    function toggleDoubtful() {
        const q = questions[currentIdx];
        if (!savedAnswers[q.id]) savedAnswers[q.id] = {};
        savedAnswers[q.id].is_doubtful = !savedAnswers[q.id].is_doubtful;

        try {
            localStorage.setItem(LS_KEY, JSON.stringify(savedAnswers));
        } catch(e) {}

        renderQuestion(currentIdx);
        syncAnswerToServer(q.id);
    }

    async function syncAnswerToServer(questionId) {
        const ans = savedAnswers[questionId] || {};
        const statusEl = document.getElementById('saveStatus');
        statusEl.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-ping"></span><span>Menyimpan...</span>';

        try {
            const res = await fetch(`/cbt/exam/${EXAM_ID}/save-answer`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    question_id: questionId,
                    selected_option_id: ans.selected_option_id || null,
                    is_doubtful: ans.is_doubtful || false
                })
            });

            if (res.ok) {
                statusEl.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span><span>Tersimpan Otomatis</span>';
            }
        } catch (e) {
            statusEl.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span><span>Tersimpan Lokal</span>';
        }
    }

    // ================= ANTI-CHEAT ENGINE =================
    let violationLockCooldown = false;

    async function handleViolation(type, description) {
        if (isFinished || isLocked || violationLockCooldown) return;
        violationLockCooldown = true;
        playWarningBeep();

        try {
            const res = await fetch(`/cbt/exam/${EXAM_ID}/record-violation`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ type: type, description: description })
            });

            const data = await res.json();
            if (data.success) {
                violationCount = data.violation_count;
                updateViolationUI();

                if (data.is_locked) {
                    isLocked = true;
                    document.getElementById('lockdownModal').classList.remove('hidden');
                } else {
                    document.getElementById('violationCurrentCount').textContent = violationCount;
                    document.getElementById('violationDesc').textContent = description;
                    document.getElementById('violationWarningModal').classList.remove('hidden');
                }
            }
        } catch(e) {}

        setTimeout(() => { violationLockCooldown = false; }, 1500);
    }

    function updateViolationUI() {
        const badge = document.getElementById('violationBadge');
        if (violationCount === 0) {
            badge.className = 'font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800';
            badge.textContent = `Aman (0/${MAX_VIOLATIONS} Pelanggaran)`;
        } else if (violationCount < MAX_VIOLATIONS) {
            badge.className = 'font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800';
            badge.textContent = `Peringatan (${violationCount}/${MAX_VIOLATIONS} Pelanggaran)`;
        } else {
            badge.className = 'font-bold px-2 py-0.5 rounded-full bg-rose-100 text-rose-800';
            badge.textContent = `TERKUNCI (${violationCount}/${MAX_VIOLATIONS})`;
        }
    }
    updateViolationUI();

    function closeViolationWarning() {
        document.getElementById('violationWarningModal').classList.add('hidden');
        enterExamFullscreen();
    }

    // Deteksi Keluar Layar Penuh (ESC / Tombol Fullscreen Browser)
    function onFullscreenChange() {
        if (!hasEnteredExam || isFinished || isLocked) return;

        if (!isFullscreen()) {
            handleViolation('fullscreen_exit', 'Terdeteksi keluar dari mode Layar Penuh (menekan tombol ESC). Lembar soal ditutup demi integritas ujian!');
        }
    }

    document.addEventListener('fullscreenchange', onFullscreenChange);
    document.addEventListener('webkitfullscreenchange', onFullscreenChange);
    document.addEventListener('mozfullscreenchange', onFullscreenChange);
    document.addEventListener('msfullscreenchange', onFullscreenChange);

    // Deteksi Pergantian Tab & Keluar Jendela Browser
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            handleViolation('tab_switch', 'Terdeteksi beralih tab atau membuka jendela aplikasi lain.');
        }
    });

    window.addEventListener('blur', () => {
        handleViolation('window_blur', 'Fokus layar ujian hilang (membuka notifikasi, floating app, atau split-screen).');
    });

    // Cegah Klik Kanan, Salin, Tempel, dan Pintasan Keyboard
    document.addEventListener('contextmenu', e => e.preventDefault());
    document.addEventListener('copy', e => e.preventDefault());
    document.addEventListener('cut', e => e.preventDefault());
    document.addEventListener('paste', e => e.preventDefault());
    document.addEventListener('keydown', e => {
        // Tangkap tombol ESC langsung saat ditekan di laptop/PC
        if (e.key === 'Escape' || e.keyCode === 27) {
            if (hasEnteredExam && !isFinished && !isLocked) {
                handleViolation('fullscreen_exit', 'Terdeteksi menekan tombol ESC (Keluar Layar Penuh).');
            }
        }
        if ((e.ctrlKey || e.metaKey) && ['c', 'v', 'u', 'p', 's', 'a'].includes(e.key.toLowerCase())) {
            e.preventDefault();
        }
        if (e.key === 'F12' || (e.ctrlKey && e.shiftKey && e.key === 'I')) {
            e.preventDefault();
        }
    });


    // ================= UNLOCK DENGAN PIN PENGAWAS =================
    async function submitUnlock(e) {
        e.preventDefault();
        const pin = document.getElementById('supervisorPin').value.trim();
        const alertEl = document.getElementById('unlockAlert');
        const btn = document.getElementById('btnUnlock');

        if (!pin) return;
        btn.disabled = true;
        btn.textContent = 'Membuka...';
        alertEl.classList.add('hidden');

        try {
            const res = await fetch(`/cbt/exam/${EXAM_ID}/unlock`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ supervisor_pin: pin })
            });

            const data = await res.json();
            if (data.success) {
                isLocked = false;
                document.getElementById('supervisorPin').value = '';
                document.getElementById('lockdownModal').classList.add('hidden');
                violationCount = Math.max(0, MAX_VIOLATIONS - 1);
                updateViolationUI();
                enterExamFullscreen();
            } else {
                alertEl.textContent = data.message || 'PIN Pengawas Salah!';
                alertEl.classList.remove('hidden');
            }
        } catch(err) {
            alertEl.textContent = 'Kesalahan jaringan. Coba lagi.';
            alertEl.classList.remove('hidden');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Buka Kunci Ujian';
        }
    }

    // ================= MODAL GRID SOAL =================
    function openGridModal() {
        const grid = document.getElementById('questionGridContainer');
        grid.innerHTML = '';

        questions.forEach((q, idx) => {
            const ans = savedAnswers[q.id] || {};
            const isCurrent = idx === currentIdx;
            const isAnswered = !!ans.selected_option_id;
            const isDoubt = !!ans.is_doubtful;

            let colorClass = 'bg-slate-100 text-slate-700 border-slate-200';
            if (isCurrent) {
                colorClass = 'bg-blue-600 text-white font-black shadow-md border-blue-700';
            } else if (isDoubt) {
                colorClass = 'bg-amber-400 text-amber-950 font-bold border-amber-500';
            } else if (isAnswered) {
                colorClass = 'bg-emerald-600 text-white font-bold border-emerald-700';
            }

            const btn = document.createElement('button');
            btn.className = `h-11 rounded-xl border text-xs flex items-center justify-center transition active:scale-95 ${colorClass}`;
            btn.textContent = idx + 1;
            btn.onclick = () => {
                closeGridModal();
                renderQuestion(idx);
            };
            grid.appendChild(btn);
        });

        document.getElementById('gridModal').classList.remove('hidden');
    }

    function closeGridModal() {
        document.getElementById('gridModal').classList.add('hidden');
    }

    // ================= SELESAI UJIAN =================
    function openFinishModal() {
        let answered = 0;
        let doubtful = 0;

        questions.forEach(q => {
            const ans = savedAnswers[q.id] || {};
            if (ans.selected_option_id) answered++;
            if (ans.is_doubtful) doubtful++;
        });

        document.getElementById('summaryTotal').textContent = questions.length;
        document.getElementById('summaryAnswered').textContent = answered;
        document.getElementById('summaryUnanswered').textContent = questions.length - answered;
        document.getElementById('summaryDoubtful').textContent = doubtful;

        document.getElementById('finishModal').classList.remove('hidden');
    }

    function closeFinishModal() {
        document.getElementById('finishModal').classList.add('hidden');
    }

    async function submitFinishExam() {
        isFinished = true;
        const btn = document.getElementById('btnConfirmFinish');
        btn.disabled = true;
        btn.textContent = 'Mengumpulkan...';

        try {
            const res = await fetch(`/cbt/exam/${EXAM_ID}/finish`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();
            if (data.success) {
                localStorage.removeItem(LS_KEY);
                window.location.href = data.redirect;
            }
        } catch(e) {
            window.location.href = `/cbt/exam/${EXAM_ID}/finish`;
        }
    }

    function autoSubmitWhenTimeOut() {
        alert('Waktu ujian telah habis! Jawaban Anda sedang dikumpulkan secara otomatis.');
        submitFinishExam();
    }
</script>
@endpush
