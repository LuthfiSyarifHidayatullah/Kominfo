<?php

namespace App\Http\Middleware;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            'app' => [
                'name' => config('app.name'),
                'tagline' => 'Portal Resmi Dinas Komunikasi dan Informatika',
            ],
            'navigation' => [
                ['label' => 'Beranda',   'route' => 'home',            'href' => route('home')],
                ['label' => 'Berita',    'route' => 'berita.index',    'href' => route('berita.index')],
                ['label' => 'Kategori',  'route' => 'kategori.index',  'href' => route('kategori.index')],
                ['label' => 'Layanan',   'route' => 'layanan',         'href' => route('layanan')],
                ['label' => 'Tentang',   'route' => 'tentang',         'href' => route('tentang')],
                ['label' => 'Kontak',    'route' => 'kontak',          'href' => route('kontak')],
            ],
            'routes' => [
                'home'           => route('home'),
                'berita.index'   => route('berita.index'),
                'kategori.index' => route('kategori.index'),
                'layanan'        => route('layanan'),
                'tentang'        => route('tentang'),
                'kontak'         => route('kontak'),
                'kontak.submit'  => route('kontak.submit'),
                'admin.login'    => route('admin.login'),
                'admin.dashboard'=> route('admin.dashboard'),
            ],
            'global_kategoris' => fn () => Kategori::query()
                ->withCount('berita')
                ->orderBy('nama')
                ->get(['id', 'nama', 'slug', 'warna', 'icon']),
            'auth' => [
                'user' => fn () => $request->user() ? [
                    'id'      => $request->user()->id,
                    'name'    => $request->user()->name,
                    'email'   => $request->user()->email,
                    'jabatan' => $request->user()->jabatan,
                    'avatar'  => $request->user()->avatar,
                    'role'    => $request->user()->role,
                    'is_admin'  => $request->user()->isAdmin(),
                    'is_editor' => $request->user()->isEditor(),
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error'   => fn () => $request->session()->get('error'),
            ],
        ]);
    }
}
