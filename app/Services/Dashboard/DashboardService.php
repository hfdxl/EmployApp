<?php

namespace App\Services\Dashboard;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

final readonly class DashboardService
{
    /**
     * Gather all dashboard statistics in a single call.
     *
     * @return array<string, mixed>
     */
    public function getStatistics(): array
    {
        $today = Carbon::today()->toDateString();
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

        // ── Karyawan ──
        $totalKaryawan = DB::table('karyawans')->count();
        $karyawanLaki = DB::table('karyawans')->where('jk', 'L')->count();
        $karyawanPerempuan = DB::table('karyawans')->where('jk', 'P')->count();

        // ── Absensi Hari Ini ──
        $hadirHariIni = DB::table('absensis')
            ->where('jenis', 'HADIR')
            ->where('tanggal_mulai', $today)
            ->count();

        $izinHariIni = DB::table('absensis')
            ->whereIn('jenis', ['IZIN', 'SAKIT'])
            ->where('tanggal_mulai', '<=', $today)
            ->where('tanggal_selesai', '>=', $today)
            ->count();

        $tidakHadir = $totalKaryawan - $hadirHariIni - $izinHariIni;
        if ($tidakHadir < 0) {
            $tidakHadir = 0;
        }

        // ── Pengajuan Pending ──
        $totalPending = DB::table('absensis')->where('status', 'PENDING')->count();

        // ── Statistik Bulanan ──
        $absensiBulanan = DB::table('absensis')
            ->whereBetween('tanggal_mulai', [$startOfMonth, $endOfMonth])
            ->select(
                DB::raw("SUM(CASE WHEN jenis = 'HADIR' THEN 1 ELSE 0 END) as hadir"),
                DB::raw("SUM(CASE WHEN jenis = 'IZIN' THEN 1 ELSE 0 END) as izin"),
                DB::raw("SUM(CASE WHEN jenis = 'SAKIT' THEN 1 ELSE 0 END) as sakit"),
                DB::raw("SUM(CASE WHEN status = 'DISETUJUI' THEN 1 ELSE 0 END) as disetujui"),
                DB::raw("SUM(CASE WHEN status = 'DITOLAK' THEN 1 ELSE 0 END) as ditolak"),
            )
            ->first();

        // ── Absensi Terbaru (5 terakhir) ──
        $absensiTerbaru = DB::table('absensis')
            ->join('karyawans', 'karyawans.id', '=', 'absensis.karyawan_id')
            ->select([
                'absensis.id',
                'absensis.jenis',
                'absensis.tanggal_mulai',
                'absensis.status',
                'karyawans.nama as nama_karyawan',
            ])
            ->orderByDesc('absensis.created_at')
            ->limit(5)
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'nama_karyawan' => $row->nama_karyawan,
                'jenis' => $row->jenis,
                'tanggal' => Carbon::parse($row->tanggal_mulai)->format('d/m/Y'),
                'status' => $row->status,
            ]);

        // ── Karyawan Terbaru (5 terakhir) ──
        $karyawanTerbaru = DB::table('karyawans')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get(['id', 'nama', 'nik', 'jk', 'created_at'])
            ->map(fn ($row) => [
                'id' => $row->id,
                'nama' => $row->nama,
                'nik' => $row->nik,
                'jk' => $row->jk === 'L' ? 'Laki-laki' : 'Perempuan',
                'terdaftar' => Carbon::parse($row->created_at)->format('d/m/Y'),
            ]);

        // ── Chart data: 7 hari terakhir ──
        $chartData = collect(range(6, 0))->map(function ($daysAgo) {
            $date = Carbon::today()->subDays($daysAgo);

            $hadir = DB::table('absensis')
                ->where('jenis', 'HADIR')
                ->where('tanggal_mulai', $date->toDateString())
                ->count();

            $izinSakit = DB::table('absensis')
                ->whereIn('jenis', ['IZIN', 'SAKIT'])
                ->where('tanggal_mulai', '<=', $date->toDateString())
                ->where('tanggal_selesai', '>=', $date->toDateString())
                ->count();

            return [
                'label' => $date->translatedFormat('D'),
                'tanggal' => $date->format('d/m'),
                'hadir' => $hadir,
                'izin_sakit' => $izinSakit,
            ];
        })->values();

        return [
            'totalKaryawan' => $totalKaryawan,
            'karyawanLaki' => $karyawanLaki,
            'karyawanPerempuan' => $karyawanPerempuan,
            'hadirHariIni' => $hadirHariIni,
            'izinHariIni' => $izinHariIni,
            'tidakHadir' => $tidakHadir,
            'totalPending' => $totalPending,
            'bulanIni' => [
                'hadir' => (int) ($absensiBulanan->hadir ?? 0),
                'izin' => (int) ($absensiBulanan->izin ?? 0),
                'sakit' => (int) ($absensiBulanan->sakit ?? 0),
                'disetujui' => (int) ($absensiBulanan->disetujui ?? 0),
                'ditolak' => (int) ($absensiBulanan->ditolak ?? 0),
            ],
            'absensiTerbaru' => $absensiTerbaru,
            'karyawanTerbaru' => $karyawanTerbaru,
            'chartData' => $chartData,
            'bulan' => Carbon::now()->translatedFormat('F Y'),
        ];
    }
}
