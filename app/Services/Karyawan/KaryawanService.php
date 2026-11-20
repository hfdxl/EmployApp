<?php

namespace App\Services\Karyawan;

use App\Models\Karyawan\Karyawan;
use App\Services\Tools\FileUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;

final readonly class KaryawanService
{
    public function __construct(private FileUploadService $file) {}

    public function getListData(): Collection
    {
        return Karyawan::query()
            ->orderBy('nama')
            ->get()
            ->map(fn (Karyawan $k) => [
                'id' => $k->id,
                'nama' => $k->nama,
                'jk' => $k->jk === 'L' ? 'Laki-laki' : 'Perempuan',
                'tempat_lahir' => $k->tempat_lahir,
                'tanggal_lahir' => $k->tanggal_lahir?->format('d/m/Y'),
                'no_hp' => $k->no_hp,
                'email' => $k->email,
            ]);
    }

    public function getDetailData(int $id): ?array
    {
        $k = $this->findById($id);
        if (! $k) {
            return null;
        }

        return [
            'id' => $k->id,
            'nama' => $k->nama,
            'nik' => $k->nik,
            'jk' => $k->jk,
            'tempat_lahir' => $k->tempat_lahir,
            'tanggal_lahir' => $k->tanggal_lahir?->format('Y-m-d'),
            'alamat' => $k->alamat,
            'no_hp' => $k->no_hp,
            'email' => $k->email,
            'foto_url' => $this->file->url($k->foto, 'karyawan'),
        ];
    }

    public function findById(int $id): ?Karyawan
    {
        return Karyawan::find($id);
    }

    public function create(array $data, ?UploadedFile $foto = null): Karyawan
    {
        if ($foto) {
            $data['foto'] = $this->file->upload($foto, 'karyawan');
        }

        return Karyawan::create($data);
    }

    public function update(Karyawan $karyawan, array $data, ?UploadedFile $foto = null): Karyawan
    {
        if ($foto) {
            $old = $karyawan->foto;
            $data['foto'] = $this->file->upload($foto, 'karyawan');
            if ($old) {
                $this->file->delete($old, 'karyawan');
            }
        }

        $karyawan->fill($data);
        $karyawan->save();

        return $karyawan;
    }

    public function updateFoto(Karyawan $karyawan, $foto): Karyawan
    {
        return $this->update($karyawan, [], $foto);
    }

    public function delete(Karyawan $karyawan): void
    {
        $this->file->delete($karyawan->foto, 'karyawan');
        $karyawan->delete();
    }
}
