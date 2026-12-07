<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $table = 'books';

    protected $fillable = [
        'user_id',
        'kos_id',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // Relasi ke pengguna yang booking
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke kos yang di-booking
    public function kos()
    {
        return $this->belongsTo(Kos::class, 'kos_id');
    }
}
