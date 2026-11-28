@extends('admin.layouts.index')

@section('title', 'Dashboard — EmployApp')

@section('list')
@endsection

@section('css')
<style>
    /* ── Dashboard Grid ── */
    .dash-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }

    /* ── Stat Card ── */
    .stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 20px;
        box-shadow: var(--shadow);
        display: flex;
        align-items: flex-start;
        gap: 14px;
        transition: transform .15s, box-shadow .15s;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(15, 23, 42, .1);
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        font-size: 22px;
        flex-shrink: 0;
    }
    .stat-icon.blue   { background: #dbeafe; color: #2563eb; }
    .stat-icon.green  { background: #dcfce7; color: #16a34a; }
    .stat-icon.amber  { background: #fef3c7; color: #d97706; }
    .stat-icon.red    { background: #fee2e2; color: #dc2626; }
    .stat-info { flex: 1; min-width: 0; }
    .stat-label { font-size: 12px; color: var(--muted); font-weight: 600; text-transform: uppercase; letter-spacing: .04em; }
    .stat-value { font-size: 28px; font-weight: 800; line-height: 1.2; margin-top: 2px; }
    .stat-sub  { font-size: 12px; color: var(--muted); margin-top: 4px; }

    /* ── Two Column Layout ── */
    .dash-cols {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        margin-bottom: 20px;
    }

    /* ── Chart Bar ── */
    .chart-container { margin-top: 10px; }
    .chart-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
    }
    .chart-label {
        width: 56px;
        font-size: 12px;
        color: var(--muted);
        text-align: right;
        flex-shrink: 0;
    }
    .chart-bars {
        flex: 1;
        display: flex;
        gap: 3px;
        height: 28px;
        align-items: stretch;
    }
    .chart-bar {
        border-radius: 6px;
        min-width: 2px;
        transition: width .4s ease;
    }
    .chart-bar.hadir     { background: #2563eb; }
    .chart-bar.izin-sakit { background: #f59e0b; }
    .chart-count {
        width: 40px;
        font-size: 12px;
        color: var(--muted);
        flex-shrink: 0;
    }
    .chart-legend {
        display: flex;
        gap: 16px;
        margin-top: 12px;
        font-size: 12px;
        color: var(--muted);
    }
    .chart-legend span::before {
        content: '';
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 3px;
        margin-right: 5px;
        vertical-align: middle;
    }
    .chart-legend .legend-hadir::before { background: #2563eb; }
    .chart-legend .legend-izin::before  { background: #f59e0b; }

    /* ── Summary Ring ── */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-top: 10px;
    }
    .summary-item {
        text-align: center;
        padding: 14px 8px;
        background: #f8fafc;
        border-radius: 10px;
    }
    .summary-num {
        font-size: 24px;
        font-weight: 800;
    }
    .summary-num.blue   { color: #2563eb; }
    .summary-num.green  { color: #16a34a; }
    .summary-num.amber  { color: #d97706; }
    .summary-num.red    { color: #dc2626; }
    .summary-label {
        font-size: 11px;
        color: var(--muted);
        margin-top: 4px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .03em;
    }

    /* ── Mini Table ── */
    .mini-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .mini-table th {
        text-align: left;
        padding: 10px 8px;
        color: var(--muted);
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .04em;
        border-bottom: 1px solid var(--border);
        background: #f8fafc;
    }
    .mini-table td { padding: 10px 8px; border-bottom: 1px solid #f1f5f9; }
    .mini-table tr:last-child td { border-bottom: none; }
    .mini-table tr:hover td { background: #f8fbff; }

    /* ── Welcome ── */
    .welcome-banner {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 50%, #1e40af 100%);
        border-radius: 14px;
        padding: 28px 30px;
        color: #fff;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }
    .welcome-banner h1 { margin: 0 0 6px; font-size: 24px; font-weight: 800; }
    .welcome-banner p  { margin: 0; opacity: .85; font-size: 14px; }
    .welcome-date {
        background: rgba(255,255,255,.18);
        padding: 12px 18px;
        border-radius: 10px;
        text-align: center;
        flex-shrink: 0;
    }
    .welcome-date .day { font-size: 28px; font-weight: 800; line-height: 1; }
    .welcome-date .month { font-size: 12px; opacity: .85; margin-top: 2px; }

    /* ── Responsive ── */
    @media (max-width: 1100px) {
        .dash-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 860px) {
        .dash-grid { grid-template-columns: 1fr; }
        .dash-cols { grid-template-columns: 1fr; }
        .summary-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endsection

@section('content')
{{-- ── Welcome Banner ── --}}
<div class="welcome-banner">
    <div>
        <h1>Selamat Datang di EmployApp 👋</h1>
        <p>Pantau statistik karyawan dan data absensi perusahaan Anda dalam satu halaman.</p>
    </div>
    <div class="welcome-date">
        <div class="day">{{ now()->format('d') }}</div>
        <div class="month">{{ now()->translatedFormat('F Y') }}</div>
    </div>
</div>

{{-- ── Stat Cards ── --}}
<div class="dash-grid">
    <div class="stat-card">
        <div class="stat-icon blue">👥</div>
        <div class="stat-info">
            <div class="stat-label">Total Karyawan</div>
            <div class="stat-value">{{ $stats['totalKaryawan'] }}</div>
            <div class="stat-sub">{{ $stats['karyawanLaki'] }} laki-laki · {{ $stats['karyawanPerempuan'] }} perempuan</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">✅</div>
        <div class="stat-info">
            <div class="stat-label">Hadir Hari Ini</div>
            <div class="stat-value">{{ $stats['hadirHariIni'] }}</div>
            <div class="stat-sub">dari {{ $stats['totalKaryawan'] }} karyawan</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon amber">📋</div>
        <div class="stat-info">
            <div class="stat-label">Izin / Sakit</div>
            <div class="stat-value">{{ $stats['izinHariIni'] }}</div>
            <div class="stat-sub">sedang berlangsung hari ini</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon red">⏳</div>
        <div class="stat-info">
            <div class="stat-label">Menunggu Persetujuan</div>
            <div class="stat-value">{{ $stats['totalPending'] }}</div>
            <div class="stat-sub">pengajuan pending</div>
        </div>
    </div>
</div>

{{-- ── Charts & Summary ── --}}
<div class="dash-cols">
    {{-- Bar Chart: 7 Hari Terakhir --}}
    <div class="card">
        <h2>📊 Kehadiran 7 Hari Terakhir</h2>
        <div class="chart-container">
            @php
                $maxVal = $stats['chartData']->max(fn($d) => $d['hadir'] + $d['izin_sakit']);
                if ($maxVal < 1) $maxVal = 1;
            @endphp
            @foreach ($stats['chartData'] as $day)
                <div class="chart-row">
                    <div class="chart-label">{{ $day['label'] }} <br><small>{{ $day['tanggal'] }}</small></div>
                    <div class="chart-bars">
                        <div class="chart-bar hadir" style="width: {{ ($day['hadir'] / $maxVal) * 100 }}%"></div>
                        <div class="chart-bar izin-sakit" style="width: {{ ($day['izin_sakit'] / $maxVal) * 100 }}%"></div>
                    </div>
                    <div class="chart-count">{{ $day['hadir'] + $day['izin_sakit'] }}</div>
                </div>
            @endforeach
        </div>
        <div class="chart-legend">
            <span class="legend-hadir">Hadir</span>
            <span class="legend-izin">Izin/Sakit</span>
        </div>
    </div>

    {{-- Rekap Bulan Ini --}}
    <div class="card">
        <h2>📅 Rekap Bulan {{ $stats['bulan'] }}</h2>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="summary-num blue">{{ $stats['bulanIni']['hadir'] }}</div>
                <div class="summary-label">Hadir</div>
            </div>
            <div class="summary-item">
                <div class="summary-num amber">{{ $stats['bulanIni']['izin'] }}</div>
                <div class="summary-label">Izin</div>
            </div>
            <div class="summary-item">
                <div class="summary-num red">{{ $stats['bulanIni']['sakit'] }}</div>
                <div class="summary-label">Sakit</div>
            </div>
            <div class="summary-item">
                <div class="summary-num green">{{ $stats['bulanIni']['disetujui'] }}</div>
                <div class="summary-label">Disetujui</div>
            </div>
            <div class="summary-item">
                <div class="summary-num red">{{ $stats['bulanIni']['ditolak'] }}</div>
                <div class="summary-label">Ditolak</div>
            </div>
            <div class="summary-item">
                <div class="summary-num amber">{{ $stats['totalPending'] }}</div>
                <div class="summary-label">Pending</div>
            </div>
        </div>

        {{-- Gender breakdown --}}
        <div style="margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--border);">
            <h3 style="font-size: 13px; color: var(--muted); margin-bottom: 10px;">Komposisi Karyawan</h3>
            <div style="display: flex; gap: 6px; height: 14px; border-radius: 999px; overflow: hidden;">
                @if ($stats['totalKaryawan'] > 0)
                    <div style="flex: {{ $stats['karyawanLaki'] }}; background: #2563eb; border-radius: 999px;"></div>
                    <div style="flex: {{ $stats['karyawanPerempuan'] }}; background: #f472b6; border-radius: 999px;"></div>
                @else
                    <div style="flex: 1; background: #e2e8f0; border-radius: 999px;"></div>
                @endif
            </div>
            <div style="display: flex; justify-content: space-between; margin-top: 6px; font-size: 12px; color: var(--muted);">
                <span>👨 Laki-laki: {{ $stats['karyawanLaki'] }}</span>
                <span>👩 Perempuan: {{ $stats['karyawanPerempuan'] }}</span>
            </div>
        </div>
    </div>
</div>

{{-- ── Recent Tables ── --}}
<div class="dash-cols">
    {{-- Absensi Terbaru --}}
    <div class="card">
        <div class="card-header">
            <h2>🕐 Absensi Terbaru</h2>
            <a class="btn btn-ghost" href="{{ route('absensi.index') }}">Lihat semua →</a>
        </div>
        <div class="card-body">
            <div class="table-wrap">
                <table class="mini-table">
                    <thead>
                        <tr>
                            <th>Karyawan</th>
                            <th>Jenis</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stats['absensiTerbaru'] as $absensi)
                            <tr>
                                <td><strong>{{ $absensi['nama_karyawan'] }}</strong></td>
                                <td>
                                    <span class="badge status-{{ strtolower($absensi['jenis'] === 'HADIR' ? 'hadir' : 'pending') }}">
                                        {{ $absensi['jenis'] }}
                                    </span>
                                </td>
                                <td>{{ $absensi['tanggal'] }}</td>
                                <td>
                                    <span class="badge status-{{ strtolower($absensi['status']) }}">
                                        {{ $absensi['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty">Belum ada data absensi</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Karyawan Terbaru --}}
    <div class="card">
        <div class="card-header">
            <h2>🧑‍💼 Karyawan Terbaru</h2>
            <a class="btn btn-ghost" href="{{ route('admin.karyawan.index') }}">Lihat semua →</a>
        </div>
        <div class="card-body">
            <div class="table-wrap">
                <table class="mini-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIK</th>
                            <th>JK</th>
                            <th>Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stats['karyawanTerbaru'] as $karyawan)
                            <tr>
                                <td><strong>{{ $karyawan['nama'] }}</strong></td>
                                <td>{{ $karyawan['nik'] }}</td>
                                <td>{{ $karyawan['jk'] }}</td>
                                <td>{{ $karyawan['terdaftar'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty">Belum ada data karyawan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
