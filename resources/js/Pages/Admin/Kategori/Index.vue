<script setup>
import { router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
    kategoris: { type: Array, default: () => [] },
});

const modalOpen = ref(false);
const editing = ref(null);

const form = useForm({
    nama: '',
    deskripsi: '',
    warna: '#1d4ed8',
    icon: '',
});

function openCreate() {
    editing.value = null;
    form.reset();
    form.warna = '#1d4ed8';
    modalOpen.value = true;
}

function openEdit(k) {
    editing.value = k;
    form.nama = k.nama;
    form.deskripsi = k.deskripsi || '';
    form.warna = k.warna;
    form.icon = k.icon || '';
    modalOpen.value = true;
}

function submit() {
    if (editing.value) {
        form.put(`/admin/kategori/${editing.value.id}`, {
            preserveScroll: true,
            onSuccess: () => (modalOpen.value = false),
        });
    } else {
        form.post('/admin/kategori', {
            preserveScroll: true,
            onSuccess: () => (modalOpen.value = false),
        });
    }
}

const confirmDelete = ref(null);
function doDelete() {
    if (!confirmDelete.value) return;
    router.delete(`/admin/kategori/${confirmDelete.value.id}`, {
        preserveScroll: true,
        onFinish: () => (confirmDelete.value = null),
    });
}
</script>

<template>
    <AdminLayout title="Kategori">
        <div class="flex items-center justify-between mb-6">
            <p class="text-sm text-ink-600">Kelola kategori publikasi berita.</p>
            <button class="btn-primary" @click="openCreate">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Kategori
            </button>
        </div>

        <div class="card overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-ink-50 text-left text-xs uppercase tracking-wider text-ink-500">
                    <tr>
                        <th class="px-5 py-3">Nama</th>
                        <th class="px-5 py-3 hidden md:table-cell">Deskripsi</th>
                        <th class="px-5 py-3">Berita</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    <tr v-for="k in kategoris" :key="k.id" class="hover:bg-ink-50/50">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="h-8 w-8 rounded-lg" :style="{ background: k.warna }"></span>
                                <div>
                                    <div class="font-semibold text-ink-900">{{ k.nama }}</div>
                                    <div class="text-xs text-ink-500">/{{ k.slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 hidden md:table-cell text-ink-600 max-w-md">
                            <p class="line-clamp-2">{{ k.deskripsi || '-' }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <span class="chip-ink">{{ k.berita_count }} berita</span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-end gap-1">
                                <button class="p-2 rounded hover:bg-ink-100 text-brand-600" @click="openEdit(k)" title="Edit">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.41-9.41a2 2 0 112.83 2.83L11.83 15H9v-2.83l8.59-8.58z"/>
                                    </svg>
                                </button>
                                <button class="p-2 rounded hover:bg-red-50 text-red-600" @click="confirmDelete = k" title="Hapus">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!kategoris.length">
                        <td colspan="4" class="px-5 py-12 text-center text-ink-500">Belum ada kategori.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Modal Form -->
        <transition enter-active-class="transition ease-out duration-150" enter-from-class="opacity-0" enter-to-class="opacity-100"
                    leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
            <div v-if="modalOpen" class="fixed inset-0 z-50 bg-black/50 grid place-items-center p-4" @click.self="modalOpen = false">
                <form @submit.prevent="submit" class="bg-white rounded-2xl shadow-glow max-w-lg w-full p-6 space-y-4">
                    <h3 class="font-display font-bold text-xl text-ink-900">
                        {{ editing ? 'Edit Kategori' : 'Tambah Kategori' }}
                    </h3>

                    <div>
                        <label class="block text-sm font-semibold text-ink-700 mb-1.5">Nama *</label>
                        <input v-model="form.nama" type="text" required
                               class="h-11 w-full rounded-xl border-ink-200 focus:ring-brand-500 focus:border-brand-500"/>
                        <p v-if="form.errors.nama" class="text-xs text-red-600 mt-1">{{ form.errors.nama }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-ink-700 mb-1.5">Deskripsi</label>
                        <textarea v-model="form.deskripsi" rows="2" maxlength="255"
                                  class="w-full rounded-xl border-ink-200 focus:ring-brand-500 focus:border-brand-500"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-semibold text-ink-700 mb-1.5">Warna *</label>
                            <div class="flex items-center gap-2">
                                <input v-model="form.warna" type="color" class="h-11 w-14 rounded border-ink-200 cursor-pointer"/>
                                <input v-model="form.warna" type="text" class="h-11 flex-1 rounded-xl border-ink-200 text-sm font-mono"/>
                            </div>
                            <p v-if="form.errors.warna" class="text-xs text-red-600 mt-1">{{ form.errors.warna }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-ink-700 mb-1.5">Icon (opsional)</label>
                            <input v-model="form.icon" type="text" placeholder="building"
                                   class="h-11 w-full rounded-xl border-ink-200 text-sm focus:ring-brand-500 focus:border-brand-500"/>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" class="btn-ghost" @click="modalOpen = false">Batal</button>
                        <button type="submit" class="btn-primary" :disabled="form.processing">
                            {{ editing ? 'Simpan Perubahan' : 'Tambah' }}
                        </button>
                    </div>
                </form>
            </div>
        </transition>

        <!-- Confirm delete -->
        <div v-if="confirmDelete" class="fixed inset-0 z-50 bg-black/50 grid place-items-center p-4" @click.self="confirmDelete = null">
            <div class="bg-white rounded-2xl shadow-glow max-w-md w-full p-6">
                <h3 class="font-display font-bold text-lg text-ink-900">Hapus kategori?</h3>
                <p class="mt-1 text-sm text-ink-600">Kategori <strong>"{{ confirmDelete.nama }}"</strong> akan dihapus.</p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" class="btn-ghost" @click="confirmDelete = null">Batal</button>
                    <button type="button" class="btn bg-red-600 text-white hover:bg-red-700" @click="doDelete">Hapus</button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
