<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rayon extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_rayon',
        'pembimbing_rayon',
    ];

    public function siswas(): HasMany
    {
        return $this->hasMany(Siswa::class);
    }
}
