<script setup>
import { Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

defineProps({
    kategoris: { type: Array, default: () => [] },
});
</script>

<template>
    <PublicLayout title="Kategori" description="Jelajahi berita Diskominfo berdasarkan kategori.">
        <section class="bg-gradient-to-br from-brand-800 via-brand-700 to-brand-900 text-white relative overflow-hidden">
            <div class="absolute inset-0 bg-hero-mesh opacity-40 pointer-events-none"></div>
            <div class="relative container-page py-14 lg:py-20">
                <span class="section-eyebrow text-accent-400">Jelajahi</span>
                <h1 class="mt-2 font-display text-3xl md:text-4xl lg:text-5xl font-extrabold">Kategori Berita</h1>
                <p class="mt-3 text-ink-200 max-w-2xl">Pilih kategori untuk melihat publikasi terkait.</p>
            </div>
        </section>

        <section class="section">
            <div class="container-page">
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                    <Link
                        v-for="k in kategoris"
                        :key="k.id"
                        :href="`/kategori/${k.slug}`"
                        class="group relative card-hover p-6 overflow-hidden"
                    >
                        <div class="absolute -top-10 -right-10 h-32 w-32 rounded-full opacity-10 group-hover:opacity-20 transition"
                             :style="{ background: k.warna }"></div>
                        <div class="h-12 w-12 rounded-xl grid place-items-center text-white shadow"
                             :style="{ background: k.warna }">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h10M4 18h10"/>
                            </svg>
                        </div>
                        <h3 class="mt-4 font-display font-bold text-lg text-ink-900">{{ k.nama }}</h3>
                        <p class="mt-1 text-sm text-ink-600 line-clamp-2">{{ k.deskripsi }}</p>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="chip-ink">{{ k.berita_count }} artikel</span>
                            <span class="text-brand-600 font-semibold text-sm inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                                Lihat
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </span>
                        </div>
                    </Link>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
