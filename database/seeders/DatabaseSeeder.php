<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Kategori;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // === USERS / REDAKSI ===
        $redaksi = collect([
            ['name' => 'Admin Utama',      'jabatan' => 'Administrator Sistem', 'role' => User::ROLE_ADMIN],
            ['name' => 'Arif Pratama',     'jabatan' => 'Redaktur Pelaksana',   'role' => User::ROLE_ADMIN],
            ['name' => 'Dewi Anggraini',   'jabatan' => 'Jurnalis Senior',      'role' => User::ROLE_EDITOR],
            ['name' => 'Budi Santoso',     'jabatan' => 'Humas & Publikasi',    'role' => User::ROLE_EDITOR],
            ['name' => 'Siti Rahmawati',   'jabatan' => 'Jurnalis',             'role' => User::ROLE_EDITOR],
        ])->map(fn ($u, $i) => User::create([
            'name' => $u['name'],
            'email' => Str::slug($u['name'], '.') . '@diskominfo.go.id',
            'password' => Hash::make('password'),
            'jabatan' => $u['jabatan'],
            'role' => $u['role'],
            'avatar' => 'https://i.pravatar.cc/160?img=' . (10 + $i),
            'email_verified_at' => now(),
        ]));

        // === KATEGORI ===
        $kategoriData = [
            ['nama' => 'Pemerintahan',     'warna' => '#1d4ed8', 'icon' => 'building',   'deskripsi' => 'Berita resmi pemerintah daerah dan kebijakan publik.'],
            ['nama' => 'Teknologi',        'warna' => '#0ea5e9', 'icon' => 'cpu',        'deskripsi' => 'Perkembangan teknologi informasi & transformasi digital.'],
            ['nama' => 'Infrastruktur TIK','warna' => '#6366f1', 'icon' => 'network',    'deskripsi' => 'Jaringan, data center, dan infrastruktur digital daerah.'],
            ['nama' => 'Layanan Publik',   'warna' => '#16a34a', 'icon' => 'shield',     'deskripsi' => 'Informasi layanan dan program untuk masyarakat.'],
            ['nama' => 'Pengumuman',       'warna' => '#f97316', 'icon' => 'megaphone',  'deskripsi' => 'Pengumuman resmi dan siaran pers.'],
            ['nama' => 'Ekonomi Digital',  'warna' => '#ea580c', 'icon' => 'trending',   'deskripsi' => 'UMKM digital, fintech, dan ekosistem ekonomi kreatif.'],
            ['nama' => 'Keamanan Siber',   'warna' => '#dc2626', 'icon' => 'lock',       'deskripsi' => 'Edukasi keamanan siber dan peringatan ancaman.'],
            ['nama' => 'Smart City',       'warna' => '#0d9488', 'icon' => 'city',       'deskripsi' => 'Inovasi kota cerdas dan integrasi data.'],
        ];

        $kategoris = collect($kategoriData)->map(fn ($k) => Kategori::create($k));

        // === TAGS ===
        $tags = collect([
            'SPBE', 'E-Government', 'Internet Desa', 'Literasi Digital', 'AI',
            'Transformasi Digital', 'UMKM Go Digital', 'Cyber Security', '5G',
            'Satu Data', 'Keterbukaan Informasi', 'Publikasi',
        ])->map(fn ($n) => Tag::create(['nama' => $n]));

        // === BERITA ===
        $beritaList = [
            [
                'judul' => 'Diskominfo Luncurkan Platform Satu Data Terintegrasi untuk Layanan Publik',
                'ringkasan' => 'Platform Satu Data resmi diluncurkan sebagai tulang punggung pertukaran data antar OPD, mempermudah pelayanan publik yang lebih cepat dan akurat.',
                'kategori' => 'Pemerintahan',
                'headline' => true,
                'breaking' => true,
                'tags' => ['Satu Data', 'SPBE', 'E-Government'],
                'gambar' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80',
            ],
            [
                'judul' => 'Transformasi Digital Daerah: 42 OPD Terintegrasi dalam SPBE Nasional',
                'ringkasan' => 'Pemerintah daerah mencatat capaian integrasi 42 OPD ke dalam ekosistem Sistem Pemerintahan Berbasis Elektronik (SPBE), naik signifikan dari tahun sebelumnya.',
                'kategori' => 'Pemerintahan',
                'headline' => true,
                'tags' => ['SPBE', 'Transformasi Digital'],
                'gambar' => 'https://images.unsplash.com/photo-1529400971008-f566de0e6dfc?auto=format&fit=crop&w=1600&q=80',
            ],
            [
                'judul' => 'Penguatan Infrastruktur Fiber Optik Tembus 120 Desa di 2026',
                'ringkasan' => 'Program Internet Masuk Desa melanjutkan ekspansi jaringan fiber optik untuk menutup kesenjangan digital hingga pelosok.',
                'kategori' => 'Infrastruktur TIK',
                'headline' => true,
                'tags' => ['Internet Desa', '5G'],
                'gambar' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1600&q=80',
            ],
            [
                'judul' => 'Waspada Modus Penipuan Baru: Phishing Lewat QR Code Palsu',
                'ringkasan' => 'Tim CSIRT Diskominfo mengimbau masyarakat berhati-hati terhadap modus "quishing" yang menyebar di fasilitas publik.',
                'kategori' => 'Keamanan Siber',
                'breaking' => true,
                'tags' => ['Cyber Security', 'Literasi Digital'],
                'gambar' => 'https://images.unsplash.com/photo-1614064641938-3bbee52942c7?auto=format&fit=crop&w=1600&q=80',
            ],
            [
                'judul' => 'Bimtek AI untuk Aparatur: 500 ASN Ikuti Pelatihan Generative AI',
                'ringkasan' => 'Diskominfo bersama mitra akademik menggelar pelatihan Generative AI untuk meningkatkan produktivitas kerja ASN.',
                'kategori' => 'Teknologi',
                'tags' => ['AI', 'Literasi Digital', 'Transformasi Digital'],
                'gambar' => 'https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&w=1600&q=80',
            ],
            [
                'judul' => 'Smart City Command Center Resmi Beroperasi 24 Jam',
                'ringkasan' => 'Pusat kendali kota cerdas kini memantau CCTV, lalu lintas, dan pengaduan warga secara real-time dalam satu dasbor.',
                'kategori' => 'Smart City',
                'tags' => ['SPBE', 'E-Government'],
                'gambar' => 'https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?auto=format&fit=crop&w=1600&q=80',
            ],
            [
                'judul' => '1.200 UMKM Naik Kelas Lewat Program Go Digital',
                'ringkasan' => 'Program pendampingan digital untuk pelaku UMKM berhasil meningkatkan omzet rata-rata 38% dalam enam bulan.',
                'kategori' => 'Ekonomi Digital',
                'tags' => ['UMKM Go Digital'],
                'gambar' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1600&q=80',
            ],
            [
                'judul' => 'Pengumuman Seleksi Terbuka CPNS Formasi Kominfo 2026',
                'ringkasan' => 'Dinas Komunikasi dan Informatika membuka pendaftaran seleksi terbuka untuk formasi pranata komputer dan statistisi.',
                'kategori' => 'Pengumuman',
                'tags' => ['Publikasi', 'Keterbukaan Informasi'],
                'gambar' => 'https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1600&q=80',
            ],
            [
                'judul' => 'PPID Utama Raih Predikat "Informatif" dari Komisi Informasi',
                'ringkasan' => 'Komitmen transparansi membuahkan hasil: Pejabat Pengelola Informasi dan Dokumentasi (PPID) kembali meraih predikat tertinggi.',
                'kategori' => 'Layanan Publik',
                'tags' => ['Keterbukaan Informasi', 'Publikasi'],
                'gambar' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1600&q=80',
            ],
            [
                'judul' => 'Sandbox Inovasi Digital Dibuka untuk Startup Lokal',
                'ringkasan' => 'Pemerintah daerah menyediakan sandbox regulasi agar startup dapat menguji solusi digital sebelum adopsi penuh.',
                'kategori' => 'Ekonomi Digital',
                'tags' => ['Transformasi Digital', 'UMKM Go Digital'],
                'gambar' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?auto=format&fit=crop&w=1600&q=80',
            ],
            [
                'judul' => 'Literasi Digital Menyapa 25.000 Pelajar di Bulan Ini',
                'ringkasan' => 'Roadshow literasi digital menyasar SMA/SMK untuk menangkal hoaks dan meningkatkan kecakapan digital generasi muda.',
                'kategori' => 'Layanan Publik',
                'tags' => ['Literasi Digital'],
                'gambar' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80',
            ],
            [
                'judul' => 'Uji Coba Jaringan 5G Privat untuk Kawasan Industri',
                'ringkasan' => 'Kawasan industri prioritas menjadi pilot project jaringan 5G privat guna mendukung otomasi pabrik dan IoT.',
                'kategori' => 'Infrastruktur TIK',
                'tags' => ['5G', 'Transformasi Digital'],
                'gambar' => 'https://images.unsplash.com/photo-1581091870622-2c6c3f9e5a8d?auto=format&fit=crop&w=1600&q=80',
            ],
            [
                'judul' => 'Portal Pengaduan Warga Terintegrasi dengan WhatsApp Business',
                'ringkasan' => 'Kanal pengaduan kini semakin dekat dengan warga. Cukup kirim pesan WA, laporan langsung masuk ke OPD terkait.',
                'kategori' => 'Layanan Publik',
                'tags' => ['E-Government', 'SPBE'],
                'gambar' => 'https://images.unsplash.com/photo-1611162617474-5b21e879e113?auto=format&fit=crop&w=1600&q=80',
            ],
            [
                'judul' => 'Open Data Portal Tambah 340 Dataset Baru dari 18 OPD',
                'ringkasan' => 'Portal data terbuka memperkaya dataset untuk mendorong riset, inovasi, dan partisipasi publik berbasis bukti.',
                'kategori' => 'Pemerintahan',
                'tags' => ['Satu Data', 'Keterbukaan Informasi'],
                'gambar' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80',
            ],
        ];

        // Bagi berita ke semua user secara deterministik (round-robin) agar setiap user punya berita.
        $authors = $redaksi->values();

        foreach ($beritaList as $i => $b) {
            $kategori = $kategoris->firstWhere('nama', $b['kategori']);

            $konten = $this->generateKonten($b['judul'], $b['ringkasan']);

            $berita = Berita::create([
                'judul' => $b['judul'],
                'ringkasan' => $b['ringkasan'],
                'konten' => $konten,
                'gambar' => $b['gambar'],
                'kategori_id' => $kategori->id,
                'author_id' => $authors[$i % $authors->count()]->id,
                'dibaca' => rand(120, 9800),
                'is_headline' => $b['headline'] ?? false,
                'is_breaking' => $b['breaking'] ?? false,
                'published_at' => Carbon::now()->subDays($i)->subHours(rand(0, 20)),
            ]);

            $tagIds = $tags->whereIn('nama', $b['tags'] ?? [])->pluck('id');
            if ($tagIds->isNotEmpty()) {
                $berita->tags()->sync($tagIds);
            }
        }
    }

    private function generateKonten(string $judul, string $ringkasan): string
    {
        return <<<HTML
<p class="lead">{$ringkasan}</p>

<p>Dinas Komunikasi dan Informatika terus mengakselerasi transformasi digital untuk memperkuat pelayanan publik dan tata kelola pemerintahan yang transparan. Melalui inisiatif <strong>{$judul}</strong>, Diskominfo memastikan bahwa setiap program sejalan dengan arah kebijakan Satu Data Indonesia dan SPBE.</p>

<h2>Ruang Lingkup Program</h2>
<p>Program ini menyentuh tiga aspek utama: penguatan infrastruktur, peningkatan kapasitas SDM aparatur, dan kolaborasi lintas pemangku kepentingan. Setiap aspek dirancang untuk saling menopang sehingga dampaknya dapat dirasakan langsung oleh masyarakat.</p>

<ul>
    <li>Integrasi sistem informasi antar Organisasi Perangkat Daerah (OPD).</li>
    <li>Standarisasi keamanan informasi berbasis ISO 27001.</li>
    <li>Akselerasi interoperabilitas data melalui API Gateway daerah.</li>
    <li>Pendampingan literasi digital untuk masyarakat umum.</li>
</ul>

<h2>Target dan Capaian</h2>
<p>Pada tahap awal, program menargetkan penurunan waktu layanan hingga 40% dan peningkatan kepuasan masyarakat di atas 85%. Indikator keberhasilan diukur secara periodik oleh tim evaluasi internal dan audit eksternal dari lembaga independen.</p>

<blockquote>
<p>"Transformasi digital adalah ikhtiar kolektif. Kominfo memastikan setiap lapisan masyarakat mendapat manfaat yang nyata dan terukur."</p>
</blockquote>

<h2>Partisipasi Publik</h2>
<p>Masyarakat dapat berpartisipasi melalui portal pengaduan, kanal media sosial resmi Diskominfo, serta forum konsultasi publik yang digelar berkala. Setiap masukan dicatat, ditindaklanjuti, dan hasilnya dipublikasikan secara terbuka sebagai bagian dari komitmen keterbukaan informasi.</p>

<p>Untuk informasi lebih lanjut, silakan hubungi PPID Utama melalui email <a href="mailto:ppid@diskominfo.go.id">ppid@diskominfo.go.id</a> atau kunjungi layanan luring di kantor Diskominfo pada hari kerja.</p>
HTML;
    }
}
