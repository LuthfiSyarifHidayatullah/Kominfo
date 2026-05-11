<script setup>
import { Link, router, useForm, usePage } from '@inertiajs/vue3';
import { ref, watch, computed } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { formatRelatif, formatAngka } from '@/utils/route';

const props = defineProps({
    berita:    { type: Object, required: true },
    kategoris: { type: Array,  default: () => [] },
    authors:   { type: Array,  default: () => null },
    filters:   { type: Object, default: () => ({}) },
});

const page = usePage();
const currentUser = computed(() => page.props.auth?.user);
const isAdmin = computed(() => !!currentUser.value?.is_admin);

function canEdit(b) {
    if (isAdmin.value) return true;
    return b.author_id === currentUser.value?.id;
}

const q = ref(props.filters.q || '');
const status = ref(props.filters.status || '');
const kategoriId = ref(props.filters.kategori_id || '');
const authorId = ref(props.filters.author_id || '');

let debounce = null;
watch(q, () => {
    clearTimeout(debounce);
    debounce = setTimeout(apply, 400);
});
watch([status, kategoriId, authorId], apply);

function apply() {
    router.get('/admin/berita', {
        q: q.value || undefined,
        status: status.value || undefined,
        kategori_id: kategoriId.value || undefined,
        author_id: authorId.value || undefined,
    }, { preserveState: true, preserveScroll: true, replace: true });
}

function reset() {
    q.value = '';
    status.value = '';
    kategoriId.value = '';
    authorId.value = '';
    router.get('/admin/berita', {}, { preserveState: false });
}

const confirmDelete = ref(null);

function doDelete() {
    if (!confirmDelete.value) return;
    router.delete(`/admin/berita/${confirmDelete.value.id}`, {
        preserveScroll: true,
        onFinish: () => (confirmDelete.value = null),
    });
}
</script>

