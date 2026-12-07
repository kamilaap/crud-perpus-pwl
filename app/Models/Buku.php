<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    public $table = "buku";
    protected $primaryKey = 'kd_buku';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['kd_buku', 'judul_buku', 'tahun_terbit', 'kd_kategori', 'foto'];
    protected $appends = ['foto_url'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kd_kategori', 'kd_kategori');
    }

    public function getFotoUrlAttribute()
    {
        return $this->foto ? asset('foto_buku/' . $this->foto) : null;
    }
}