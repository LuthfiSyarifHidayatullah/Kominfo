<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BeritaController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Berita::query()
            ->published()
            ->with(['kategori', 'author'])
            ->search($request->string('q')->toString());

        if ($kategori = $request->string('kategori')->toString()) {
            $query->whereHas('kategori', fn ($q) => $q->where('slug', $kategori));
        }

        $sort = $request->string('sort', 'terbaru')->toString();
        match ($sort) {
            'populer' => $query->orderByDesc('dibaca'),
            'lama'    => $query->oldest('published_at'),
            default   => $query->latest('published_at'),
        };

        $berita = $query->paginate(9)->withQueryString();

        $kategoris = Kategori::withCount('berita')->orderBy('nama')->get();

        return Inertia::render('Berita/Index', [
            'berita'    => $berita,
            'kategoris' => $kategoris,
            'filters'   => [
                'q'        => $request->string('q')->toString() ?: null,
                'kategori' => $kategori ?: null,
                'sort'     => $sort,
            ],
        ]);
    }

    public function show(Berita $berita): Response
    {
        abort_unless($berita->published_at !== null && $berita->published_at->lessThanOrEqualTo(now()), 404);

        $berita->load(['kategori', 'author', 'tags']);
        $berita->increment('dibaca');

        $terkait = Berita::query()
            ->published()
            ->where('kategori_id', $berita->kategori_id)
            ->where('id', '!=', $berita->id)
            ->with('kategori')
            ->latest('published_at')
            ->take(3)
            ->get();

        $populer = Berita::query()
            ->published()
            ->where('id', '!=', $berita->id)
            ->with('kategori')
            ->orderByDesc('dibaca')
            ->take(5)
            ->get();

        return Inertia::render('Berita/Show', [
            'berita'  => $berita,
            'terkait' => $terkait,
            'populer' => $populer,
        ]);
    }
}
