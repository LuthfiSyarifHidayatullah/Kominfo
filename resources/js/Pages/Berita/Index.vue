<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import NewsCard from '@/Components/NewsCard.vue';

const props = defineProps({
    berita:    { type: Object, required: true },
    kategoris: { type: Array,  default: () => [] },
    filters:   { type: Object, default: () => ({}) },
});

const q = ref(props.filters.q || '');
const kategori = ref(props.filters.kategori || '');
const sort = ref(props.filters.sort || 'terbaru');

let debounce = null;
watch(q, () => {
    clearTimeout(debounce);
    debounce = setTimeout(apply, 400);
});
watch([kategori, sort], apply);

function apply() {
    router.get('/berita', {
        q: q.value || undefined,
        kategori: kategori.value || undefined,
        sort: sort.value || undefined,
    }, { preserveState: true, preserveScroll: true, replace: true });
}

function reset() {
    q.value = '';
    kategori.value = '';
    sort.value = 'terbaru';
    router.get('/berita', {}, { preserveState: false });
}
</script>

<template>
    <PublicLayout title="Berita" description="Semua berita dan publikasi resmi Diskominfo.">
        <!-- Header -->
        <section class="bg-gradient-to-br from-brand-800 via-brand-700 to-brand-900 text-white">
            <div class="absolute inset-0 bg-hero-mesh opacity-40 pointer-events-none"></div>
            <div class="relative container-page py-14 lg:py-20">
                <span class="section-eyebrow text-accent-400">Publikasi</span>
                <h1 class="mt-2 font-display text-3xl md:text-4xl lg:text-5xl font-extrabold">Berita &amp; Pengumuman</h1>
                <p class="mt-3 text-ink-200 max-w-2xl">
                    Telusuri publikasi resmi Diskominfo - dari kebijakan, layanan, hingga inovasi teknologi daerah.
                </p>
            </div>
        </section>

        <!-- Filters -->
        <section class="bg-white border-b border-ink-100 sticky top-16 z-20">
            <div class="container-page py-4 flex flex-col lg:flex-row gap-3 lg:items-center">
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-ink-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z"/>
                    </svg>
                    <input
                        v-model="q"
                        type="search"
                        placeholder="Cari judul, ringkasan, atau konten..."
                        class="h-11 w-full rounded-xl border-ink-200 bg-ink-50 pl-9 pr-3 text-sm focus:bg-white focus:ring-brand-500 focus:border-brand-500"
                    />
                </div>
                <div class="flex flex-wrap gap-2">
                    <select v-model="kategori" class="h-11 rounded-xl border-ink-200 bg-white text-sm focus:ring-brand-500 focus:border-brand-500">
                        <option value="">Semua Kategori</option>
                        <option v-for="k in kategoris" :key="k.id" :value="k.slug">{{ k.nama }} ({{ k.berita_count }})</option>
                    </select>
                    <select v-model="sort" class="h-11 rounded-xl border-ink-200 bg-white text-sm focus:ring-brand-500 focus:border-brand-500">
                        <option value="terbaru">Terbaru</option>
                        <option value="lama">Terlama</option>
                        <option value="populer">Paling Dibaca</option>
                    </select>
                    <button type="button" class="btn-ghost h-11" @click="reset">Reset</button>
                </div>
            </div>
        </section>

        <!-- Grid -->
        <section class="section">
            <div class="container-page">
                <div class="mb-6 text-sm text-ink-600">
                    Menampilkan <strong>{{ berita.data.length }}</strong> dari <strong>{{ berita.total }}</strong> berita
                </div>

                <div v-if="berita.data.length" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <NewsCard v-for="b in berita.data" :key="b.id" :berita="b"/>
                </div>

                <div v-else class="text-center py-20">
                    <div class="h-20 w-20 mx-auto rounded-full bg-ink-100 grid place-items-center">
                        <svg class="h-10 w-10 text-ink-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.17 9.17a4 4 0 015.66 0M12 21a9 9 0 110-18 9 9 0 010 18z"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 font-display font-bold text-lg text-ink-900">Tidak ada berita yang cocok</h3>
                    <p class="text-sm text-ink-500 mt-1">Coba ubah kata kunci atau reset filter.</p>
                </div>

                <!-- Pagination -->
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
