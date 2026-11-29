<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $fillable = ['kategori_id', 'nama', 'harga_per_kg'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class);
    }
}