<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $maintenance['title'] ?? 'Sedang dalam Pemeliharaan' }} — {{ $schoolName ?? 'SMP Negeri 2 Lemahabang' }}</title>
    <link rel="icon" type="image/png" href="/favicon-32x32.png?v=3">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: radial-gradient(900px circle at 15% 15%, rgba(14, 116, 144, 0.14) 0%, transparent 60%),
                        radial-gradient(800px circle at 85% 85%, rgba(245, 158, 11, 0.12) 0%, transparent 55%),
                        #f8fafc;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .mt-card {
            width: 100%;
            max-width: 36rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.5rem;
            padding: 2.25rem 2rem;
            box-shadow: 0 20px 45px -15px rgba(15, 23, 42, 0.12);
            text-align: center;
        }
        .mt-logo-wrap {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.25rem;
        }
        .mt-logo {
            width: 52px;
            height: 52px;
            object-fit: contain;
        }
        .mt-school {
            text-align: left;
        }
        .mt-school-name {
            font-size: 0.96rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }
        .mt-school-sub {
            font-size: 0.76rem;
            color: #64748b;
        }
        .mt-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.4rem 0.95rem;
            border-radius: 9999px;
            background: #fef3c7;
            border: 1px solid #fde68a;
            color: #92400e;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            margin-bottom: 1rem;
        }
        .mt-title {
            font-size: clamp(1.35rem, 3.2vw, 1.75rem);
            font-weight: 800;
            line-height: 1.28;
            color: #0f172a;
            margin: 0 0 0.85rem;
        }
        .mt-msg {
            font-size: 0.95rem;
            line-height: 1.65;
            color: #475569;
            margin: 0 0 1.4rem;
            white-space: pre-line;
        }
        .mt-eta {
            display: inline-flex;
            flex-direction: column;
            gap: 0.15rem;
            padding: 0.75rem 1.25rem;
            border-radius: 0.9rem;
            background: #ecfeff;
            border: 1px solid #a5f3fc;
            color: #155e75;
            font-size: 0.84rem;
            margin-bottom: 1.5rem;
        }
        .mt-eta strong {
            font-size: 0.95rem;
            color: #0e7490;
        }
        .mt-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.65rem;
            margin-bottom: 1.5rem;
        }
        .mt-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.7rem 1.35rem;
            border-radius: 9999px;
            font-size: 0.88rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.15s ease;
        }
        .mt-btn-primary {
            background: linear-gradient(135deg, #0e7490 0%, #155e75 100%);
            color: #ffffff;
            box-shadow: 0 8px 18px rgba(14, 116, 144, 0.25);
        }
        .mt-btn-primary:hover {
            filter: brightness(1.06);
        }
        .mt-footer {
            border-top: 1px solid #f1f5f9;
            padding-top: 1rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            font-size: 0.76rem;
            color: #94a3b8;
        }
        .mt-admin-link {
            color: #64748b;
            text-decoration: none;
            font-weight: 600;
        }
        .mt-admin-link:hover {
            color: #0e7490;
            text-decoration: underline;
        }
        @media (max-width: 520px) {
            .mt-card { padding: 1.65rem 1.25rem; }
            .mt-footer { justify-content: center; text-align: center; }
        }
    </style>
</head>
<body>
    <main class="mt-card">
        <div class="mt-logo-wrap">
            <img src="/assets/img/logo-xpendala.png" alt="Logo {{ $schoolName ?? 'SMP Negeri 2 Lemahabang' }}" class="mt-logo">
            <div class="mt-school">
                <div class="mt-school-name">{{ $schoolName ?? 'SMP Negeri 2 Lemahabang' }}</div>
                <div class="mt-school-sub">Portal Resmi Website &amp; Layanan Digital</div>
            </div>
        </div>

        <div>
            <span class="mt-pill">🔧 MODE PEMELIHARAAN AKTIF (503)</span>
        </div>

        <h1 class="mt-title">{{ $maintenance['title'] ?? 'Website Sedang dalam Pemeliharaan (Maintenance)' }}</h1>

        <p class="mt-msg">{{ $maintenance['message'] ?? 'Mohon maaf atas ketidaknyamanannya. Sistem sedang dalam pemeliharaan dan pembaruan berkala.' }}</p>

        @if(!empty($maintenance['estimated_end_at']))
            <div class="mt-eta">
                <span>Perkiraan Layanan Kembali Normal:</span>
                <strong>{{ $maintenance['estimated_end_at']->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y • H:i') }} WIB</strong>
            </div>
        @endif

        <div class="mt-actions">
            <button type="button" onclick="window.location.reload()" class="mt-btn mt-btn-primary">
                ↻ Muat Ulang Halaman
            </button>
        </div>

        <footer class="mt-footer">
            <span>{{ $schoolEmail ?? 'info@smpn2lemahabang.sch.id' }}</span>
            <a href="/admin/login" class="mt-admin-link">Login Khusus Administrator &rarr;</a>
        </footer>
    </main>
</body>
</html>
