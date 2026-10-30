@extends('cbt.layout')

@section('title', 'Daftar Ujian - CBT SMPN 2 Lemahabang')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-6 sm:py-8">
    
    <!-- Profil Singkat Siswa -->
    <div class="bg-gradient-to-r from-blue-700 via-indigo-700 to-indigo-800 rounded-2xl p-5 sm:p-6 text-white shadow-lg mb-6 relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-block px-2.5 py-0.5 bg-white/20 text-white rounded-md text-[11px] font-bold tracking-wider uppercase mb-1.5 backdrop-blur-sm">
                    Peserta Ujian Resmi
                </span>
                <h2 class="text-xl sm:text-2xl font-black tracking-tight">{{ $student->name }}</h2>
                <div class="flex flex-wrap items-center gap-y-1 gap-x-3 text-xs text-blue-100 mt-1">
                    <span>NISN: <strong>{{ $student->nisn }}</strong></span>
                    <span>•</span>
                    <span>Kelas: <strong>{{ $student->classroom }}</strong> (Tingkat {{ $student->grade }})</span>
                    <span>•</span>
                    <span>Ruang: <strong>{{ $student->exam_room }}</strong></span>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-3 border border-white/20 text-center sm:text-right">
                <div class="text-[10px] text-blue-200 uppercase font-semibold">Waktu Server</div>
                <div id="liveClock" class="text-lg font-black tracking-widest">{{ now()->format('H:i:s') }} WIB</div>
            </div>
        </div>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('error'))
        <div class="mb-5 p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-700 text-xs flex items-center justify-between">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Daftar Ujian Aktif -->
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h3 class="text-base sm:text-lg font-bold text-slate-900">Jadwal Ujian Tersedia</h3>
            <p class="text-xs text-slate-500">Pilih mata pelajaran yang sedang diujikan sesuai arahan pengawas ruang.</p>
        </div>
    </div>

    @if($exams->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center shadow-sm">
            <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <h4 class="text-sm font-bold text-slate-800">Tidak Ada Ujian Aktif Saat Ini</h4>
            <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Saat ini belum ada jadwal ujian yang terbuka untuk tingkat kelas Anda. Silakan hubungi proktor/pengawas ruang.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($exams as $exam)
                @php
                    $attempt = $attempts->get($exam->id);
                    $isSubmitted = $attempt && $attempt->status === 'submitted';
                    $isInProgress = $attempt && $attempt->status === 'in_progress';
                    $isLocked = $attempt && $attempt->is_locked;
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold uppercase tracking-wider {{ $exam->exam_type === 'UTS' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $exam->exam_type }}
                            </span>
                            <span class="text-[11px] font-semibold text-slate-400">
                                Durasi: {{ $exam->duration_minutes }} Menit
                            </span>
                        </div>

                        <h4 class="text-base font-bold text-slate-900">{{ $exam->title }}</h4>
                        <p class="text-xs text-blue-600 font-semibold mt-0.5">{{ $exam->subject->name ?? 'Mata Pelajaran' }}</p>

                        <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] text-slate-500 space-y-1">
                            <div>• Jumlah Soal: <strong>{{ $exam->questionBank->total_questions ?? 0 }} Butir</strong></div>
                            <div>• Batas Toleransi Keluar Layar: <strong>Maks {{ $exam->max_violations }}x</strong></div>
                        </div>
                    </div>

                    <div class="mt-5 pt-3">
                        @if($isSubmitted)
                            <div class="flex items-center justify-between p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800">
                                <div class="text-xs font-bold">✓ Sudah Selesai Dikerjakan</div>
                                <a href="{{ route('cbt.result', $exam->id) }}" class="text-xs font-bold text-emerald-700 underline">
                                    Lihat Bukti
                                </a>
                            </div>
                        @elseif($isLocked)
                            <button 
                                onclick="openTokenModal({{ $exam->id }}, '{{ addslashes($exam->title) }}')"
                                class="w-full py-2.5 px-4 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-xs shadow transition flex items-center justify-center space-x-1.5"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                                <span>Terkunci (Hubungi Pengawas)</span>
                            </button>
                        @elseif($isInProgress)
                            <a 
                                href="{{ route('cbt.room', $exam->id) }}"
                                class="w-full py-2.5 px-4 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl text-xs shadow transition flex items-center justify-center space-x-1.5"
                            >
                                <span>Lanjutkan Pengerjaan</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </a>
                        @else
                            <button 
                                onclick="openTokenModal({{ $exam->id }}, '{{ addslashes($exam->title) }}')"
                                class="w-full py-2.5 px-4 bg-blue-700 hover:bg-blue-800 text-white font-bold rounded-xl text-xs shadow transition flex items-center justify-center space-x-1.5"
                            >
                                <span>Mulai Kerjakan Soal</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Modal Verifikasi Token Ujian -->
