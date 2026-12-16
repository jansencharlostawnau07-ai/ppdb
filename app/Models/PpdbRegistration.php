<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PpdbRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_pendaftaran',
        'gelombang',
        'nama_siswa',
        'nik',
        'nisn',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'kategori_pendaftar',
        'asal_sekolah',
        'alamat',
        'no_hp',
        'email',
        'nama_wali',
        'pekerjaan_wali',
        'penghasilan_wali',
        'no_hp_wali',
        'ukuran_baju',
        'ukuran_celana',
        'ukuran_sepatu',
        'foto',
        'ijazah',
        'rapor',
        'bukti_transfer',
        'status',
        'tanggal_verifikasi',
        'user_id',
        'kelas_id',
        'pembayaran_id',
        'nominal_dpp',
        'nominal_spp',
        'diskon_persen',
        'total_dibayar',
        'batas_pelunasan',
        'nomor_kwitansi',
        'tanggal_kwitansi',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_verifikasi' => 'datetime',
        'nominal_dpp' => 'decimal:2',
        'nominal_spp' => 'decimal:2',
        'diskon_persen' => 'decimal:2',
        'total_dibayar' => 'decimal:2',
        'batas_pelunasan' => 'date',
        'tanggal_kwitansi' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function pembayaran(): BelongsTo
    {
        return $this->belongsTo(Pembayaran::class);
    }

    public function scopeDiterima($query)
    {
        return $query->where('status', 'diterima');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeDiverifikasi($query)
    {
        return $query->where('status', 'diverifikasi');
    }

    public function scopeDitolak($query)
    {
        return $query->where('status', 'ditolak');
    }
}
