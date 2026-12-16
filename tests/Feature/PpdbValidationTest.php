<?php

use App\Models\Kelas;
use App\Models\PpdbRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PpdbValidationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->kelas = Kelas::create([
            'nama_kelas' => 'X IPA 1',
            'tingkat' => 'X',
            'jurusan' => 'IPA',
            'kapasitas' => 36,
        ]);
    }

    /** @test */
    public function nik_harus_16_digit()
    {
        $response = $this->post(route('ppdb.daftar.store'), array_merge($this->validData(), ['nik' => '123456789012345']));
        $response->assertSessionHasErrors('nik');
    }

    /** @test */
    public function nisn_harus_10_digit()
    {
        $response = $this->post(route('ppdb.daftar.store'), array_merge($this->validData(), ['nisn' => '123456789']));
        $response->assertSessionHasErrors('nisn');
    }

    /** @test */
    public function nik_tidak_boleh_duplikat()
    {
        PpdbRegistration::create(array_merge($this->validData(), ['nik' => '3171012304950001']));
        $response = $this->post(route('ppdb.daftar.store'), array_merge($this->validData(), ['nik' => '3171012304950001']));
        $response->assertSessionHasErrors('nik');
    }

    /** @test */
    public function pendaftaran_berhasil_dengan_data_valid()
    {
        $response = $this->post(route('ppdb.daftar.store'), $this->validData());
        $response->assertRedirect(route('ppdb.sukses'));
        $this->assertDatabaseHas('ppdb_registrations', [
            'nomor_pendaftaran' => 'PPDB-'.now()->year.'-0001',
            'status' => 'pending',
        ]);
    }

    protected function validData(): array
    {
        return [
            'nomor_pendaftaran' => 'PPDB-2026-0001',
            'gelombang' => '1',
            'nama_siswa' => 'Asep Maulana',
            'nik' => '3171012304950002',
            'nisn' => '0012345678',
            'tempat_lahir' => 'Pontianak',
            'tanggal_lahir' => '1995-04-23',
            'jenis_kelamin' => 'L',
            'agama' => 'Islam',
            'kategori_pendaftar' => 'U',
            'asal_sekolah' => 'SMP N 1 Pontianak',
            'alamat' => 'Jl. Contoh No. 1',
            'no_hp' => '081234567890',
            'email' => 'asep@example.com',
            'nama_wali' => 'Bapak Asep',
            'pekerjaan_wali' => 'PNS',
            'penghasilan_wali' => '5.000.000',
            'no_hp_wali' => '081234567891',
            'ukuran_baju' => 'M',
            'ukuran_celana' => 'M',
            'ukuran_sepatu' => '42',
            'kelas_id' => $this->kelas->id,
            'foto' => \Illuminate\Http\UploadedFile::fake()->create('foto.jpg', 100),
            'ijazah' => \Illuminate\Http\UploadedFile::fake()->create('ijazah.pdf', 100),
            'rapor' => \Illuminate\Http\UploadedFile::fake()->create('rapor.pdf', 100),
        ];
    }
}
