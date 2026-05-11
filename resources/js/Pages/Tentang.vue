<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';

defineProps({
    visi:     { type: String, default: '' },
    misi:     { type: Array,  default: () => [] },
    nilai:    { type: Array,  default: () => [] },
    struktur: { type: Array,  default: () => [] },
});
</script>

<template>
    <PublicLayout title="Tentang Kami" description="Profil, visi, misi, dan struktur organisasi Diskominfo.">
        <section class="bg-gradient-to-br from-brand-800 via-brand-700 to-brand-900 text-white relative overflow-hidden">
            <div class="absolute inset-0 bg-hero-mesh opacity-40 pointer-events-none"></div>
            <div class="relative container-page py-14 lg:py-20">
                <span class="section-eyebrow text-accent-400">Profil</span>
                <h1 class="mt-2 font-display text-3xl md:text-4xl lg:text-5xl font-extrabold">Tentang Kami</h1>
                <p class="mt-3 text-ink-200 max-w-2xl">
                    Dinas Komunikasi dan Informatika adalah unsur pelaksana urusan pemerintahan di bidang komunikasi, informatika, statistik, dan persandian.
                </p>
            </div>
        </section>

        <!-- Visi & Misi -->
        <section class="section">
            <div class="container-page grid lg:grid-cols-5 gap-10">
                <div class="lg:col-span-2">
                    <span class="section-eyebrow">Visi</span>
                    <h2 class="section-title mt-1">Arah Kami</h2>
                    <p class="mt-4 text-lg text-ink-700 leading-relaxed">{{ visi }}</p>
                </div>
                <div class="lg:col-span-3">
                    <span class="section-eyebrow">Misi</span>
                    <h2 class="section-title mt-1">Langkah Strategis</h2>
                    <ol class="mt-6 space-y-3">
                        <li v-for="(m, i) in misi" :key="i" class="card p-4 flex gap-3 items-start">
                            <span class="shrink-0 h-8 w-8 rounded-lg bg-brand-600 text-white grid place-items-center font-display font-bold">{{ i + 1 }}</span>
                            <p class="text-ink-700">{{ m }}</p>
                        </li>
                    </ol>
                </div>
            </div>
        </section>

        <!-- Nilai -->
        <section class="section bg-ink-50">
            <div class="container-page">
                <div class="text-center max-w-2xl mx-auto">
                    <span class="section-eyebrow">Budaya Kerja</span>
                    <h2 class="section-title mt-1">Nilai Organisasi</h2>
                    <p class="mt-3 text-ink-600">Prinsip yang kami pegang dalam melayani masyarakat.</p>
                </div>
                <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <div v-for="n in nilai" :key="n.judul" class="card p-6 text-center">
                        <div class="h-14 w-14 mx-auto rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-white grid place-items-center shadow-glow">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="mt-4 font-display font-bold text-lg text-ink-900">{{ n.judul }}</h3>
                        <p class="mt-1 text-sm text-ink-600">{{ n.deskripsi }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Struktur -->
        <section class="section">
            <div class="container-page">
                <span class="section-eyebrow">Kepemimpinan</span>
                <h2 class="section-title mt-1">Struktur Organisasi</h2>
                <div class="mt-8 grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div v-for="(p, i) in struktur" :key="p.nama" class="card p-5 flex items-center gap-4">
                        <div class="h-14 w-14 rounded-full bg-gradient-to-br from-brand-500 to-brand-700 text-white grid place-items-center font-display font-bold text-lg shadow">
                            {{ p.nama.split(' ').map(n => n[0]).slice(0, 2).join('') }}
                        </div>
                        <div class="min-w-0">
                            <div class="font-display font-bold text-ink-900 truncate">{{ p.nama }}</div>
                            <div class="text-sm text-ink-600">{{ p.jabatan }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
