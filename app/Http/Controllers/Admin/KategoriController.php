<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class KategoriController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Kategori/Index', [
            'kategoris' => Kategori::withCount('berita')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateKategori($request);
        $data['slug'] = Str::slug($data['nama']);

        Kategori::create($data);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $data = $this->validateKategori($request, $kategori);

        if ($data['nama'] !== $kategori->nama) {
            $data['slug'] = Str::slug($data['nama']);
        }

        $kategori->update($data);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        if ($kategori->berita()->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki berita.');
        }

        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    private function validateKategori(Request $request, ?Kategori $kategori = null): array
    {
        return $request->validate([
            'nama'      => ['required', 'string', 'max:100', Rule::unique('kategoris', 'nama')->ignore($kategori?->id)],
            'deskripsi' => ['nullable', 'string', 'max:255'],
            'warna'     => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'icon'      => ['nullable', 'string', 'max:50'],
        ]);
    }
}
