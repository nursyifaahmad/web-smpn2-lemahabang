<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CBT Mandiri') - SMPN 2 Lemahabang</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon-192x192.png') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS (CDN standalone optimized) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Mencegah seleksi teks dan klik kanan di seluruh area ujian */
        body {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            -webkit-touch-callout: none;
        }
        input, textarea {
            -webkit-user-select: auto;
            user-select: auto;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex flex-col justify-between selection:bg-none">

    <!-- Top Navigation Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-blue-700 to-indigo-600 flex items-center justify-center text-white font-black text-lg shadow-sm">
                    2
                </div>
                <div>
                    <h1 class="text-sm font-bold text-slate-900 leading-tight">CBT SMPN 2 Lemahabang</h1>
                    <p class="text-[11px] font-medium text-slate-500">Sistem Evaluasi Digital Terpadu</p>
                </div>
            </div>

            @if(session()->has('cbt_student_id'))
                <div class="flex items-center space-x-3">
                    <div class="hidden sm:block text-right">
                        <div class="text-xs font-bold text-slate-800">{{ session('cbt_student_name') }}</div>
                        <div class="text-[11px] text-slate-500">Kelas {{ session('cbt_student_classroom') }} • {{ session('cbt_student_room') }}</div>
                    </div>
                    <a href="{{ route('cbt.logout') }}" onclick="return confirm('Apakah Anda yakin ingin keluar?');" class="text-xs font-semibold px-3 py-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 transition">
                        Keluar
                    </a>
                </div>
            @endif
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Simple Footer -->
    <footer class="bg-white border-t border-slate-200 py-3 px-4 text-center text-xs text-slate-400">
        <div class="inline-flex flex-wrap items-center justify-center gap-2">
            <span>&copy; {{ date('Y') }} SMP Negeri 2 Lemahabang &bull; CBT Assessment Engine</span>
            <span class="px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200 text-[10px] font-bold font-mono text-slate-600" title="Versi Website (Semantic Versioning)">v{{ config('app.version', '1.0.0') }}</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
