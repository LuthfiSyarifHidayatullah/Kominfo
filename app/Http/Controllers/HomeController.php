<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Kategori;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $baseQuery = Berita::query()->published()->with(['kategori', 'author']);

        $breaking = (clone $baseQuery)
            ->where('is_breaking', true)
            ->latest('published_at')
            ->take(5)
            ->get();

        $headlines = (clone $baseQuery)
            ->where('is_headline', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        $terbaru = (clone $baseQuery)
            ->latest('published_at')
            ->take(6)
            ->get();

        $populer = (clone $baseQuery)
            ->orderByDesc('dibaca')
            ->take(5)
            ->get();

        $kategoris = Kategori::withCount('berita')
            ->orderByDesc('berita_count')
            ->take(8)
            ->get();

        $statistik = [
            ['label' => 'Total Berita',     'value' => Berita::published()->count(),  'suffix' => '+', 'icon' => 'newspaper'],
            ['label' => 'Total Pembaca',    'value' => Berita::published()->sum('dibaca'), 'suffix' => '', 'icon' => 'users'],
            ['label' => 'Kategori Publikasi','value' => Kategori::count(),            'suffix' => '',  'icon' => 'folder'],
            ['label' => 'Layanan Aktif',    'value' => 24,                            'suffix' => '+', 'icon' => 'grid'],
        ];

        $agenda = [
            [
                'tanggal' => '18 Mei 2026',
                'judul' => 'Bimtek SPBE untuk OPD',
                'lokasi' => 'Aula Diskominfo',
                'waktu'  => '09:00 - 15:00 WIB',
                'tipe'   => 'Luring',
            ],
            [
                'tanggal' => '24 Mei 2026',
                'judul' => 'Webinar Literasi Digital #12',
                'lokasi' => 'Zoom & YouTube Live',
                'waktu'  => '19:30 - 21:00 WIB',
                'tipe'   => 'Daring',
            ],
            [
                'tanggal' => '02 Juni 2026',
                'judul' => 'Forum Satu Data Daerah',
                'lokasi' => 'Hotel Santika',
                'waktu'  => '08:30 - 16:00 WIB',
                'tipe'   => 'Hibrida',
            ],
        ];

        $layanan = [
            ['nama' => 'PPID Online',        'deskripsi' => 'Permohonan informasi publik secara daring.',           'icon' => 'document'],
            ['nama' => 'SP4N-LAPOR!',        'deskripsi' => 'Layanan aspirasi dan pengaduan masyarakat.',          'icon' => 'megaphone'],
            ['nama' => 'Domain go.id',       'deskripsi' => 'Pengajuan sub-domain resmi untuk OPD.',               'icon' => 'globe'],
            ['nama' => 'Wifi Publik',        'deskripsi' => 'Titik akses internet gratis di ruang publik.',        'icon' => 'wifi'],
            ['nama' => 'Hosting OPD',        'deskripsi' => 'Layanan hosting & server untuk aplikasi pemerintah.', 'icon' => 'server'],
            ['nama' => 'Command Center',     'deskripsi' => 'Monitoring terintegrasi kota cerdas 24 jam.',         'icon' => 'activity'],
        ];

        return Inertia::render('Home', [
            'breaking'   => $breaking,
            'headlines'  => $headlines,
            'terbaru'    => $terbaru,
            'populer'    => $populer,
            'kategoris'  => $kategoris,
            'statistik'  => $statistik,
            'agenda'     => $agenda,
            'layanan'    => $layanan,
        ]);
    }
}
