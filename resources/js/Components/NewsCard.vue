<script setup>
import { Link } from '@inertiajs/vue3';
import { formatRelatif, formatAngka } from '@/utils/route';

defineProps({
    berita: { type: Object, required: true },
    variant: { type: String, default: 'default' }, // default | compact | horizontal
});
</script>

<template>
    <!-- COMPACT (list kecil) -->
    <Link
        v-if="variant === 'compact'"
        :href="`/berita/${berita.slug}`"
        class="group flex gap-3 p-2 rounded-xl hover:bg-ink-50 transition"
    >
        <img
            :src="berita.gambar_url || berita.gambar"
            :alt="berita.judul"
            class="h-16 w-20 rounded-lg object-cover shrink-0 ring-1 ring-ink-100"
            loading="lazy"
        />
        <div class="min-w-0">
            <div class="text-[11px] font-semibold uppercase tracking-wider"
                 :style="{ color: berita.kategori?.warna }">
                {{ berita.kategori?.nama }}
            </div>
            <p class="text-sm font-semibold text-ink-900 line-clamp-2 group-hover:text-brand-700">
                {{ berita.judul }}
            </p>
            <p class="text-xs text-ink-500 mt-1">{{ formatRelatif(berita.published_at) }}</p>
        </div>
    </Link>

    <!-- HORIZONTAL -->
    <Link
        v-else-if="variant === 'horizontal'"
        :href="`/berita/${berita.slug}`"
        class="card-hover group flex flex-col sm:flex-row overflow-hidden"
    >
        <div class="relative sm:w-64 shrink-0 aspect-[16/10] sm:aspect-auto overflow-hidden">
            <img :src="berita.gambar_url || berita.gambar" :alt="berita.judul" class="h-full w-full object-cover group-hover:scale-105 transition duration-500" loading="lazy"/>
        </div>
        <div class="p-5 flex-1">
            <div class="flex items-center gap-2 mb-2">
                <span class="chip-brand" :style="{ background: `${berita.kategori?.warna}15`, color: berita.kategori?.warna }">
                    {{ berita.kategori?.nama }}
                </span>
                <span class="text-xs text-ink-500">{{ formatRelatif(berita.published_at) }}</span>
            </div>
            <h3 class="font-display text-lg font-bold text-ink-900 group-hover:text-brand-700 line-clamp-2">
                {{ berita.judul }}
            </h3>
            <p class="text-sm text-ink-600 mt-2 line-clamp-2">{{ berita.ringkasan }}</p>
            <div class="mt-3 flex items-center justify-between text-xs text-ink-500">
                <span class="inline-flex items-center gap-1">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7S2.5 12 2.5 12z"/>
                    </svg>
                    {{ formatAngka(berita.dibaca) }} dibaca
                </span>
                <span class="text-brand-600 font-semibold inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                    Baca
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </span>
            </div>
        </div>
    </Link>

    <!-- DEFAULT vertical -->
    <Link
        v-else
        :href="`/berita/${berita.slug}`"
        class="card-hover group flex flex-col overflow-hidden h-full"
    >
        <div class="relative aspect-[16/10] overflow-hidden">
            <img :src="berita.gambar_url || berita.gambar" :alt="berita.judul" class="h-full w-full object-cover group-hover:scale-105 transition duration-500" loading="lazy"/>
            <div class="absolute top-3 left-3">
                <span class="chip text-white shadow"
                      :style="{ background: berita.kategori?.warna }">
                    {{ berita.kategori?.nama }}
                </span>
            </div>
        </div>
        <div class="p-5 flex-1 flex flex-col">
            <h3 class="font-display text-lg font-bold text-ink-900 group-hover:text-brand-700 line-clamp-2">
                {{ berita.judul }}
            </h3>
            <p class="text-sm text-ink-600 mt-2 line-clamp-2">{{ berita.ringkasan }}</p>
            <div class="mt-auto pt-4 flex items-center justify-between text-xs text-ink-500">
                <div class="flex items-center gap-2">
                    <img v-if="berita.author?.avatar" :src="berita.author.avatar" :alt="berita.author.name" class="h-6 w-6 rounded-full ring-1 ring-ink-200"/>
                    <div v-else class="h-6 w-6 rounded-full bg-ink-200"></div>
                    <span class="font-medium text-ink-700">{{ berita.author?.name || 'Redaksi' }}</span>
                </div>
                <span>{{ formatRelatif(berita.published_at) }}</span>
            </div>
        </div>
    </Link>
</template>
