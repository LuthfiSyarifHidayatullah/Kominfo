<script setup>
import { Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import NewsCard from '@/Components/NewsCard.vue';

defineProps({
    kategori: { type: Object, required: true },
    berita:   { type: Object, required: true },
});
</script>

<template>
    <PublicLayout :title="`Kategori: ${kategori.nama}`" :description="kategori.deskripsi">
        <section class="relative overflow-hidden text-white"
                 :style="{ background: `linear-gradient(135deg, ${kategori.warna}, #0f172a)` }">
            <div class="absolute inset-0 bg-hero-mesh opacity-30 pointer-events-none"></div>
            <div class="relative container-page py-14 lg:py-20">
                <div class="flex items-center gap-2 text-sm">
                    <Link href="/" class="text-white/80 hover:text-white">Beranda</Link>
                    <span class="text-white/50">/</span>
                    <Link href="/kategori" class="text-white/80 hover:text-white">Kategori</Link>
                </div>
                <span class="mt-4 chip bg-white/10 ring-1 ring-inset ring-white/15 text-white w-max">Kategori</span>
                <h1 class="mt-2 font-display text-3xl md:text-5xl font-extrabold">{{ kategori.nama }}</h1>
                <p v-if="kategori.deskripsi" class="mt-3 text-white/90 max-w-2xl">{{ kategori.deskripsi }}</p>
                <div class="mt-4 text-sm text-white/80">{{ berita.total }} artikel dalam kategori ini</div>
            </div>
        </section>

        <section class="section">
            <div class="container-page">
                <div v-if="berita.data.length" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <NewsCard v-for="b in berita.data" :key="b.id" :berita="b" />
                </div>
                <div v-else class="text-center py-20 text-ink-500">
                    Belum ada berita dalam kategori ini.
                </div>

                <nav v-if="berita.last_page > 1" class="mt-10 flex flex-wrap items-center justify-center gap-1">
                    <Link
                        v-for="link in berita.links"
                        :key="link.label"
                        :href="link.url || '#'"
                        v-html="link.label"
                        class="min-w-10 h-10 px-3 rounded-lg text-sm font-semibold inline-flex items-center justify-center transition"
                        :class="[
                            link.active ? 'bg-brand-600 text-white shadow' : 'bg-white text-ink-700 ring-1 ring-ink-200 hover:bg-ink-50',
                            !link.url ? 'opacity-40 pointer-events-none' : ''
                        ]"
                        preserve-scroll
                    />
                </nav>
            </div>
        </section>
    </PublicLayout>
</template>
