<?php

namespace App\Http\Requests\Absensi;

use Illuminate\Foundation\Http\FormRequest;

final class AbsensiUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $wajibDokumen = in_array($this->input('jenis'), ['CUTI', 'IZIN'], true);
        $hadir = $this->input('jenis') === 'HADIR';

        return [
            'karyawan_id' => ['required', 'exists:karyawans,id'],
            'jenis' => ['required', 'in:HADIR,CUTI,IZIN'],
            'tanggal_mulai' => [$hadir ? 'nullable' : 'required', 'date'],
            'tanggal_selesai' => [$hadir ? 'nullable' : 'required', 'date', 'after_or_equal:tanggal_mulai'],
            'alasan' => [$wajibDokumen ? 'required' : 'nullable', 'string'],
            'lampiran' => [$wajibDokumen ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'alasan.required' => 'Cuti dan izin wajib mencantumkan alasan.',
            'lampiran.required' => 'Cuti dan izin wajib menyertakan lampiran PDF.',
            'lampiran.mimes' => 'Lampiran harus berformat PDF.',
            'lampiran.max' => 'Ukuran lampiran maksimal 5 MB.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ];
    }
}
