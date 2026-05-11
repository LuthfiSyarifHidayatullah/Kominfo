<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'slug'];

    protected static function booted(): void
    {
        static::creating(function (self $t) {
            if (empty($t->slug)) {
                $t->slug = Str::slug($t->nama);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function berita()
    {
        return $this->belongsToMany(Berita::class, 'berita_tag');
    }
}
