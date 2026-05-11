<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Kategori;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        $beritaQuery = Berita::query();
        if ($user->isEditor()) {
            $beritaQuery->where('author_id', $user->id);
        }

        $stats = [
            [
                'label' => 'Total Berita',
                'value' => (clone $beritaQuery)->count(),
                'icon'  => 'newspaper',
                'color' => 'brand',
            ],
            [
                'label' => 'Terpublikasi',
                'value' => (clone $beritaQuery)->whereNotNull('published_at')->count(),
                'icon'  => 'check',
                'color' => 'emerald',
            ],
            [
                'label' => 'Draft',
                'value' => (clone $beritaQuery)->whereNull('published_at')->count(),
                'icon'  => 'edit',
                'color' => 'amber',
            ],
            [
                'label' => 'Total Pembaca',
                'value' => (clone $beritaQuery)->sum('dibaca'),
                'icon'  => 'eye',
                'color' => 'accent',
            ],
        ];

        $adminStats = null;
        if ($user->isAdmin()) {
            $adminStats = [
                ['label' => 'Total Kategori', 'value' => Kategori::count(), 'icon' => 'folder'],
                ['label' => 'Total Tag',      'value' => Tag::count(),      'icon' => 'tag'],
                ['label' => 'Total Pengguna', 'value' => User::count(),     'icon' => 'users'],
            ];
        }

        $terbaru = (clone $beritaQuery)
            ->with(['kategori', 'author'])
            ->latest('updated_at')
            ->take(6)
            ->get();

        $terpopuler = (clone $beritaQuery)
            ->with(['kategori'])
            ->orderByDesc('dibaca')
            ->take(5)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'stats'       => $stats,
            'admin_stats' => $adminStats,
            'terbaru'     => $terbaru,
            'terpopuler'  => $terpopuler,
        ]);
    }
}
