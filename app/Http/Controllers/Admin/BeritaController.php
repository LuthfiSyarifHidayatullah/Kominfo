<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Kategori;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class BeritaController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        $query = Berita::query()
            ->with(['kategori', 'author'])
            ->latest('updated_at');

        if ($user->isEditor()) {
            $query->where('author_id', $user->id);
        }

        if ($q = $request->string('q')->toString()) {
            $query->where('judul', 'like', "%{$q}%");
        }

        if ($status = $request->string('status')->toString()) {
            if ($status === 'published') {
                $query->whereNotNull('published_at');
            } elseif ($status === 'draft') {
                $query->whereNull('published_at');
            }
        }

        if ($kategoriId = $request->integer('kategori_id')) {
            $query->where('kategori_id', $kategoriId);
        }

        if ($user->isAdmin() && $authorId = $request->integer('author_id')) {
            $query->where('author_id', $authorId);
        }

        $berita = $query->paginate(15)->withQueryString();

        return Inertia::render('Admin/Berita/Index', [
            'berita'    => $berita,
            'kategoris' => Kategori::orderBy('nama')->get(['id', 'nama']),
            'authors'   => $user->isAdmin()
                ? \App\Models\User::orderBy('name')->get(['id', 'name', 'role'])
                : null,
            'filters'   => [
                'q'            => $request->string('q')->toString() ?: null,
                'status'       => $request->string('status')->toString() ?: null,
                'kategori_id'  => $request->integer('kategori_id') ?: null,
                'author_id'    => $request->integer('author_id') ?: null,
            ],
        ]);
    }

    public function create(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Admin/Berita/Form', [
            'berita'    => null,
            'kategoris' => Kategori::orderBy('nama')->get(['id', 'nama', 'warna']),
            'tags'      => Tag::orderBy('nama')->get(['id', 'nama']),
            'authors'   => $user->isAdmin()
                ? \App\Models\User::orderBy('name')->get(['id', 'name', 'role', 'jabatan'])
                : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBerita($request);
        $data = $this->handleImage($request, $data);

        // Admin boleh set author, editor selalu dirinya sendiri
        $data['author_id'] = $request->user()->isAdmin() && $request->filled('author_id')
            ? (int) $request->input('author_id')
            : $request->user()->id;

        $data['slug'] = $this->uniqueSlug($data['judul']);

        if ($request->boolean('publish_now') && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $berita = Berita::create($data);

        if ($request->has('tag_ids')) {
            $berita->tags()->sync($request->input('tag_ids', []));
        }

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita "' . $berita->judul . '" berhasil dibuat.');
    }

    public function edit(Request $request, Berita $admin_berita): Response
    {
        $berita = $admin_berita;
        $this->authorizeEdit($request, $berita);

        $berita->load('tags');
        $user = $request->user();

        return Inertia::render('Admin/Berita/Form', [
            'berita'    => $berita,
            'kategoris' => Kategori::orderBy('nama')->get(['id', 'nama', 'warna']),
            'tags'      => Tag::orderBy('nama')->get(['id', 'nama']),
            'authors'   => $user->isAdmin()
                ? \App\Models\User::orderBy('name')->get(['id', 'name', 'role', 'jabatan'])
                : null,
        ]);
    }

    public function update(Request $request, Berita $admin_berita): RedirectResponse
    {
        $berita = $admin_berita;
        $this->authorizeEdit($request, $berita);

        $data = $this->validateBerita($request, $berita);
        $data = $this->handleImage($request, $data, $berita);

        if ($data['judul'] !== $berita->judul) {
            $data['slug'] = $this->uniqueSlug($data['judul'], $berita->id);
        }

        // Admin boleh mengubah author
        if ($request->user()->isAdmin() && $request->filled('author_id')) {
            $data['author_id'] = (int) $request->input('author_id');
        }

        if ($request->boolean('publish_now') && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $berita->update($data);

        if ($request->has('tag_ids')) {
            $berita->tags()->sync($request->input('tag_ids', []));
        }

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita "' . $berita->judul . '" berhasil diperbarui.');
    }

    public function destroy(Request $request, Berita $admin_berita): RedirectResponse
    {
        $berita = $admin_berita;
        $this->authorizeEdit($request, $berita);

        if ($berita->gambar && ! Str::startsWith($berita->gambar, ['http://', 'https://'])) {
            Storage::disk('public')->delete($berita->gambar);
        }

        $berita->delete();

        return back()->with('success', 'Berita berhasil dihapus.');
    }

    // ---------- helpers ----------

    private function authorizeEdit(Request $request, Berita $berita): void
    {
        $user = $request->user();
        if ($user->isEditor() && $berita->author_id !== $user->id) {
            abort(403, 'Anda hanya bisa mengubah berita yang Anda buat sendiri.');
        }
    }

    private function validateBerita(Request $request, ?Berita $berita = null): array
    {
        return $request->validate([
            'judul'        => ['required', 'string', 'max:255'],
            'ringkasan'    => ['required', 'string', 'max:500'],
            'konten'       => ['required', 'string'],
            'kategori_id'  => ['required', 'exists:kategoris,id'],
            'author_id'    => ['nullable', 'exists:users,id'],
            'gambar_file'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'gambar_url'   => ['nullable', 'url', 'max:500'],
            'is_headline'  => ['boolean'],
            'is_breaking'  => ['boolean'],
            'published_at' => ['nullable', 'date'],
            'tag_ids'      => ['array'],
            'tag_ids.*'    => ['integer', 'exists:tags,id'],
        ]);
    }

    private function handleImage(Request $request, array $data, ?Berita $berita = null): array
    {
        // Prioritas: upload file > URL > existing
        if ($request->hasFile('gambar_file')) {
            if ($berita && $berita->gambar && ! Str::startsWith($berita->gambar, ['http://', 'https://'])) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $path = $request->file('gambar_file')->store('berita', 'public');
            $data['gambar'] = $path;
        } elseif (! empty($data['gambar_url'])) {
            $data['gambar'] = $data['gambar_url'];
        }

        unset($data['gambar_file'], $data['gambar_url']);

        return $data;
    }

    private function uniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul);
        $slug = $base;
        $i = 1;

        while (Berita::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . (++$i);
        }

        return $slug;
    }
}
