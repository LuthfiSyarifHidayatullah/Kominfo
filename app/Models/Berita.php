<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Berita extends Model
{
    use HasFactory;

    protected $table = 'beritas';

    protected $fillable = [
        'judul',
        'slug',
        'ringkasan',
        'konten',
        'gambar',
        'kategori_id',
        'author_id',
        'dibaca',
        'is_headline',
        'is_breaking',
        'published_at',
    ];

    protected $casts = [
        'is_headline' => 'boolean',
        'is_breaking' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected $appends = ['reading_time', 'gambar_url'];

    protected static function booted(): void
    {
        static::creating(function (self $b) {
            if (empty($b->slug)) {
                $b->slug = Str::slug($b->judul).'-'.Str::lower(Str::random(5));
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'berita_tag');
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeSearch(Builder $q, ?string $term): Builder
    {
        if (! $term) {
            return $q;
        }

        return $q->where(function (Builder $w) use ($term) {
            $w->where('judul', 'like', "%{$term}%")
              ->orWhere('ringkasan', 'like', "%{$term}%")
              ->orWhere('konten', 'like', "%{$term}%");
        });
    }

    public function getReadingTimeAttribute(): int
    {
        $words = str_word_count(strip_tags($this->konten ?? ''));
        return max(1, (int) ceil($words / 200));
    }

    /**
     * Full URL of the cover image. Handles both external URL (http/https)
     * and uploaded file in storage/app/public.
     */
    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        if (\Illuminate\Support\Str::startsWith($this->gambar, ['http://', 'https://'])) {
            return $this->gambar;
        }

        return asset('storage/' . ltrim($this->gambar, '/'));
    }
}
