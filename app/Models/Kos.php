<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kos extends Model
{
    use HasFactory;

    protected $table = 'kos'; // pastikan ini sesuai dengan nama tabel di database kamu

    protected $fillable = [
        'user_id',
        'name',
        'address',
        'price_per_month',
        'gender',
    ];

    // 🔹 Relasi ke User (owner)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // 🔹 Relasi ke Image
    public function images()
    {
        return $this->hasMany(Image::class, 'kos_id');
    }

    // 🔹 Relasi ke Facility (jika tabelnya ada)
    public function facilities()
    {
        return $this->hasMany(fasilitas::class, 'kos_id');
    }

      /**
     * 🔹 Relasi ke Book (daftar booking pada kos ini)
     */
    public function bookings()
    {
        return $this->hasMany(Book::class, 'kos_id');
    }

    // 🔹 Relasi ke Review
    public function reviews()
{
    return $this->hasMany(Review::class, 'kos_id');
}

}
