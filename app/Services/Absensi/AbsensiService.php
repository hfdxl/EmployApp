<?php

namespace App\Services\Absensi;

use App\Models\Absensi\Absensi;
use App\Services\Tools\FileUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final readonly class AbsensiService
{
    public function __construct(private FileUploadService $file) {}

    public function getListData(): Collection
    {
        return DB::table('absensis')
            ->join('karyawans', 'karyawans.id', '=', 'absensis.karyawan_id')
            ->select([
                'absensis.id',
                'absensis.jenis',
                'absensis.tanggal_mulai',
                'absensis.tanggal_selesai',
                'absensis.alasan',
                'absensis.status',
                'absensis.lampiran',
                'karyawans.nama as nama_karyawan',
                'karyawans.id as karyawan_id',
            ])
            ->orderByDesc('absensis.created_at')
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'nama_karyawan' => $row->nama_karyawan,
                'karyawan_id' => $row->karyawan_id,
                'jenis' => $row->jenis,
                'tanggal_mulai' => date('d/m/Y', strtotime($row->tanggal_mulai)),
                'tanggal_selesai' => date('d/m/Y', strtotime($row->tanggal_selesai)),
                'alasan' => $row->alasan,
                'status' => $row->status,
                'lampiran_url' => $this->file->url($row->lampiran, 'absensi'),
            ]);
    }

    public function getDetailData(int $id): ?array
    {
        $a = $this->findById($id);
        if (! $a) {
            return null;
        }

        return [
            'id' => $a->id,
            'karyawan_id' => $a->karyawan_id,
            'nama_karyawan' => $a->karyawan->nama,
            'nik' => $a->karyawan->nik,
            'jenis' => $a->jenis,
            'tanggal_mulai' => $a->tanggal_mulai->format('Y-m-d'),
            'tanggal_selesai' => $a->tanggal_selesai->format('Y-m-d'),
            'alasan' => $a->alasan,
            'status' => $a->status,
            'lampiran_url' => $this->file->url($a->lampiran, 'absensi'),
        ];
    }

    public function findById(int $id): ?Absensi
    {
        return Absensi::find($id);
    }

    public function create(array $data, ?UploadedFile $lampiran = null): Absensi
    {
        if ($data['jenis'] === 'HADIR') {
            $data['status'] = 'HADIR';
            $data['tanggal_mulai'] = now()->toDateString();
            $data['tanggal_selesai'] = now()->toDateString();
        } else {
            $data['status'] = 'PENDING';
        }
        if ($lampiran) {
            $data['lampiran'] = $this->file->upload($lampiran, 'absensi', ['pdf']);
        }

        return Absensi::create($data);
    }

    public function update(Absensi $absensi, array $data, ?UploadedFile $lampiran = null): Absensi
    {
        if ($data['jenis'] === 'HADIR') {
            $data['status'] = 'HADIR';
            $data['tanggal_mulai'] = now()->toDateString();
            $data['tanggal_selesai'] = now()->toDateString();
        } else {
            $data['status'] = $absensi->status;
        }
        if ($lampiran) {
            $old = $absensi->lampiran;
            $data['lampiran'] = $this->file->upload($lampiran, 'absensi', ['pdf']);
            if ($old) {
                $this->file->delete($old, 'absensi');
            }
        }

        $absensi->fill($data);
        $absensi->save();

        return $absensi;
    }

    public function approve(Absensi $absensi): Absensi
    {
        $absensi->update(['status' => 'DISETUJUI']);

        return $absensi;
    }

    public function reject(Absensi $absensi): Absensi
    {
        $absensi->update(['status' => 'DITOLAK']);

        return $absensi;
    }

    public function delete(Absensi $absensi): void
    {
        $this->file->delete($absensi->lampiran, 'absensi');
        $absensi->delete();
    }
}
