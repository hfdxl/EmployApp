<?php

namespace Tests\Feature;

use App\Models\Absensi\Absensi;
use App\Models\Karyawan\Karyawan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

final class EmployAppFlowTest extends TestCase
{
    use RefreshDatabase;

    private function buatKaryawan(): int
    {
        $response = $this->postJson(route('admin.karyawan.store'), [
            'nama' => 'Uji Otomatis',
            'nik' => (string) random_int(1000000000000000, 9999999999999999),
            'jk' => 'L',
        ]);

        $response->assertCreated();

        return $response->json('data.id');
    }

    public function test_beranda_kosong_dan_tidak_ada_kata_lama(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('Gilang')
            ->assertDontSee('SIMPEG')
            ->assertDontSee('Portfolio');
    }

    public function test_foto_hanya_ada_di_detail(): void
    {
        Storage::fake('public');
        $id = $this->buatKaryawan();

        $this->post(route('admin.karyawan.foto', $id), [
            'foto' => UploadedFile::fake()->image('foto.png'),
        ])->assertOk();

        $file = Karyawan::findOrFail($id)->foto;
        $this->assertNotNull($file);
        Storage::disk('public')->assertExists('karyawan/'.$file);

        $list = $this->getJson(route('admin.karyawan.list'))->json('data.0');
        $this->assertArrayNotHasKey('foto_url', $list);
        $this->assertArrayHasKey('id', $list);
        $this->assertArrayNotHasKey('nik', $list);

        $detail = $this->getJson(route('admin.karyawan.show', $id))->json('data');
        $this->assertStringContainsString('/storage/karyawan/'.$file, $detail['foto_url']);
    }

    public function test_hadir_otomatis_tanggal_dan_cuti_wajib_pdf(): void
    {
        Storage::fake('public');
        $id = $this->buatKaryawan();

        $hadir = $this->postJson(route('absensi.store'), [
            'karyawan_id' => $id,
            'jenis' => 'HADIR',
        ]);
        $hadir->assertCreated();
        $this->assertStringStartsWith(now()->toDateString(), $hadir->json('data.tanggal_mulai'));
        $this->assertStringStartsWith(now()->toDateString(), $hadir->json('data.tanggal_selesai'));

        $this->postJson(route('absensi.store'), [
            'karyawan_id' => $id,
            'jenis' => 'CUTI',
            'tanggal_mulai' => '2026-12-01',
            'tanggal_selesai' => '2026-12-02',
            'alasan' => 'Tanpa lampiran',
        ])->assertStatus(422)
            ->assertJsonFragment(['message' => 'Cuti dan izin wajib menyertakan lampiran PDF.']);

        $cuti = $this->post(route('absensi.store'), [
            'karyawan_id' => $id,
            'jenis' => 'CUTI',
            'tanggal_mulai' => '2026-12-01',
            'tanggal_selesai' => '2026-12-02',
            'alasan' => 'Dengan lampiran',
            'lampiran' => UploadedFile::fake()->create('surat.pdf', 10, 'application/pdf'),
        ]);
        $cuti->assertCreated();

        $file = Absensi::findOrFail($cuti->json('data.id'))->lampiran;
        $this->assertNotNull($file);
        Storage::disk('public')->assertExists('absensi/'.$file);

        $detail = $this->getJson(route('absensi.show', $cuti->json('data.id')))->json('data');
        $this->assertStringContainsString('/storage/absensi/'.$file, $detail['lampiran_url']);
    }

    public function test_export_excel_dan_csv(): void
    {
        $this->get(route('admin.karyawan.export'))->assertOk();
        $this->get(route('admin.karyawan.exportCsv'))->assertOk();
    }


    public function test_id_yang_tampil_di_tabel_dan_alur_persetujuan(): void
    {
        Storage::fake('public');
        $id = $this->buatKaryawan();

        $absensi = $this->post(route('absensi.store'), [
            'karyawan_id' => $id,
            'jenis' => 'CUTI',
            'tanggal_mulai' => '2026-12-01',
            'tanggal_selesai' => '2026-12-02',
            'alasan' => 'Perlu persetujuan',
            'lampiran' => UploadedFile::fake()->create('surat.pdf', 10, 'application/pdf'),
        ]);
        $absensi->assertCreated();
        $absensiId = $absensi->json('data.id');

        $listAbsensi = $this->getJson(route('absensi.list'))->json('data.0');
        $this->assertArrayHasKey('karyawan_id', $listAbsensi);
        $this->assertArrayNotHasKey('nik', $listAbsensi);

        $detail = $this->getJson(route('absensi.show', $absensiId))->json('data');
        $this->assertArrayHasKey('nik', $detail);

        $this->post(route('admin.absensi.approve', $absensiId))->assertOk();
        $this->assertSame('DISETUJUI', Absensi::findOrFail($absensiId)->status);

        $this->post(route('admin.absensi.approve', $absensiId))
            ->assertStatus(400)
            ->assertJsonFragment(['message' => 'Pengajuan ini tidak menunggu persetujuan.']);
    }

    public function test_tambah_karyawan_bisa_dengan_foto(): void
    {
        Storage::fake('public');
        $response = $this->post(route('admin.karyawan.store'), [
            'nama' => 'Dengan Foto',
            'nik' => (string) random_int(1000000000000000, 9999999999999999),
            'jk' => 'P',
            'foto' => UploadedFile::fake()->image('foto.png'),
        ]);
        $response->assertCreated();
        $file = Karyawan::findOrFail($response->json('data.id'))->foto;
        $this->assertNotNull($file);
        Storage::disk('public')->assertExists('karyawan/'.$file);
    }
}
