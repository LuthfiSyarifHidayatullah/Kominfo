<script setup>
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { formatRelatif, formatAngka } from '@/utils/route';

defineProps({
    stats:       { type: Array, default: () => [] },
    admin_stats: { type: Array, default: () => null },
    terbaru:     { type: Array, default: () => [] },
    terpopuler:  { type: Array, default: () => [] },
});

const iconMap = {
    newspaper: 'M4 6h16M4 10h16M4 14h10M4 18h10',
    check:     'M5 13l4 4L19 7',
    edit:      'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.41-9.41a2 2 0 112.83 2.83L11.83 15H9v-2.83l8.59-8.58z',
    eye:       'M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7S2.5 12 2.5 12z',
    folder:    'M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z',
    tag:       'M7 3h5a2 2 0 011.41.59l7 7a2 2 0 010 2.82l-7 7a2 2 0 01-2.82 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z',
    users:     'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 014-4h1m4-4a4 4 0 10-8 0 4 4 0 008 0zm6-2a3 3 0 11-6 0 3 3 0 016 0z',
};

const colorMap = {
    brand:   'from-brand-500 to-brand-700',
    emerald: 'from-emerald-500 to-emerald-700',
    amber:   'from-amber-500 to-amber-700',
    accent:  'from-accent-500 to-accent-600',
};
</script>

<template>
    <AdminLayout title="Dashboard">
        <!-- Stats -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div v-for="s in stats" :key="s.label" class="card p-5 overflow-hidden relative">
                <div class="absolute -top-8 -right-8 h-24 w-24 rounded-full opacity-20 bg-gradient-to-br"
                     :class="colorMap[s.color]"></div>
                <div class="h-11 w-11 rounded-xl grid place-items-center text-white shadow bg-gradient-to-br"
                     :class="colorMap[s.color]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" :d="iconMap[s.icon]"/>
                    </svg>
                </div>
                <div class="mt-3 font-display text-3xl font-extrabold text-ink-900">{{ formatAngka(s.value) }}</div>
                <div class="text-sm text-ink-600">{{ s.label }}</div>
            </div>
        </div>

        <div v-if="admin_stats" class="mt-4 grid sm:grid-cols-3 gap-4">
            <div v-for="s in admin_stats" :key="s.label" class="card p-5 flex items-center gap-4">
                <div class="h-11 w-11 rounded-xl bg-brand-50 text-brand-600 ring-1 ring-brand-100 grid place-items-center">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" :d="iconMap[s.icon]"/>
                    </svg>
                </div>
                <div>
                    <div class="font-display text-2xl font-bold text-ink-900">{{ formatAngka(s.value) }}</div>
                    <div class="text-sm text-ink-600">{{ s.label }}</div>
                </div>
            </div>
        </div>

        <!-- Quick action -->
        <div class="mt-6 flex flex-wrap gap-3">
            <Link href="/admin/berita/create" class="btn-primary">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tulis Berita Baru
            </Link>
            <Link href="/admin/berita" class="btn-secondary">Lihat semua berita</Link>
        </div>

        <!-- Tables -->
        <div class="mt-6 grid lg:grid-cols-2 gap-6">
            <div class="card">
                <div class="p-5 border-b border-ink-100 flex items-center justify-between">
                    <h3 class="font-display font-bold text-ink-900">Berita Terbaru Diubah</h3>
                    <Link href="/admin/berita" class="text-sm font-semibold text-brand-600 hover:text-brand-700">Kelola</Link>
                </div>
                <div class="divide-y divide-ink-100">
                    <Link v-for="b in terbaru" :key="b.id" :href="`/admin/berita/${b.id}/edit`"
                          class="flex gap-3 p-4 hover:bg-ink-50 transition">
                        <img :src="b.gambar_url || b.gambar" :alt="b.judul" class="h-12 w-16 rounded-lg object-cover shrink-0 ring-1 ring-ink-100"/>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="chip" :style="{ background: `${b.kategori?.warna}20`, color: b.kategori?.warna }">
                                    {{ b.kategori?.nama }}
                                </span>
                                <span v-if="!b.published_at" class="chip-ink">Draft</span>
                            </div>
                            <p class="text-sm font-semibold text-ink-900 line-clamp-1 mt-1">{{ b.judul }}</p>
                            <p class="text-xs text-ink-500 mt-0.5">
                                Oleh {{ b.author?.name }} &middot; {{ formatRelatif(b.updated_at) }}
                            </p>
                        </div>
                    </Link>
                    <div v-if="!terbaru.length" class="p-8 text-center text-sm text-ink-500">Belum ada berita.</div>
                </div>
            </div>

            <div class="card">
                <div class="p-5 border-b border-ink-100">
                    <h3 class="font-display font-bold text-ink-900">Paling Dibaca</h3>
                </div>
                <div class="divide-y divide-ink-100">
                    <div v-for="(b, i) in terpopuler" :key="b.id" class="flex gap-3 p-4 items-center">
                        <span class="shrink-0 h-8 w-8 rounded-lg grid place-items-center font-display font-bold text-sm"
                              :class="i < 3 ? 'bg-gradient-to-br from-accent-400 to-accent-600 text-white shadow' : 'bg-ink-100 text-ink-600'">
                            {{ i + 1 }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-ink-900 line-clamp-1">{{ b.judul }}</p>
                            <p class="text-xs text-ink-500 mt-0.5">{{ formatAngka(b.dibaca) }} dibaca</p>
                        </div>
                    </div>
                    <div v-if="!terpopuler.length" class="p-8 text-center text-sm text-ink-500">Belum ada data.</div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
