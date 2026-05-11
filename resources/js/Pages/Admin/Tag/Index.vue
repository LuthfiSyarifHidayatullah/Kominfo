<script setup>
import { router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
    tags: { type: Array, default: () => [] },
});

const form = useForm({ nama: '' });
const editingId = ref(null);
const editForm = useForm({ nama: '' });

function submitCreate() {
    form.post('/admin/tag', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}

function startEdit(t) {
    editingId.value = t.id;
    editForm.nama = t.nama;
}

function submitEdit() {
    editForm.put(`/admin/tag/${editingId.value}`, {
        preserveScroll: true,
        onSuccess: () => (editingId.value = null),
    });
}

const confirmDelete = ref(null);
function doDelete() {
    router.delete(`/admin/tag/${confirmDelete.value.id}`, {
        preserveScroll: true,
        onFinish: () => (confirmDelete.value = null),
    });
}
</script>

<template>
    <AdminLayout title="Tag">
        <div class="grid lg:grid-cols-3 gap-6">
            <!-- Form -->
            <div class="card p-5 lg:col-span-1 h-max">
                <h3 class="font-display font-bold text-ink-900">Tambah Tag</h3>
                <form @submit.prevent="submitCreate" class="mt-4 space-y-3">
                    <input v-model="form.nama" type="text" required placeholder="Nama tag..."
                           class="h-11 w-full rounded-xl border-ink-200 focus:ring-brand-500 focus:border-brand-500"/>
                    <p v-if="form.errors.nama" class="text-xs text-red-600">{{ form.errors.nama }}</p>
                    <button type="submit" class="btn-primary w-full justify-center" :disabled="form.processing">Tambah</button>
                </form>
            </div>

            <!-- List -->
            <div class="card lg:col-span-2 overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-ink-50 text-left text-xs uppercase tracking-wider text-ink-500">
                        <tr>
                            <th class="px-5 py-3">Nama</th>
                            <th class="px-5 py-3">Slug</th>
                            <th class="px-5 py-3">Berita</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-100">
                        <tr v-for="t in tags" :key="t.id" class="hover:bg-ink-50/50">
                            <td class="px-5 py-3">
                                <form v-if="editingId === t.id" @submit.prevent="submitEdit" class="flex gap-2">
                                    <input v-model="editForm.nama" type="text" required
                                           class="h-9 rounded-lg border-ink-200 text-sm focus:ring-brand-500"/>
                                    <button type="submit" class="btn-primary h-9 px-3 text-xs">Simpan</button>
                                    <button type="button" class="btn-ghost h-9 px-3 text-xs" @click="editingId = null">Batal</button>
                                </form>
                                <span v-else class="font-semibold text-ink-900">#{{ t.nama }}</span>
                            </td>
                            <td class="px-5 py-3 text-ink-500 text-xs font-mono">{{ t.slug }}</td>
                            <td class="px-5 py-3"><span class="chip-ink">{{ t.berita_count }}</span></td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <button class="p-2 rounded hover:bg-ink-100 text-brand-600" @click="startEdit(t)" title="Edit">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.41-9.41a2 2 0 112.83 2.83L11.83 15H9v-2.83l8.59-8.58z"/>
                                        </svg>
                                    </button>
                                    <button class="p-2 rounded hover:bg-red-50 text-red-600" @click="confirmDelete = t" title="Hapus">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!tags.length">
                            <td colspan="4" class="px-5 py-12 text-center text-ink-500">Belum ada tag.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-if="confirmDelete" class="fixed inset-0 z-50 bg-black/50 grid place-items-center p-4" @click.self="confirmDelete = null">
            <div class="bg-white rounded-2xl shadow-glow max-w-md w-full p-6">
                <h3 class="font-display font-bold text-lg text-ink-900">Hapus tag?</h3>
                <p class="mt-1 text-sm text-ink-600">Tag <strong>"{{ confirmDelete.nama }}"</strong> akan dilepas dari semua berita.</p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" class="btn-ghost" @click="confirmDelete = null">Batal</button>
                    <button type="button" class="btn bg-red-600 text-white hover:bg-red-700" @click="doDelete">Hapus</button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
