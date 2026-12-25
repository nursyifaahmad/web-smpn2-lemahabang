<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Nilai Ujian CBT - {{ $dataset['filters']['exam_label'] }}</title>
    <style>
        @page {
            margin: 13mm 14mm 14mm 14mm;
        }
        body {
            font-family: "DejaVu Sans", Arial, Helvetica, sans-serif;
            font-size: 8.8pt;
            color: #111827;
            line-height: 1.35;
            margin: 0;
            padding: 0;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }

        /* Kop Surat Resmi */
        .kop-table {
            width: 100%;
            border-bottom: 3px double #111827;
            margin-bottom: 10px;
            padding-bottom: 8px;
        }
        .kop-table td {
            vertical-align: middle;
            border: none;
            padding: 0;
        }
        .kop-logo-cell {
            width: 68px;
            text-align: center;
        }
        .kop-logo {
            width: 56px;
            height: 56px;
        }
        .kop-center {
            text-align: center;
            padding: 0 6px;
        }
        .kop-gov {
            font-size: 10.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            line-height: 1.15;
        }
        .kop-dept {
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.15;
        }
        .kop-school {
            font-size: 14.5pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.12;
            margin: 1px 0 2px 0;
        }
        .kop-address {
            font-size: 8pt;
            color: #374151;
            line-height: 1.25;
        }

        /* Judul & Metadata */
        .doc-title {
            text-align: center;
            font-size: 11.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 8px 0 2px 0;
            color: #0f172a;
        }
        .doc-subtitle {
            text-align: center;
            font-size: 8.5pt;
            color: #475569;
            margin-bottom: 9px;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 9px;
            font-size: 8.4pt;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
        }
        .meta-table td {
            padding: 3.5px 6px;
            border: none;
            vertical-align: top;
        }
        .meta-label {
            font-weight: bold;
            color: #1e293b;
            white-space: nowrap;
        }

        /* Tabel Daftar Nilai */
        .data-table {
            width: 100%;
            font-size: 8pt;
        }
        .data-table thead {
            display: table-header-group;
        }
        .data-table tr {
            page-break-inside: avoid;
        }
        .data-table th {
            background-color: #0f766e;
            color: #ffffff;
            border: 1px solid #0f766e;
            padding: 5px 4px;
            text-align: center;
            font-weight: bold;
        }
        .data-table td {
            border: 1px solid #cbd5e1;
            padding: 4px 5px;
            vertical-align: middle;
        }
        .row-alt {
            background-color: #f8fafc;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .badge {
            display: inline-block;
            padding: 1.5px 6px;
            border-radius: 3px;
            font-size: 7.4pt;
            font-weight: bold;
        }
        .badge-submitted { background-color: #dcfce7; color: #065f46; }
        .badge-in_progress { background-color: #e0f2fe; color: #075985; }
        .badge-locked { background-color: #fee2e2; color: #991b1b; }
        .badge-not_started { background-color: #f1f5f9; color: #475569; }
        .score-cell {
            font-weight: bold;
            color: #0f766e;
            font-size: 8.6pt;
        }
        .muted {
            color: #64748b;
        }

        /* Ringkasan Statistik */
        .stats-table {
            margin-top: 10px;
            width: 100%;
            border: 1px solid #cbd5e1;
            page-break-inside: avoid;
        }
        .stats-table td {
            border: 1px solid #cbd5e1;
            padding: 5px 6px;
            text-align: center;
            background-color: #f8fafc;
        }
        .stat-label {
            font-size: 7.3pt;
            color: #475569;
            text-transform: uppercase;
            display: block;
            margin-bottom: 2px;
        }
        .stat-value {
            font-size: 10pt;
            font-weight: bold;
            color: #0f172a;
        }
        .stat-accent {
            color: #0f766e;
        }

        /* Tanda Tangan */
        .signature-wrapper {
            margin-top: 18px;
            page-break-inside: avoid;
            width: 100%;
        }
        .signature-table {
            width: 100%;
            font-size: 8.5pt;
        }
        .signature-table td {
            border: none;
            vertical-align: top;
            padding: 2px 6px;
        }
        .sig-space {
            height: 46px;
        }
        .sig-name {
            font-weight: bold;
            text-decoration: underline;
        }
        .doc-footnote {
            font-size: 7.3pt;
            color: #64748b;
            line-height: 1.4;
        }
    </style>
</head>
<body>
    @php
        $schoolName = strtoupper(trim((string) ($school?->school_name ?: 'SMP NEGERI 2 LEMAHABANG')));
        $schoolAddress = trim((string) ($school?->address ?: 'Jl. Raya Cipeujeuh Kulon, Kec. Lemahabang, Kab. Cirebon, Jawa Barat'));
        $contactParts = array_filter([
            $school?->npsn ? 'NPSN: ' . trim($school->npsn) : null,
            $school?->phone ? 'Telp: ' . trim($school->phone) : null,
            $school?->email ? 'Email: ' . trim($school->email) : null,
        ]);
        $contactLine = implode('  |  ', $contactParts);
        $showExamCol = (bool) $dataset['show_exam_column'];
        $stats = $dataset['stats'];
        $tz = config('app.timezone') ?: 'Asia/Jakarta';
    @endphp

    {{-- KOP SURAT RESMI --}}
    <table class="kop-table">
        <tr>
            <td class="kop-logo-cell">
                @if(!empty($leftLogoUri))
                    <img src="{{ $leftLogoUri }}" class="kop-logo" alt="Logo Pemda">
                @endif
            </td>
            <td class="kop-center">
                <div class="kop-gov">PEMERINTAH KABUPATEN CIREBON</div>
                <div class="kop-dept">DINAS PENDIDIKAN</div>
                <div class="kop-school">{{ $schoolName }}</div>
                <div class="kop-address">
                    <div>{{ $schoolAddress }}</div>
                    @if($contactLine !== '')
                        <div>{{ $contactLine }}</div>
                    @endif
                </div>
            </td>
            <td class="kop-logo-cell">
                @if(!empty($rightLogoUri))
                    <img src="{{ $rightLogoUri }}" class="kop-logo" alt="Logo Sekolah">
                @endif
            </td>
        </tr>
    </table>

    {{-- JUDUL DOKUMEN --}}
    <div class="doc-title">REKAPITULASI NILAI UJIAN CBT</div>
    <div class="doc-subtitle">
        {{ $dataset['filters']['exam_label'] }} &bull; Filter Status: {{ $dataset['filters']['status_label'] }}
    </div>

    {{-- METADATA --}}
    <table class="meta-table">
        <tr>
            <td class="meta-label" style="width: 17%;">Paket Ujian</td>
            <td style="width: 35%;">: {{ $dataset['filters']['exam_label'] }}</td>
            <td class="meta-label" style="width: 17%;">Kelas / Rombel</td>
            <td style="width: 31%;">: {{ $dataset['filters']['classroom_label'] }}</td>
        </tr>
        <tr>
            <td class="meta-label">Mata Pelajaran</td>
            <td>: {{ $dataset['filters']['subject_label'] }}</td>
            <td class="meta-label">Tanggal Cetak</td>
            <td>: {{ $dataset['exported_at_label'] }}</td>
        </tr>
        <tr>
            <td class="meta-label">Guru Pengampu</td>
            <td>: {{ $dataset['teacher']->name }}</td>
            <td class="meta-label">Urutan Data</td>
            <td>: {{ $dataset['filters']['sort_label'] }}</td>
        </tr>
    </table>

    {{-- TABEL NILAI PESERTA --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 24px;">No</th>
                <th style="width: 72px;">NIS / NISN</th>
                <th>Nama Peserta Didik</th>
                <th style="width: 46px;">Kelas</th>
                @if($showExamCol)
                    <th style="width: 96px;">Paket Ujian</th>
                @endif
                <th style="width: 62px;">Status</th>
                <th style="width: 38px;">Plg.</th>
                <th style="width: 66px;">Mulai</th>
                <th style="width: 66px;">Selesai</th>
                <th style="width: 46px;">Nilai</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataset['rows'] as $idx => $row)
                <tr class="{{ $idx % 2 === 1 ? 'row-alt' : '' }}">
                    <td class="text-center">{{ $row['no'] }}</td>
                    <td class="text-center">{{ $row['nisn'] }}</td>
                    <td class="font-bold">{{ $row['student_name'] }}</td>
                    <td class="text-center">{{ $row['classroom'] }}</td>
                    @if($showExamCol)
                        <td>{{ $row['exam_title'] }}</td>
                    @endif
                    <td class="text-center">
                        <span class="badge badge-{{ $row['status_code'] }}">{{ $row['status_label'] }}</span>
                    </td>
                    <td class="text-center">{{ $row['violation_count'] }}x</td>
                    <td class="text-center">
                        {{ $row['started_at'] ? $row['started_at']->timezone($tz)->format('d/m H:i') : '-' }}
                    </td>
                    <td class="text-center">
                        {{ $row['submitted_at'] ? $row['submitted_at']->timezone($tz)->format('d/m H:i') : '-' }}
                    </td>
                    <td class="text-center {{ $row['score'] !== null ? 'score-cell' : 'muted' }}">
                        {{ $row['score'] !== null ? number_format((float) $row['score'], 1) : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $showExamCol ? 10 : 9 }}" class="text-center muted" style="padding: 16px;">
                        Belum ada data pengerjaan siswa sesuai filter yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- RINGKASAN STATISTIK --}}
    <table class="stats-table">
        <tr>
            <td>
                <span class="stat-label">Total Peserta</span>
                <span class="stat-value">{{ $stats['total_rows'] }}</span>
            </td>
            <td>
                <span class="stat-label">Selesai</span>
                <span class="stat-value stat-accent">{{ $stats['submitted_count'] }}</span>
            </td>
            <td>
                <span class="stat-label">Belum Selesai / Mulai</span>
                <span class="stat-value">{{ $stats['unfinished_count'] }}</span>
            </td>
            <td>
                <span class="stat-label">Rata-Rata Nilai</span>
                <span class="stat-value stat-accent">{{ $stats['average_score'] !== null ? number_format($stats['average_score'], 1) : '-' }}</span>
            </td>
            <td>
                <span class="stat-label">Nilai Tertinggi</span>
                <span class="stat-value">{{ $stats['highest_score'] !== null ? number_format($stats['highest_score'], 1) : '-' }}</span>
            </td>
            <td>
                <span class="stat-label">Nilai Terendah</span>
                <span class="stat-value">{{ $stats['lowest_score'] !== null ? number_format($stats['lowest_score'], 1) : '-' }}</span>
            </td>
        </tr>
    </table>

    {{-- BLOK TANDA TANGAN --}}
    <div class="signature-wrapper">
        <table class="signature-table">
            <tr>
                <td style="width: 55%; vertical-align: bottom;">
                    <div class="doc-footnote">
                        <strong>Keterangan:</strong><br>
                        &bull; Kolom <em>Plg.</em> menunjukkan jumlah pelanggaran perpindahan layar/tab selama ujian.<br>
                        &bull; Rata-rata, nilai tertinggi, dan nilai terendah dihitung dari peserta berstatus <em>Selesai</em>.<br>
                        &bull; Dicetak otomatis dari Portal Guru Website Resmi {{ $school?->school_name ?: 'SMP Negeri 2 Lemahabang' }}.
                    </div>
                </td>
                <td style="width: 45%; text-align: center;">
                    <div>{{ $dataset['titimangsa'] }}</div>
                    <div>Guru Mata Pelajaran,</div>
                    <div class="sig-space"></div>
                    <div class="sig-name">{{ $dataset['teacher']->name }}</div>
                    <div>NIP. {{ $dataset['teacher']->nip ?: '-' }}</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
