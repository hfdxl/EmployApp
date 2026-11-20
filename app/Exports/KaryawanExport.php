<?php

namespace App\Exports;

use App\Models\Karyawan\Karyawan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

final class KaryawanExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection(): Collection
    {
        return Karyawan::query()
            ->orderBy('nama')
            ->get()
            ->map(fn (Karyawan $k) => [
                'nama' => $k->nama,
                'nik' => $k->nik,
                'jenis_kelamin' => $k->jk === 'L' ? 'Laki-laki' : 'Perempuan',
                'tempat_lahir' => $k->tempat_lahir,
                'tanggal_lahir' => $k->tanggal_lahir?->format('d/m/Y'),
                'no_hp' => $k->no_hp,
                'email' => $k->email,
            ]);
    }

    public function headings(): array
    {
        return ['Nama', 'NIK', 'Jenis Kelamin', 'Tempat Lahir', 'Tanggal Lahir', 'No. HP', 'Email'];
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
