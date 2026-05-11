<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class TagController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Tag/Index', [
            'tags' => Tag::withCount('berita')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:60', Rule::unique('tags', 'nama')],
        ]);
        $data['slug'] = Str::slug($data['nama']);

        Tag::create($data);

        return back()->with('success', 'Tag berhasil ditambahkan.');
    }

    public function update(Request $request, Tag $tag): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:60', Rule::unique('tags', 'nama')->ignore($tag->id)],
        ]);

        if ($data['nama'] !== $tag->nama) {
            $data['slug'] = Str::slug($data['nama']);
        }

        $tag->update($data);

        return back()->with('success', 'Tag berhasil diperbarui.');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $tag->berita()->detach();
        $tag->delete();

        return back()->with('success', 'Tag berhasil dihapus.');
    }
}
