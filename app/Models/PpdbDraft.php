<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpdbDraft extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_key',
        'nomor_pendaftaran',
        'data',
        'step',
    ];

    protected $casts = [
        'data' => 'array',
        'step' => 'integer',
    ];
}