<template>
    <AdminLayout title="Berita">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
            <p class="text-sm text-ink-600">
                <template v-if="isAdmin">Kelola semua publikasi berita.</template>
                <template v-else>Daftar berita yang <strong>Anda tulis</strong>. Hubungi admin untuk mengubah berita lain.</template>
            </p>
            <Link href="/admin/berita/create" class="btn-primary">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tulis Berita Baru
            </Link>
        </div>

        <!-- Filters -->
        <div class="card p-4 mb-4 flex flex-col lg:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-ink-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z"/>
                </svg>
                <input v-model="q" type="search" placeholder="Cari judul..."
                       class="h-11 w-full rounded-xl border-ink-200 bg-white pl-9 pr-3 text-sm focus:ring-brand-500 focus:border-brand-500"/>
            </div>
            <select v-model="status" class="h-11 rounded-xl border-ink-200 bg-white text-sm focus:ring-brand-500 focus:border-brand-500">
                <option value="">Semua Status</option>
                <option value="published">Terpublikasi</option>
                <option value="draft">Draft</option>
            </select>
            <select v-model="kategoriId" class="h-11 rounded-xl border-ink-200 bg-white text-sm focus:ring-brand-500 focus:border-brand-500">
                <option value="">Semua Kategori</option>
                <option v-for="k in kategoris" :key="k.id" :value="k.id">{{ k.nama }}</option>
            </select>
            <select v-if="authors" v-model="authorId" class="h-11 rounded-xl border-ink-200 bg-white text-sm focus:ring-brand-500 focus:border-brand-500">
                <option value="">Semua Penulis</option>
                <option v-for="a in authors" :key="a.id" :value="a.id">
                    {{ a.name }} ({{ a.role === 'admin' ? 'A' : 'E' }})
                </option>
            </select>
            <button type="button" class="btn-ghost h-11" @click="reset">Reset</button>
        </div>

        <!-- Table -->
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-ink-50 text-left text-xs uppercase tracking-wider text-ink-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Judul</th>
                            <th class="px-5 py-3 font-semibold hidden md:table-cell">Kategori</th>
                            <th class="px-5 py-3 font-semibold hidden lg:table-cell">Penulis</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold hidden md:table-cell">Dibaca</th>
                            <th class="px-5 py-3 font-semibold hidden lg:table-cell">Diubah</th>
                            <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-100">
                        <tr v-for="b in berita.data" :key="b.id" class="hover:bg-ink-50/50">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <img v-if="b.gambar" :src="b.gambar_url || b.gambar" class="h-10 w-14 rounded-md object-cover shrink-0 ring-1 ring-ink-100" loading="lazy"/>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-ink-900 line-clamp-1">{{ b.judul }}</p>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span v-if="b.is_headline" class="chip-brand text-[10px]">Headline</span>
                                            <span v-if="b.is_breaking" class="chip bg-red-50 text-red-600 ring-1 ring-red-100 text-[10px]">Breaking</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 hidden md:table-cell">
                                <span class="chip" :style="{ background: `${b.kategori?.warna}20`, color: b.kategori?.warna }">
                                    {{ b.kategori?.nama }}
                                </span>
                            </td>
                            <td class="px-5 py-4 hidden lg:table-cell text-ink-700">{{ b.author?.name || '-' }}</td>
                            <td class="px-5 py-4">
                                <span v-if="b.published_at" class="chip bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Publish
                                </span>
                                <span v-else class="chip-ink">Draft</span>
                            </td>
                            <td class="px-5 py-4 hidden md:table-cell text-ink-700">{{ formatAngka(b.dibaca) }}</td>
                            <td class="px-5 py-4 hidden lg:table-cell text-ink-500 text-xs">{{ formatRelatif(b.updated_at) }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-1">
                                    <a :href="`/berita/${b.slug}`" target="_blank" class="p-2 rounded hover:bg-ink-100 text-ink-600" title="Lihat">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7S2.5 12 2.5 12z"/>
                                        </svg>
                                    </a>
                                    <Link v-if="canEdit(b)" :href="`/admin/berita/${b.id}/edit`" class="p-2 rounded hover:bg-ink-100 text-brand-600" title="Edit">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.41-9.41a2 2 0 112.83 2.83L11.83 15H9v-2.83l8.59-8.58z"/>
                                        </svg>
                                    </Link>
                                    <span v-else class="p-2 rounded text-ink-300 cursor-not-allowed" title="Anda bukan penulis berita ini">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m0 0v.01M12 11V7m0-4a9 9 0 110 18 9 9 0 010-18z"/>
                                        </svg>
                                    </span>
                                    <button v-if="canEdit(b)" @click="confirmDelete = b" class="p-2 rounded hover:bg-red-50 text-red-600" title="Hapus">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!berita.data.length">
                            <td colspan="7" class="px-5 py-12 text-center text-ink-500">
                                Tidak ada berita yang cocok.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <nav v-if="berita.last_page > 1" class="mt-6 flex flex-wrap items-center justify-center gap-1">
            <Link v-for="link in berita.links" :key="link.label"
                  :href="link.url || '#'" v-html="link.label" preserve-scroll
                  class="min-w-10 h-10 px-3 rounded-lg text-sm font-semibold inline-flex items-center justify-center transition"
                  :class="[
                      link.active ? 'bg-brand-600 text-white shadow' : 'bg-white text-ink-700 ring-1 ring-ink-200 hover:bg-ink-50',
                      !link.url ? 'opacity-40 pointer-events-none' : ''
                  ]"/>
        </nav>

        <!-- Delete confirm modal -->
        <transition
            enter-active-class="transition ease-out duration-150"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition ease-in duration-100"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div v-if="confirmDelete" class="fixed inset-0 z-50 bg-black/50 grid place-items-center p-4" @click.self="confirmDelete = null">
                <div class="bg-white rounded-2xl shadow-glow max-w-md w-full p-6">
                    <div class="h-12 w-12 rounded-full bg-red-100 text-red-600 grid place-items-center">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 font-display font-bold text-lg text-ink-900">Hapus berita?</h3>
                    <p class="mt-1 text-sm text-ink-600">
                        Berita <strong>"{{ confirmDelete.judul }}"</strong> akan dihapus permanen. Tindakan ini tidak bisa dibatalkan.
                    </p>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" class="btn-ghost" @click="confirmDelete = null">Batal</button>
                        <button type="button"
                                class="btn bg-red-600 text-white hover:bg-red-700"
                                @click="doDelete">
                            Ya, Hapus
                        </button>
                    </div>
                </div>
            </div>
        </transition>
    </AdminLayout>
</template>
