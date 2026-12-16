<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'ppdb_registration_id',
        'jenis_pembayaran',
        'nominal',
        'diskon_persen',
        'nominal_dibayar',
        'status',
        'bukti_transfer',
        'nomor_kwitansi',
        'tanggal_kwitansi',
        'batas_pelunasan',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'diskon_persen' => 'decimal:2',
        'nominal_dibayar' => 'decimal:2',
        'tanggal_kwitansi' => 'date',
        'batas_pelunasan' => 'date',
    ];

    public function pendaftar(): BelongsTo
    {
        return $this->belongsTo(PpdbRegistration::class);
    }
}
