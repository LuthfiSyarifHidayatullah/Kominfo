<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Kategori;
use Inertia\Inertia;
use Inertia\Response;

class KategoriController extends Controller
{
    public function index(): Response
    {
        $kategoris = Kategori::withCount('berita')->orderBy('nama')->get();

        return Inertia::render('Kategori/Index', [
            'kategoris' => $kategoris,
        ]);
    }

    public function show(Kategori $kategori): Response
    {
        $berita = Berita::query()
            ->published()
            ->where('kategori_id', $kategori->id)
            ->with(['kategori', 'author'])
            ->latest('published_at')
            ->paginate(9);

        return Inertia::render('Kategori/Show', [
            'kategori' => $kategori,
            'berita'   => $berita,
        ]);
    }
}
