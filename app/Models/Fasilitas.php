<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    use HasFactory;

    protected $table = 'kos_facilities';

    protected $fillable = [
        'kos_id',
        'facility',
    ];

    /**
     * Relasi: satu fasilitas milik satu kos
     */
    public function kos()
    {
        return $this->belongsTo(Kos::class, 'kos_id');
    }
}
