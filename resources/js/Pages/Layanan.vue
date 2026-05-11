<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { computed, ref } from 'vue';

const props = defineProps({
    layanan: { type: Array, default: () => [] },
});

const filter = ref('Semua');
const kategoriList = computed(() => ['Semua', ...new Set(props.layanan.map(l => l.kategori))]);
const filtered = computed(() =>
    filter.value === 'Semua' ? props.layanan : props.layanan.filter(l => l.kategori === filter.value)
);

const iconMap = {
    document:   'M9 12h6m-6 4h6m-7 4h8a2 2 0 002-2V6a2 2 0 00-2-2H8a2 2 0 00-2 2v12a2 2 0 002 2z',
    megaphone:  'M11 5l-7 7 7 7M3 12h15a4 4 0 014 4v0',
    globe:      'M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 010 18M12 3a14 14 0 000 18M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    wifi:       'M5 12a10 10 0 0114 0M8.5 15.5a5 5 0 017 0M12 19.01l.01-.01',
    server:     'M5 4h14a2 2 0 012 2v4a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2zm0 10h14a2 2 0 012 2v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4a2 2 0 012-2zM7 8h.01M7 18h.01',
    shield:     'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z',
    activity:   'M22 12h-4l-3 9L9 3l-3 9H2',
    database:   'M4 7c0-2 3.6-4 8-4s8 2 8 4-3.6 4-8 4-8-2-8-4zm0 5c0 2 3.6 4 8 4s8-2 8-4m-16 5c0 2 3.6 4 8 4s8-2 8-4V7',
    chart:      'M3 3v18h18M7 15l4-4 4 4 6-6',
    academic:   'M12 14l9-5-9-5-9 5 9 5zM12 14v7m-6-3a7 7 0 0012 0',
    'user-group':'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 014-4h1m4-4a4 4 0 10-8 0 4 4 0 008 0zm6-2a3 3 0 11-6 0 3 3 0 016 0z',
    camera:     'M3 9a2 2 0 012-2h2l2-3h6l2 3h2a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9zm9 9a4 4 0 100-8 4 4 0 000 8z',
};
</script>

<template>
    <PublicLayout title="Layanan" description="Layanan publik digital Diskominfo untuk masyarakat dan OPD.">
        <section class="bg-gradient-to-br from-brand-800 via-brand-700 to-brand-900 text-white relative overflow-hidden">
            <div class="absolute inset-0 bg-hero-mesh opacity-40 pointer-events-none"></div>
            <div class="relative container-page py-14 lg:py-20">
                <span class="section-eyebrow text-accent-400">Pelayanan</span>
                <h1 class="mt-2 font-display text-3xl md:text-4xl lg:text-5xl font-extrabold">Layanan Publik Digital</h1>
                <p class="mt-3 text-ink-200 max-w-2xl">
                    Rangkaian layanan resmi Diskominfo untuk masyarakat, OPD, dan pemangku kepentingan.
                </p>
            </div>
        </section>

        <section class="bg-white border-b border-ink-100 sticky top-16 z-20">
            <div class="container-page py-4 flex flex-wrap gap-2">
                <button
                    v-for="k in kategoriList"
                    :key="k"
                    type="button"
                    class="chip transition"
                    :class="filter === k
                        ? 'bg-brand-600 text-white shadow'
                        : 'bg-white ring-1 ring-ink-200 text-ink-700 hover:ring-brand-300 hover:text-brand-700'"
                    @click="filter = k"
                >
                    {{ k }}
                </button>
            </div>
        </section>

        <section class="section">
            <div class="container-page grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <div v-for="l in filtered" :key="l.nama" class="card-hover p-6 group">
                    <div class="h-12 w-12 rounded-xl grid place-items-center text-white shadow-glow"
                         :style="{ background: l.warna }">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" :d="iconMap[l.icon] || iconMap.document"/>
                        </svg>
                    </div>
                    <div class="mt-4 chip-ink">{{ l.kategori }}</div>
                    <h3 class="mt-2 font-display font-bold text-lg text-ink-900">{{ l.nama }}</h3>
                    <p class="mt-1 text-sm text-ink-600">{{ l.deskripsi }}</p>
                    <a href="#" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-brand-600 group-hover:gap-2 transition-all">
                        Akses layanan
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
