<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategoris';

    protected $fillable = ['nama', 'slug', 'deskripsi', 'warna', 'icon'];

    protected static function booted(): void
    {
        static::creating(function (self $k) {
            if (empty($k->slug)) {
                $k->slug = Str::slug($k->nama);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function berita()
    {
        return $this->hasMany(Berita::class);
    }
}
