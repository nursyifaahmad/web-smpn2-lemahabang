@extends('cbt.layout')

@section('title', 'Login Siswa - CBT SMPN 2 Lemahabang')

@section('content')
<div class="max-w-md mx-auto px-4 py-8 sm:py-12">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-6 sm:p-8">
        
        <!-- Header & Logo -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 mb-3 shadow-inner">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                </svg>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight">Portal Ujian Siswa</h2>
            <p class="text-xs text-slate-500 mt-1">UTS & UAS Berbasis Komputer & Smartphone</p>
        </div>

        @if(session('error'))
            <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-rose-700 text-xs flex items-start space-x-2">
                <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('cbt.login.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="nisn" class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">
                    Nomor Induk Siswa Nasional (NISN)
                </label>
                <div class="relative">
                    <input 
                        type="text" 
                        name="nisn" 
                        id="nisn" 
                        inputmode="numeric" 
                        value="{{ old('nisn') }}" 
                        placeholder="Contoh: 0081234001" 
                        required 
                        autofocus
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent text-sm transition"
                    >
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">
                    Password / PIN Siswa
                </label>
                <div class="relative">
                    <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        placeholder="Masukkan password Anda" 
                        required 
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent text-sm transition"
                    >
                </div>
            </div>

            <button 
                type="submit" 
                class="w-full py-3.5 px-4 bg-gradient-to-r from-blue-700 to-indigo-600 hover:from-blue-800 hover:to-indigo-700 text-white font-bold rounded-xl text-sm shadow-md hover:shadow-lg transition duration-200 transform active:scale-[0.99] flex items-center justify-center space-x-2"
            >
                <span>Masuk ke Ruang Ujian</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </button>
        </form>

        <!-- Petunjuk Keamanan & Multi-Device Guide -->
        <div class="mt-6 pt-5 border-t border-slate-100">
            <h3 class="text-xs font-bold text-slate-700 mb-2 flex items-center space-x-1.5">
                <svg class="w-3.5 h-3.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
                <span>Petunjuk Tata Tertib HP Siswa:</span>
            </h3>
            <ul class="text-[11px] text-slate-500 space-y-1.5 leading-relaxed">
                <li>• <strong>Pengguna iPhone:</strong> Aktifkan <em>Akses Terpandu</em> (tekan tombol power 3x) setelah masuk agar notifikasi WhatsApp terblokir.</li>
                <li>• <strong>Pengguna Android:</strong> Disarankan membuka melalui aplikasi <em>Exambro</em> resmi sekolah.</li>
                <li>• <strong>Perhatian:</strong> Sistem mencatat setiap perpindahan tab / aplikasi. Melebihi 3x pelanggaran akan mengunci ujian Anda!</li>
            </ul>
        </div>
    </div>
</div>
@endsection
