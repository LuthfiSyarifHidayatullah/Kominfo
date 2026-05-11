<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function tentang(): Response
    {
        return Inertia::render('Tentang', [
            'visi' => 'Terwujudnya masyarakat informatif melalui penyelenggaraan komunikasi, informatika, statistik, dan persandian yang berkualitas.',
            'misi' => [
                'Meningkatkan kualitas pengelolaan dan penyebarluasan informasi publik.',
                'Mewujudkan tata kelola pemerintahan berbasis elektronik (SPBE) yang terintegrasi.',
                'Mengembangkan infrastruktur TIK dan jaringan komunikasi yang handal.',
                'Meningkatkan literasi digital dan kapasitas sumber daya manusia.',
                'Menyelenggarakan statistik sektoral dan persandian yang aman.',
            ],
            'nilai' => [
                ['judul' => 'Integritas',     'deskripsi' => 'Jujur, transparan, dan bertanggung jawab.'],
                ['judul' => 'Profesional',    'deskripsi' => 'Kompeten, disiplin, dan berorientasi mutu.'],
                ['judul' => 'Kolaboratif',    'deskripsi' => 'Bersinergi lintas sektor demi hasil terbaik.'],
                ['judul' => 'Inovatif',       'deskripsi' => 'Senantiasa memperbarui pendekatan dan teknologi.'],
            ],
            'struktur' => [
                ['nama' => 'Dr. Ir. Ahmad Rizal, M.T.', 'jabatan' => 'Kepala Dinas'],
                ['nama' => 'Ir. Maya Putri, M.Kom.',    'jabatan' => 'Sekretaris'],
                ['nama' => 'Hendri Wijaya, S.Kom., M.M.', 'jabatan' => 'Kabid Informasi & Komunikasi Publik'],
                ['nama' => 'Ratna Kusuma, S.T., M.T.',  'jabatan' => 'Kabid Infrastruktur & Teknologi Informasi'],
                ['nama' => 'Dian Prasetyo, S.Si., M.Stat.', 'jabatan' => 'Kabid Statistik & Persandian'],
            ],
        ]);
    }

    public function layanan(): Response
    {
        return Inertia::render('Layanan', [
            'layanan' => [
                ['nama' => 'PPID Utama',               'kategori' => 'Informasi Publik', 'deskripsi' => 'Permohonan & pelayanan informasi publik sesuai UU KIP.',         'icon' => 'document',   'warna' => '#1d4ed8'],
                ['nama' => 'SP4N-LAPOR!',              'kategori' => 'Pengaduan',        'deskripsi' => 'Kanal aspirasi dan pengaduan masyarakat terintegrasi nasional.', 'icon' => 'megaphone',  'warna' => '#f97316'],
                ['nama' => 'Pendaftaran Domain go.id', 'kategori' => 'Digital',          'deskripsi' => 'Pengajuan sub-domain resmi pemerintah daerah.',                 'icon' => 'globe',      'warna' => '#0ea5e9'],
                ['nama' => 'Wifi Publik Gratis',       'kategori' => 'Infrastruktur',    'deskripsi' => '350+ titik akses internet gratis di ruang publik.',             'icon' => 'wifi',       'warna' => '#16a34a'],
                ['nama' => 'Hosting & Server OPD',     'kategori' => 'Infrastruktur',    'deskripsi' => 'Penyediaan hosting, VPS, dan colocation untuk aplikasi OPD.',    'icon' => 'server',     'warna' => '#6366f1'],
                ['nama' => 'CSIRT Daerah',             'kategori' => 'Keamanan',         'deskripsi' => 'Tim tanggap insiden siber untuk pemerintah daerah.',            'icon' => 'shield',     'warna' => '#dc2626'],
                ['nama' => 'Command Center',           'kategori' => 'Smart City',       'deskripsi' => 'Pusat kendali kota cerdas 24/7 untuk monitoring terintegrasi.',  'icon' => 'activity',   'warna' => '#0d9488'],
                ['nama' => 'Open Data Portal',         'kategori' => 'Data',             'deskripsi' => 'Publikasi dataset terbuka untuk riset dan inovasi.',            'icon' => 'database',   'warna' => '#7c3aed'],
                ['nama' => 'Statistik Sektoral',       'kategori' => 'Data',             'deskripsi' => 'Pengumpulan dan diseminasi statistik sektoral daerah.',          'icon' => 'chart',      'warna' => '#0284c7'],
                ['nama' => 'Literasi Digital',         'kategori' => 'Edukasi',          'deskripsi' => 'Program kecakapan digital untuk masyarakat umum.',               'icon' => 'academic',   'warna' => '#be185d'],
                ['nama' => 'Bimtek ASN Digital',       'kategori' => 'Edukasi',          'deskripsi' => 'Pelatihan teknologi untuk aparatur sipil negara.',               'icon' => 'user-group', 'warna' => '#9333ea'],
                ['nama' => 'Pers & Publikasi',         'kategori' => 'Media',            'deskripsi' => 'Layanan peliputan, siaran pers, dan kemitraan media.',           'icon' => 'camera',     'warna' => '#ea580c'],
            ],
        ]);
    }

    public function kontak(): Response
    {
        return Inertia::render('Kontak', [
            'kantor' => [
                'alamat'  => 'Jl. Diponegoro No. 22, Kota Digital 40123',
                'telepon' => '(021) 1234-5678',
                'fax'     => '(021) 1234-5679',
                'email'   => 'humas@diskominfo.go.id',
                'jam'     => 'Senin - Jumat, 08:00 - 16:00 WIB',
            ],
            'sosmed' => [
                ['nama' => 'Instagram', 'handle' => '@diskominfo.id',   'url' => 'https://instagram.com'],
                ['nama' => 'Twitter/X', 'handle' => '@diskominfo_id',   'url' => 'https://twitter.com'],
                ['nama' => 'Facebook',  'handle' => 'Diskominfo Resmi', 'url' => 'https://facebook.com'],
                ['nama' => 'YouTube',   'handle' => 'Diskominfo TV',    'url' => 'https://youtube.com'],
            ],
        ]);
    }

    public function submitKontak(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:120',
            'email'  => 'required|email|max:160',
            'subjek' => 'required|string|max:160',
            'pesan'  => 'required|string|max:2000',
        ]);

        // Di produksi: simpan ke DB / kirim email. Untuk demo cukup flash.
        return back()->with('success', 'Terima kasih, pesan Anda telah terkirim. Tim kami akan merespons dalam 1x24 jam kerja.');
    }
}
