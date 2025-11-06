<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventories'; // nama tabel

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'category_id',
        'deskripsi',
        'status',
        'lokasi_barang',
        'is_active',
    ];

    // Relasi ke kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
