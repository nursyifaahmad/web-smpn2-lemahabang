@extends('cbt.layout')

@section('title', 'Ujian Selesai - CBT SMPN 2 Lemahabang')

@section('content')
<div class="max-w-md mx-auto px-4 py-8 sm:py-12">
    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6 sm:p-8 text-center">
        
        <!-- Icon Success -->
        <div class="w-20 h-20 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-4 shadow-inner">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <span class="inline-block px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-emerald-100 text-emerald-800 mb-2">
            Status: Jawaban Berhasil Diterima
        </span>

        <h2 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight">Terima Kasih!</h2>
        <p class="text-xs text-slate-500 mt-1">Ujian Anda telah selesai dan data berhasil tersimpan di server sekolah.</p>

        <!-- Bukti Ringkasan Pengerjaan -->
        <div class="my-6 p-4 bg-slate-50 rounded-2xl border border-slate-100 text-left text-xs space-y-2.5">
            <div class="flex justify-between items-center pb-2 border-b border-slate-200">
                <span class="text-slate-500">Nama Siswa:</span>
                <span class="font-bold text-slate-900">{{ $student->name }}</span>
            </div>
            <div class="flex justify-between items-center pb-2 border-b border-slate-200">
                <span class="text-slate-500">NISN / Kelas:</span>
                <span class="font-bold text-slate-900">{{ $student->nisn }} / {{ $student->classroom }}</span>
            </div>
            <div class="flex justify-between items-center pb-2 border-b border-slate-200">
                <span class="text-slate-500">Mata Pelajaran:</span>
                <span class="font-bold text-blue-700">{{ $exam->subject->name ?? 'Mapel' }}</span>
            </div>
            <div class="flex justify-between items-center pb-2 border-b border-slate-200">
                <span class="text-slate-500">Waktu Selesai:</span>
                <span class="font-mono font-semibold text-slate-800">{{ $attempt->submitted_at ? $attempt->submitted_at->format('d/m/Y H:i:s') : now()->format('d/m/Y H:i:s') }} WIB</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-slate-500">Jumlah Terjawab:</span>
                <span class="font-bold text-emerald-600">{{ $answeredQuestions }} dari {{ $totalQuestions }} Soal</span>
            </div>
        </div>

        <a 
            href="{{ route('cbt.dashboard') }}" 
            class="w-full py-3.5 px-4 bg-slate-900 hover:bg-black text-white font-bold rounded-2xl text-xs sm:text-sm shadow-md transition flex items-center justify-center space-x-2"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span>Kembali ke Beranda Ujian</span>
        </a>
    </div>
</div>
@endsection
