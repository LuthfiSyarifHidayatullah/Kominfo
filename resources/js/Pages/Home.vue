<script setup>
import { Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import NewsCard from '@/Components/NewsCard.vue';
import { formatRelatif, formatAngka } from '@/utils/route';
import { computed } from 'vue';

const props = defineProps({
    breaking:  { type: Array,  default: () => [] },
    headlines: { type: Array,  default: () => [] },
    terbaru:   { type: Array,  default: () => [] },
    populer:   { type: Array,  default: () => [] },
    kategoris: { type: Array,  default: () => [] },
    statistik: { type: Array,  default: () => [] },
    agenda:    { type: Array,  default: () => [] },
    layanan:   { type: Array,  default: () => [] },
});

const heroMain = computed(() => props.headlines[0] || props.terbaru[0] || null);
const heroSide = computed(() => props.headlines.slice(1, 3));

const iconMap = {
    newspaper: 'M4 6h16M4 10h16M4 14h10M4 18h10',
    users:     'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 014-4h1m4-4a4 4 0 10-8 0 4 4 0 008 0zm6-2a3 3 0 11-6 0 3 3 0 016 0z',
    folder:    'M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z',
    grid:      'M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z',
    document:  'M9 12h6m-6 4h6m-7 4h8a2 2 0 002-2V6a2 2 0 00-2-2H8a2 2 0 00-2 2v12a2 2 0 002 2z',
    megaphone: 'M11 5l-7 7 7 7M3 12h15a4 4 0 014 4v0',
    globe:     'M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 010 18M12 3a14 14 0 000 18M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    wifi:      'M5 12a10 10 0 0114 0M8.5 15.5a5 5 0 017 0M12 19.01l.01-.01',
    server:    'M5 4h14a2 2 0 012 2v4a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2zm0 10h14a2 2 0 012 2v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4a2 2 0 012-2zM7 8h.01M7 18h.01',
    activity:  'M22 12h-4l-3 9L9 3l-3 9H2',
    shield:    'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z',
    cpu:       'M9 3v2M15 3v2M9 19v2M15 19v2M3 9h2M3 15h2M19 9h2M19 15h2M7 5h10a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2zM10 10h4v4h-4z',
};
</script>

<template>
    <PublicLayout
        title="Beranda"
        description="Portal resmi Dinas Komunikasi dan Informatika - berita, pengumuman, dan layanan publik."
    >
        <!-- ====== BREAKING NEWS BAR ====== -->
        <section v-if="breaking.length" class="bg-red-600 text-white overflow-hidden border-y border-red-700">
            <div class="container-page flex items-center gap-4 py-2">
                <div class="chip bg-white text-red-600 shrink-0 font-bold">
                    <span class="h-2 w-2 rounded-full bg-red-600 animate-pulse"></span>
                    BREAKING
                </div>
                <div class="relative flex-1 overflow-hidden mask-fade-r">
                    <div class="flex gap-10 animate-marquee whitespace-nowrap">
                        <Link
                            v-for="b in [...breaking, ...breaking]"
                            :key="b.id + Math.random()"
                            :href="`/berita/${b.slug}`"
                            class="text-sm font-medium hover:underline"
                        >
                            {{ b.judul }}
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- ====== HERO ====== -->
        <section class="relative overflow-hidden bg-brand-900 text-white">
            <div class="absolute inset-0 bg-hero-mesh"></div>
            <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(15,23,42,0.2),rgba(15,23,42,0.85))]"></div>
            <div class="relative container-page py-14 lg:py-20">
                <div class="grid lg:grid-cols-12 gap-8 items-stretch">
                    <!-- Kiri: tagline + cta -->
                    <div class="lg:col-span-5 flex flex-col justify-center animate-fade-up">
                        <span class="chip bg-white/10 text-accent-400 ring-1 ring-inset ring-white/10 w-max">
                            <span class="h-1.5 w-1.5 rounded-full bg-accent-400"></span>
                            Portal Resmi
                        </span>
                        <h1 class="mt-4 font-display text-4xl sm:text-5xl lg:text-[3.2rem] leading-tight font-extrabold tracking-tight">
                            Transformasi Digital untuk
                            <span class="bg-gradient-to-r from-accent-400 to-accent-500 bg-clip-text text-transparent">
                                Pelayanan Publik
                            </span>
                            yang Lebih Baik
                        </h1>
                        <p class="mt-5 text-lg text-ink-200 max-w-xl">
                            Dinas Komunikasi dan Informatika menghadirkan informasi resmi, layanan digital, dan kanal partisipasi publik dalam satu portal terintegrasi.
                        </p>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <Link href="/berita" class="btn-accent">
                                Baca Berita Terkini
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </Link>
                            <Link href="/layanan" class="btn bg-white/10 text-white ring-1 ring-inset ring-white/20 hover:bg-white/20">
                                Jelajahi Layanan
                            </Link>
                        </div>

                        <!-- Mini stats -->
                        <div class="mt-10 grid grid-cols-2 sm:grid-cols-4 gap-4">
                            <div
                                v-for="s in statistik"
                                :key="s.label"
                                class="rounded-2xl bg-white/5 ring-1 ring-inset ring-white/10 p-4"
                            >
                                <div class="text-2xl font-display font-bold">
                                    {{ formatAngka(s.value) }}{{ s.suffix }}
                                </div>
                                <div class="text-xs text-ink-300 mt-1">{{ s.label }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Kanan: Hero news cards -->
                    <div v-if="heroMain" class="lg:col-span-7 grid grid-cols-1 md:grid-cols-5 gap-4">
                        <Link
                            :href="`/berita/${heroMain.slug}`"
                            class="md:col-span-3 group relative rounded-3xl overflow-hidden min-h-[320px] md:min-h-[460px] ring-1 ring-white/10 shadow-glow"
                        >
                            <img :src="heroMain.gambar_url || heroMain.gambar" :alt="heroMain.judul" class="absolute inset-0 h-full w-full object-cover group-hover:scale-105 transition duration-700"/>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                            <div class="absolute bottom-0 p-6">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="chip text-white shadow" :style="{ background: heroMain.kategori?.warna }">
                                        {{ heroMain.kategori?.nama }}
                                    </span>
                                    <span class="text-xs text-white/80">{{ formatRelatif(heroMain.published_at) }}</span>
                                </div>
                                <h2 class="font-display text-2xl md:text-3xl font-bold leading-tight line-clamp-3">
                                    {{ heroMain.judul }}
                                </h2>
                                <p class="mt-2 text-sm text-white/80 line-clamp-2">{{ heroMain.ringkasan }}</p>
                            </div>
                        </Link>

                        <div class="md:col-span-2 flex flex-col gap-4">
                            <Link
                                v-for="side in heroSide"
                                :key="side.id"
                                :href="`/berita/${side.slug}`"
                                class="group relative rounded-3xl overflow-hidden flex-1 min-h-[150px] md:min-h-[220px] ring-1 ring-white/10"
                            >
                                <img :src="side.gambar_url || side.gambar" :alt="side.judul" class="absolute inset-0 h-full w-full object-cover group-hover:scale-105 transition duration-500"/>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                                <div class="absolute bottom-0 p-4">
                                    <span class="chip text-white shadow text-[11px]" :style="{ background: side.kategori?.warna }">
                                        {{ side.kategori?.nama }}
                                    </span>
                                    <h3 class="font-display text-base font-bold leading-tight mt-2 line-clamp-2">
                                        {{ side.judul }}
                                    </h3>
                                </div>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ====== KATEGORI CHIPS ====== -->
        <section class="bg-white border-b border-ink-100">
            <div class="container-page py-6">
                <div class="flex items-center gap-3 overflow-x-auto scrollbar-none mask-fade-r">
                    <span class="text-xs font-bold uppercase tracking-widest text-ink-500 shrink-0 pr-2">Kategori:</span>
                    <Link
                        v-for="k in kategoris"
                        :key="k.id"
                        :href="`/kategori/${k.slug}`"
                        class="chip bg-white ring-1 ring-ink-200 text-ink-700 hover:text-brand-700 hover:ring-brand-300 transition shrink-0"
                    >
                        <span class="h-2 w-2 rounded-full" :style="{ background: k.warna }"></span>
                        {{ k.nama }}
                        <span class="text-ink-400 font-normal">({{ k.berita_count }})</span>
                    </Link>
                </div>
            </div>
        </section>

        <!-- ====== BERITA TERBARU + SIDEBAR ====== -->
        <section class="section">
            <div class="container-page grid lg:grid-cols-3 gap-8">
                <!-- Terbaru -->
                <div class="lg:col-span-2">
                    <div class="flex items-end justify-between mb-6">
                        <div>
                            <span class="section-eyebrow">Terkini</span>
                            <h2 class="section-title mt-1">Berita Terbaru</h2>
                        </div>
                        <Link href="/berita" class="text-sm font-semibold text-brand-600 hover:text-brand-700 inline-flex items-center gap-1">
                            Lihat semua
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </Link>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-6">
                        <NewsCard v-for="b in terbaru" :key="b.id" :berita="b" />
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="space-y-6">
                    <!-- Populer -->
                    <div class="card p-5">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-display font-bold text-ink-900">Paling Dibaca</h3>
                            <span class="chip-accent">HOT</span>
                        </div>
                        <ol class="space-y-3">
                            <li v-for="(p, i) in populer" :key="p.id" class="flex gap-3 group">
                                <span
                                    class="shrink-0 h-8 w-8 rounded-lg grid place-items-center font-display font-bold text-sm"
                                    :class="i < 3
                                        ? 'bg-gradient-to-br from-accent-400 to-accent-600 text-white shadow'
                                        : 'bg-ink-100 text-ink-600'"
                                >
                                    {{ i + 1 }}
                                </span>
                                <Link :href="`/berita/${p.slug}`" class="min-w-0">
                                    <div class="text-[11px] font-semibold uppercase tracking-wider"
                                         :style="{ color: p.kategori?.warna }">
                                        {{ p.kategori?.nama }}
                                    </div>
                                    <p class="text-sm font-semibold text-ink-900 line-clamp-2 group-hover:text-brand-700">
                                        {{ p.judul }}
                                    </p>
                                    <p class="text-xs text-ink-500 mt-1">{{ formatAngka(p.dibaca) }} dibaca</p>
                                </Link>
                            </li>
                        </ol>
                    </div>

                    <!-- Agenda -->
                    <div class="card p-5">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-display font-bold text-ink-900">Agenda Terdekat</h3>
                            <svg class="h-5 w-5 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <ul class="space-y-3">
                            <li v-for="a in agenda" :key="a.judul" class="flex gap-3 border-l-4 pl-3 py-1 rounded-r"
                                :class="a.tipe === 'Daring' ? 'border-emerald-500 bg-emerald-50/40'
                                    : a.tipe === 'Luring' ? 'border-brand-500 bg-brand-50/40'
                                    : 'border-accent-500 bg-accent-50/40'">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-bold text-ink-800">{{ a.tanggal }}</span>
                                        <span class="chip-ink text-[10px]">{{ a.tipe }}</span>
                                    </div>
                                    <p class="text-sm font-semibold text-ink-900 mt-0.5">{{ a.judul }}</p>
                                    <p class="text-xs text-ink-500">{{ a.waktu }} · {{ a.lokasi }}</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </aside>
            </div>
        </section>

        <!-- ====== LAYANAN DIGITAL ====== -->
        <section class="section bg-gradient-to-b from-ink-50 to-white">
            <div class="container-page">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-10">
                    <div>
                        <span class="section-eyebrow">Untuk Masyarakat</span>
                        <h2 class="section-title mt-1">Layanan Publik Digital</h2>
                        <p class="mt-2 text-ink-600 max-w-2xl">
                            Akses cepat ke layanan resmi Diskominfo - mulai dari informasi publik hingga pengaduan dan infrastruktur.
                        </p>
                    </div>
                    <Link href="/layanan" class="btn-secondary mt-4 sm:mt-0">Semua Layanan</Link>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div
                        v-for="l in layanan"
                        :key="l.nama"
                        class="card-hover p-6 group"
                    >
                        <div class="h-11 w-11 rounded-xl bg-brand-50 text-brand-600 grid place-items-center ring-1 ring-brand-100 group-hover:bg-brand-600 group-hover:text-white transition">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" :d="iconMap[l.icon] || iconMap.grid"/>
                            </svg>
                        </div>
                        <h3 class="mt-4 font-display font-bold text-lg text-ink-900">{{ l.nama }}</h3>
                        <p class="mt-1 text-sm text-ink-600">{{ l.deskripsi }}</p>
                        <div class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-brand-600 group-hover:gap-2 transition-all">
                            Akses layanan
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ====== CTA PARTISIPASI ====== -->
        <section class="section">
            <div class="container-page">
                <div class="relative overflow-hidden rounded-4xl bg-brand-700 text-white p-8 md:p-14">
                    <div class="absolute inset-0 bg-hero-mesh opacity-70 pointer-events-none"></div>
                    <div class="relative grid md:grid-cols-2 gap-8 items-center">
                        <div>
                            <span class="chip bg-white/10 text-white ring-1 ring-inset ring-white/15 w-max">Partisipasi Publik</span>
                            <h2 class="mt-4 font-display text-3xl md:text-4xl font-extrabold leading-tight">
                                Suarakan Aspirasi Anda Lewat SP4N-LAPOR!
                            </h2>
                            <p class="mt-3 text-ink-200 max-w-xl">
                                Laporan Anda kami terima dan tindak lanjuti bersama OPD terkait. Transparansi dan responsivitas adalah prioritas kami.
                            </p>
                            <div class="mt-6 flex flex-wrap gap-3">
                                <a href="#" class="btn-accent">
                                    Buat Laporan
                                </a>
                                <Link href="/kontak" class="btn bg-white/10 text-white ring-1 ring-inset ring-white/20 hover:bg-white/20">
                                    Hubungi Kami
                                </Link>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="rounded-2xl bg-white/10 ring-1 ring-inset ring-white/15 p-5">
                                <div class="font-display text-3xl font-extrabold">98%</div>
                                <p class="text-sm text-ink-200 mt-1">Laporan ditindaklanjuti</p>
                            </div>
                            <div class="rounded-2xl bg-white/10 ring-1 ring-inset ring-white/15 p-5">
                                <div class="font-display text-3xl font-extrabold">&lt; 24j</div>
                                <p class="text-sm text-ink-200 mt-1">Rata-rata respons awal</p>
                            </div>
                            <div class="rounded-2xl bg-white/10 ring-1 ring-inset ring-white/15 p-5">
                                <div class="font-display text-3xl font-extrabold">42</div>
                                <p class="text-sm text-ink-200 mt-1">OPD terintegrasi</p>
                            </div>
                            <div class="rounded-2xl bg-white/10 ring-1 ring-inset ring-white/15 p-5">
                                <div class="font-display text-3xl font-extrabold">4.8/5</div>
                                <p class="text-sm text-ink-200 mt-1">Kepuasan masyarakat</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>

<style scoped>
.scrollbar-none::-webkit-scrollbar { display: none; }
.scrollbar-none { scrollbar-width: none; }
</style>
