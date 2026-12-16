<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kelas',
        'tingkat',
        'jurusan',
        'kapasitas',
    ];

    public function pendaftar(): HasMany
    {
        return $this->hasMany(PpdbRegistration::class);
    }
}
