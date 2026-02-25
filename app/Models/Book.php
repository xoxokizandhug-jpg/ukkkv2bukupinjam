<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'kode_buku',
        'judul',
        'pengarang',
        'penerbit',
        'tahun_terbit',
        'isbn',
        'deskripsi',
        'stok',
        'kategori',
        'lokasi_rak',
        'status',
        'cover_image'
    ];

    protected $casts = [
        'tahun_terbit' => 'integer',
        'stok' => 'integer'
    ];

    protected $dates = [
        'deleted_at'
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function isAvailable()
    {
        return $this->status === 'tersedia' && $this->stok > 0;
    }

    public function getCoverImageUrlAttribute()
    {
        if ($this->cover_image) {
            return asset('storage/covers/' . $this->cover_image);
        }
        
        // Default cover image based on category
        $defaultCovers = [
            'fiksi' => 'default-fiction.jpg',
            'nonfiksi' => 'default-non-fiction.jpg',
            'pelajaran' => 'default-education.jpg',
            'referensi' => 'default-reference.jpg',
            'lainnya' => 'default-general.jpg'
        ];
        
        $category = strtolower($this->kategori ?? 'lainnya');
        $defaultImage = $defaultCovers[$category] ?? 'default-general.jpg';
        
        return asset('assets/img/book-covers/' . $defaultImage);
    }
}