<div id="tokenModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-slate-100">
        <div class="text-center mb-4">
            <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                </svg>
            </div>
            <h3 class="text-base font-bold text-slate-800">Masukkan Token Sesi</h3>
            <p id="modalExamTitle" class="text-xs text-slate-500 mt-0.5">Ujian Mata Pelajaran</p>
        </div>

        <div id="modalAlert" class="hidden mb-3 p-2.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl text-center"></div>

        <form id="tokenForm" onsubmit="submitToken(event)">
            <input type="hidden" id="modalExamId">
            <div class="mb-4">
                <label for="examToken" class="block text-center text-xs font-semibold text-slate-600 mb-2">
                    Minta 5 Huruf Token ke Pengawas Ruang:
                </label>
                <input 
                    type="text" 
                    id="examToken" 
                    required 
                    maxlength="10" 
                    placeholder="CONTOH: IPA7A"
                    class="w-full text-center tracking-widest text-xl font-black py-3 rounded-xl border-2 border-slate-300 focus:border-blue-600 focus:ring-0 uppercase placeholder-slate-300"
                >
            </div>

            <div class="flex items-center space-x-2">
                <button 
                    type="button" 
                    onclick="closeTokenModal()" 
                    class="w-1/2 py-2.5 px-3 rounded-xl border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-50 transition"
                >
                    Batal
                </button>
                <button 
                    type="submit" 
                    id="btnSubmitToken"
                    class="w-1/2 py-2.5 px-3 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold shadow transition"
                >
                    Mulai Ujian
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Live Clock WIB
    setInterval(() => {
        const now = new Date();
        const str = now.toLocaleTimeString('id-ID', { hour12: false }) + ' WIB';
        const el = document.getElementById('liveClock');
        if (el) el.textContent = str;
    }, 1000);

    function openTokenModal(examId, examTitle) {
        document.getElementById('modalExamId').value = examId;
        document.getElementById('modalExamTitle').textContent = examTitle;
        document.getElementById('examToken').value = '';
        document.getElementById('modalAlert').classList.add('hidden');
        document.getElementById('tokenModal').classList.remove('hidden');
        setTimeout(() => document.getElementById('examToken').focus(), 100);
    }

    function closeTokenModal() {
        document.getElementById('tokenModal').classList.add('hidden');
    }

    async function submitToken(e) {
        e.preventDefault();
        const examId = document.getElementById('modalExamId').value;
        const token = document.getElementById('examToken').value.trim();
        const alertEl = document.getElementById('modalAlert');
        const btn = document.getElementById('btnSubmitToken');

        if (!token) return;

        btn.disabled = true;
        btn.textContent = 'Memverifikasi...';
        alertEl.classList.add('hidden');

        try {
            const res = await fetch(`/cbt/exam/${examId}/verify-token`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ token: token })
            });

            const data = await res.json();
            if (data.success) {
                window.location.href = data.redirect;
            } else {
                alertEl.textContent = data.message || 'Token tidak valid!';
                alertEl.classList.remove('hidden');
                btn.disabled = false;
                btn.textContent = 'Mulai Ujian';
            }
        } catch (err) {
            alertEl.textContent = 'Terjadi kesalahan jaringan. Coba lagi.';
            alertEl.classList.remove('hidden');
            btn.disabled = false;
            btn.textContent = 'Mulai Ujian';
        }
    }
</script>
@endpush
