<?php

use App\Models\PpdbRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KwitansiFlowTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function kwitansi_tidak_dapat_dicetak_sebelum_diterima()
    {
        $pendaftar = PpdbRegistration::create([
            'nomor_pendaftaran' => 'PPDB-'.now()->year.'-0001',
            'gelombang' => '1',
            'nama_siswa' => 'Asep',
            'nik' => '3171012304950001',
            'tempat_lahir' => 'Pontianak',
            'tanggal_lahir' => '1995-04-23',
            'jenis_kelamin' => 'L',
            'agama' => 'Islam',
            'kategori_pendaftar' => 'Umum',
            'asal_sekolah' => 'SMP N 1',
            'no_hp' => '081234567890',
            'status' => 'pending',
        ]);

        $this->get(route('ppdb.kwitansi', $pendaftar->nomor_pendaftaran))
            ->assertStatus(403);
    }

    /** @test */
    public function kwitansi_dapat_dicetak_setelah_diterima()
    {
        $pendaftar = PpdbRegistration::create([
            'nomor_pendaftaran' => 'PPDB-'.now()->year.'-0002',
            'gelombang' => '1',
            'nama_siswa' => 'Asep',
            'nik' => '3171012304950002',
            'tempat_lahir' => 'Pontianak',
            'tanggal_lahir' => '1995-04-23',
            'jenis_kelamin' => 'L',
            'agama' => 'Islam',
            'kategori_pendaftar' => 'Umum',
            'asal_sekolah' => 'SMP N 1',
            'no_hp' => '081234567890',
            'status' => 'diterima',
            'nomor_kwitansi' => 'KWT-2027-0001',
        ]);

        $this->get(route('ppdb.kwitansi', $pendaftar->nomor_pendaftaran))
            ->assertStatus(200)
            ->assertSee('Kwitansi Pembayaran');
    }
}
