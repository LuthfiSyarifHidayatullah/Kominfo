<script setup>
import { Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import NewsCard from '@/Components/NewsCard.vue';
import { formatTanggal, formatRelatif, formatAngka } from '@/utils/route';
import { computed } from 'vue';

const props = defineProps({
    berita:  { type: Object, required: true },
    terkait: { type: Array,  default: () => [] },
    populer: { type: Array,  default: () => [] },
});

const shareUrl = computed(() => typeof window !== 'undefined' ? window.location.href : '');

function share(platform) {
    const url = encodeURIComponent(shareUrl.value);
    const text = encodeURIComponent(props.berita.judul);
    const links = {
        twitter:  `https://twitter.com/intent/tweet?text=${text}&url=${url}`,
        facebook: `https://www.facebook.com/sharer/sharer.php?u=${url}`,
        whatsapp: `https://wa.me/?text=${text}%20${url}`,
    };
    window.open(links[platform], '_blank', 'noopener,width=600,height=500');
}

function copyLink() {
    navigator.clipboard?.writeText(shareUrl.value);
}
</script>

<template>
    <PublicLayout :title="berita.judul" :description="berita.ringkasan">
        <!-- Cover -->
        <section class="relative">
            <div class="relative h-[320px] md:h-[460px] overflow-hidden">
                <img :src="berita.gambar_url || berita.gambar" :alt="berita.judul" class="absolute inset-0 h-full w-full object-cover"/>
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-black/10"></div>
            </div>
            <div class="container-page relative -mt-40 md:-mt-56 pb-6">
                <div class="max-w-4xl">
                    <div class="flex items-center gap-2 text-sm">
                        <Link href="/" class="text-white/80 hover:text-white">Beranda</Link>
                        <span class="text-white/50">/</span>
                        <Link href="/berita" class="text-white/80 hover:text-white">Berita</Link>
                        <span class="text-white/50">/</span>
                        <Link :href="`/kategori/${berita.kategori?.slug}`" class="text-white/80 hover:text-white">
                            {{ berita.kategori?.nama }}
                        </Link>
                    </div>
                    <span class="mt-4 chip text-white shadow" :style="{ background: berita.kategori?.warna }">
                        {{ berita.kategori?.nama }}
                    </span>
                    <h1 class="mt-3 font-display text-3xl md:text-4xl lg:text-5xl font-extrabold text-white leading-tight">
                        {{ berita.judul }}
                    </h1>
                    <p class="mt-3 text-lg text-white/90 max-w-3xl">{{ berita.ringkasan }}</p>
                </div>
            </div>
        </section>

        <!-- Meta bar -->
        <section class="bg-white border-b border-ink-100">
            <div class="container-page py-4 flex flex-wrap items-center gap-4 text-sm text-ink-600">
                <div class="flex items-center gap-2">
                    <img v-if="berita.author?.avatar" :src="berita.author.avatar" class="h-8 w-8 rounded-full ring-1 ring-ink-200"/>
                    <div>
                        <div class="font-semibold text-ink-900">{{ berita.author?.name || 'Redaksi' }}</div>
                        <div class="text-xs text-ink-500">{{ berita.author?.jabatan || 'Redaksi Diskominfo' }}</div>
                    </div>
                </div>
                <span class="text-ink-300">|</span>
                <div class="inline-flex items-center gap-1.5">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ formatTanggal(berita.published_at) }} &middot; {{ formatRelatif(berita.published_at) }}
                </div>
                <span class="text-ink-300">|</span>
                <div class="inline-flex items-center gap-1.5">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ berita.reading_time || 3 }} menit baca
                </div>
                <span class="text-ink-300">|</span>
                <div class="inline-flex items-center gap-1.5">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7S2.5 12 2.5 12z"/>
                    </svg>
                    {{ formatAngka(berita.dibaca) }} dibaca
                </div>

                <div class="ml-auto flex items-center gap-2">
                    <button type="button" class="h-9 w-9 rounded-lg bg-ink-100 hover:bg-ink-200 grid place-items-center" aria-label="Share Twitter" @click="share('twitter')">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M18.9 3H22l-7.2 8.2L23 21h-6.8l-5.3-6.9L4.6 21H1.5l7.7-8.8L1 3h6.9l4.8 6.3L18.9 3z"/></svg>
                    </button>
                    <button type="button" class="h-9 w-9 rounded-lg bg-ink-100 hover:bg-ink-200 grid place-items-center" aria-label="Share Facebook" @click="share('facebook')">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 9H16V6h-2.5C11 6 10 7.5 10 9.5V11H8v3h2v7h3v-7h2.3l.4-3H13V9.8c0-.5.2-.8 1-.8z"/></svg>
                    </button>
                    <button type="button" class="h-9 w-9 rounded-lg bg-ink-100 hover:bg-ink-200 grid place-items-center" aria-label="Share WhatsApp" @click="share('whatsapp')">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M20 3.9A10 10 0 003.8 17L2 22l5.1-1.8A10 10 0 1020 3.9zM12 20.3a8.3 8.3 0 01-4.2-1.1l-.3-.2-3 1 1-2.9-.2-.3a8.3 8.3 0 1114.9-5A8.3 8.3 0 0112 20.3zm4.5-6.2c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1-.2.2-.6.8-.8 1-.1.2-.3.2-.5.1-1.3-.6-2.1-1.1-3-2.5-.2-.4.2-.4.6-1.2.1-.1 0-.3 0-.4s-.6-1.4-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.4-.2.2-.9.9-.9 2.2 0 1.3.9 2.5 1 2.7.1.2 1.9 2.8 4.6 4 2.7 1.1 2.7.7 3.2.7.5 0 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2-.1-.1-.2-.1-.4-.2z"/></svg>
                    </button>
                    <button type="button" class="btn-ghost h-9" @click="copyLink">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 14a5 5 0 007.07 0l3.54-3.54a5 5 0 10-7.07-7.07L12 4.93M14 10a5 5 0 00-7.07 0L3.4 13.54a5 5 0 107.07 7.07L12 19.07"/>
                        </svg>
                        Salin tautan
                    </button>
                </div>
            </div>
        </section>

        <!-- Konten + sidebar -->
        <section class="section">
            <div class="container-page grid lg:grid-cols-3 gap-10">
                <article class="lg:col-span-2">
                    <div class="prose-news" v-html="berita.konten"></div>

                    <!-- Tags -->
                    <div v-if="berita.tags?.length" class="mt-10 flex flex-wrap items-center gap-2">
                        <span class="text-sm font-semibold text-ink-600">Tags:</span>
                        <span v-for="t in berita.tags" :key="t.id" class="chip-ink">#{{ t.nama }}</span>
                    </div>

                    <!-- Author box -->
                    <div v-if="berita.author" class="mt-10 card p-5 flex gap-4 items-center">
                        <img v-if="berita.author.avatar" :src="berita.author.avatar" class="h-14 w-14 rounded-full ring-2 ring-brand-100"/>
                        <div>
                            <div class="text-xs text-ink-500">Ditulis oleh</div>
                            <div class="font-display font-bold text-ink-900">{{ berita.author.name }}</div>
                            <div class="text-sm text-ink-600">{{ berita.author.jabatan }}</div>
                        </div>
                    </div>
                </article>

                <!-- Sidebar -->
                <aside class="space-y-6">
                    <div class="card p-5">
                        <h3 class="font-display font-bold text-ink-900 mb-4">Paling Dibaca</h3>
                        <div class="space-y-2">
                            <NewsCard v-for="p in populer" :key="p.id" :berita="p" variant="compact" />
                        </div>
                    </div>

                    <div class="card p-5 bg-gradient-to-br from-brand-50 to-white ring-brand-100">
                        <h3 class="font-display font-bold text-ink-900">Dapatkan kabar mingguan</h3>
                        <p class="text-sm text-ink-600 mt-1">Rangkuman berita setiap Jumat via email.</p>
                        <form class="mt-4 space-y-2" @submit.prevent>
                            <input type="email" placeholder="nama@email.com" class="h-11 w-full rounded-xl border-ink-200 text-sm focus:ring-brand-500 focus:border-brand-500"/>
                            <button type="submit" class="btn-primary w-full justify-center">Berlangganan</button>
                        </form>
                    </div>
                </aside>
            </div>
        </section>

        <!-- Terkait -->
        <section v-if="terkait.length" class="section bg-ink-50">
            <div class="container-page">
                <div class="flex items-end justify-between mb-6">
                    <div>
                        <span class="section-eyebrow">Berita Lainnya</span>
                        <h2 class="section-title mt-1">Mungkin Anda Tertarik</h2>
                    </div>
                    <Link :href="`/kategori/${berita.kategori?.slug}`" class="text-sm font-semibold text-brand-600 hover:text-brand-700">
                        Lihat kategori &rarr;
                    </Link>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <NewsCard v-for="b in terkait" :key="b.id" :berita="b"/>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
