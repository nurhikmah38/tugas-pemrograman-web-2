<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subcategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'nama_subkategori',
        'kode_subkategori',
        'deskripsi',
        'status',
        'urutan',
        'keterangan',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
