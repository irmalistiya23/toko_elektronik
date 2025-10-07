<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'kategori_barang';
    protected $fillable = ['nama_kategori', 'deskripsi'];

    public function barangs()
    {
        return $this->belongsTo(Barang::class, 'barang_id'); 
    }
}