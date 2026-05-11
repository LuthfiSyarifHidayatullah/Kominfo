<script setup>
import { router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
    users: { type: Array, default: () => [] },
});

const page = usePage();
const currentUser = computed(() => page.props.auth?.user);

const modalOpen = ref(false);
const editing = ref(null);

const form = useForm({
    name: '',
    email: '',
    jabatan: '',
    role: 'editor',
    password: '',
});

function openCreate() {
    editing.value = null;
    form.reset();
    form.role = 'editor';
    modalOpen.value = true;
}

function openEdit(u) {
    editing.value = u;
    form.name = u.name;
    form.email = u.email;
    form.jabatan = u.jabatan || '';
    form.role = u.role;
    form.password = '';
    modalOpen.value = true;
}

function submit() {
    const url = editing.value ? `/admin/user/${editing.value.id}` : '/admin/user';
    const method = editing.value ? 'put' : 'post';
    form[method](url, {
        preserveScroll: true,
        onSuccess: () => (modalOpen.value = false),
    });
}

const confirmDelete = ref(null);
function doDelete() {
    router.delete(`/admin/user/${confirmDelete.value.id}`, {
        preserveScroll: true,
        onFinish: () => (confirmDelete.value = null),
    });
}
</script>

<template>
    <AdminLayout title="Pengguna">
        <div class="flex items-center justify-between mb-6">
            <p class="text-sm text-ink-600">Kelola akun redaksi dan administrator.</p>
            <button class="btn-primary" @click="openCreate">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Pengguna
            </button>
        </div>

        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-ink-50 text-left text-xs uppercase tracking-wider text-ink-500">
                        <tr>
                            <th class="px-5 py-3">Nama</th>
                            <th class="px-5 py-3 hidden md:table-cell">Email</th>
                            <th class="px-5 py-3 hidden lg:table-cell">Jabatan</th>
                            <th class="px-5 py-3">Role</th>
                            <th class="px-5 py-3 hidden md:table-cell">Berita</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-100">
                        <tr v-for="u in users" :key="u.id" class="hover:bg-ink-50/50">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <img v-if="u.avatar" :src="u.avatar" class="h-9 w-9 rounded-full ring-1 ring-ink-200"/>
                                    <div v-else class="h-9 w-9 rounded-full bg-brand-100 text-brand-700 grid place-items-center font-semibold">
                                        {{ u.name.charAt(0) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-ink-900">{{ u.name }}</div>
                                        <div v-if="u.id === currentUser?.id" class="text-xs text-brand-600 font-semibold">Anda</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3 hidden md:table-cell text-ink-700">{{ u.email }}</td>
                            <td class="px-5 py-3 hidden lg:table-cell text-ink-600 text-xs">{{ u.jabatan || '-' }}</td>
                            <td class="px-5 py-3">
                                <span class="chip" :class="u.role === 'admin'
                                    ? 'bg-brand-50 text-brand-700 ring-1 ring-brand-100'
                                    : 'bg-accent-50 text-accent-600 ring-1 ring-accent-100'">
                                    {{ u.role === 'admin' ? 'Admin' : 'Editor' }}
                                </span>
                            </td>
                            <td class="px-5 py-3 hidden md:table-cell text-ink-700">{{ u.berita_count }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <button class="p-2 rounded hover:bg-ink-100 text-brand-600" @click="openEdit(u)" title="Edit">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.41-9.41a2 2 0 112.83 2.83L11.83 15H9v-2.83l8.59-8.58z"/>
                                        </svg>
                                    </button>
                                    <button v-if="u.id !== currentUser?.id" class="p-2 rounded hover:bg-red-50 text-red-600" @click="confirmDelete = u" title="Hapus">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!users.length">
                            <td colspan="6" class="px-5 py-12 text-center text-ink-500">Belum ada pengguna.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal form -->
        <transition enter-active-class="transition ease-out duration-150" enter-from-class="opacity-0" enter-to-class="opacity-100"
                    leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
            <div v-if="modalOpen" class="fixed inset-0 z-50 bg-black/50 grid place-items-center p-4" @click.self="modalOpen = false">
                <form @submit.prevent="submit" class="bg-white rounded-2xl shadow-glow max-w-lg w-full p-6 space-y-4">
                    <h3 class="font-display font-bold text-xl text-ink-900">
                        {{ editing ? 'Edit Pengguna' : 'Tambah Pengguna' }}
                    </h3>

                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-semibold text-ink-700 mb-1.5">Nama *</label>
                            <input v-model="form.name" type="text" required class="h-11 w-full rounded-xl border-ink-200 focus:ring-brand-500 focus:border-brand-500"/>
                            <p v-if="form.errors.name" class="text-xs text-red-600 mt-1">{{ form.errors.name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-ink-700 mb-1.5">Email *</label>
                            <input v-model="form.email" type="email" required class="h-11 w-full rounded-xl border-ink-200 focus:ring-brand-500 focus:border-brand-500"/>
                            <p v-if="form.errors.email" class="text-xs text-red-600 mt-1">{{ form.errors.email }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-ink-700 mb-1.5">Jabatan</label>
                        <input v-model="form.jabatan" type="text" class="h-11 w-full rounded-xl border-ink-200 focus:ring-brand-500 focus:border-brand-500"/>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-ink-700 mb-1.5">Role *</label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="flex items-center gap-2 p-3 rounded-xl ring-1 cursor-pointer transition"
                                   :class="form.role === 'admin' ? 'ring-brand-500 bg-brand-50' : 'ring-ink-200 hover:ring-brand-200'">
                                <input type="radio" v-model="form.role" value="admin" class="text-brand-600"/>
                                <div>
                                    <div class="font-semibold text-sm">Admin</div>
                                    <div class="text-xs text-ink-500">Akses penuh</div>
                                </div>
                            </label>
                            <label class="flex items-center gap-2 p-3 rounded-xl ring-1 cursor-pointer transition"
                                   :class="form.role === 'editor' ? 'ring-brand-500 bg-brand-50' : 'ring-ink-200 hover:ring-brand-200'">
                                <input type="radio" v-model="form.role" value="editor" class="text-brand-600"/>
                                <div>
                                    <div class="font-semibold text-sm">Editor</div>
                                    <div class="text-xs text-ink-500">CRUD berita sendiri</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-ink-700 mb-1.5">
                            Password {{ editing ? '(kosongkan jika tidak diubah)' : '*' }}
                        </label>
                        <input v-model="form.password" type="password" :required="!editing" autocomplete="new-password"
                               class="h-11 w-full rounded-xl border-ink-200 focus:ring-brand-500 focus:border-brand-500"/>
                        <p v-if="form.errors.password" class="text-xs text-red-600 mt-1">{{ form.errors.password }}</p>
                        <p class="text-xs text-ink-500 mt-1">Minimal 8 karakter.</p>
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

        <div v-if="confirmDelete" class="fixed inset-0 z-50 bg-black/50 grid place-items-center p-4" @click.self="confirmDelete = null">
            <div class="bg-white rounded-2xl shadow-glow max-w-md w-full p-6">
                <h3 class="font-display font-bold text-lg text-ink-900">Hapus pengguna?</h3>
                <p class="mt-1 text-sm text-ink-600">
                    Akun <strong>"{{ confirmDelete.name }}"</strong> akan dihapus permanen. Berita yang dibuat tetap ada tapi tanpa author.
                </p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" class="btn-ghost" @click="confirmDelete = null">Batal</button>
                    <button type="button" class="btn bg-red-600 text-white hover:bg-red-700" @click="doDelete">Hapus</button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
