<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import RichEditor from '@/Components/RichEditor.vue';

const props = defineProps({
    berita:    { type: Object, default: null },
    kategoris: { type: Array,  default: () => [] },
    tags:      { type: Array,  default: () => [] },
    authors:   { type: Array,  default: () => null },
});

const isEdit = computed(() => !!props.berita);
const canPickAuthor = computed(() => Array.isArray(props.authors) && props.authors.length > 0);

const form = useForm({
    judul:        props.berita?.judul ?? '',
    ringkasan:    props.berita?.ringkasan ?? '',
    konten:       props.berita?.konten ?? '',
    kategori_id:  props.berita?.kategori_id ?? '',
    author_id:    props.berita?.author_id ?? '',
    gambar_file:  null,
    gambar_url:   props.berita?.gambar && props.berita.gambar.startsWith('http') ? props.berita.gambar : '',
    is_headline:  !!props.berita?.is_headline,
    is_breaking:  !!props.berita?.is_breaking,
    published_at: props.berita?.published_at ? props.berita.published_at.substring(0, 16) : '',
    publish_now:  false,
    tag_ids:      props.berita?.tags?.map(t => t.id) ?? [],
    _method:      props.berita ? 'put' : 'post',
});

const imagePreview = ref(props.berita?.gambar_url || props.berita?.gambar || '');
const imageSource = ref(
    props.berita?.gambar && !props.berita.gambar.startsWith('http') ? 'upload' : 'url'
);

function onFile(e) {
    const file = e.target.files?.[0];
    form.gambar_file = file;
    if (file) {
        const reader = new FileReader();
        reader.onload = () => (imagePreview.value = reader.result);
        reader.readAsDataURL(file);
    }
}

function onUrlChange() {
    imagePreview.value = form.gambar_url;
}

function submit() {
    const url = isEdit.value
        ? `/admin/berita/${props.berita.id}`
        : '/admin/berita';
    // Gunakan POST + _method override agar file upload bekerja pada PUT
    form.post(url, {
        forceFormData: true,
        preserveScroll: true,
    });
}

function saveDraft() {
    form.publish_now = false;
    form.published_at = '';
    submit();
}

function publishNow() {
    form.publish_now = true;
    submit();
}

function toggleTag(id) {
    const i = form.tag_ids.indexOf(id);
    if (i === -1) form.tag_ids.push(id);
    else form.tag_ids.splice(i, 1);
}
</script>

<template>
    <AdminLayout :title="isEdit ? 'Edit Berita' : 'Tulis Berita Baru'">
        <div class="mb-4 flex items-center gap-2 text-sm">
            <Link href="/admin/berita" class="text-ink-500 hover:text-brand-600">Berita</Link>
            <span class="text-ink-300">/</span>
            <span class="text-ink-700 font-medium">{{ isEdit ? 'Edit' : 'Baru' }}</span>
        </div>

        <form @submit.prevent="submit" class="grid lg:grid-cols-3 gap-6">
            <!-- Main -->
            <div class="lg:col-span-2 space-y-6">
                <div class="card p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-ink-700 mb-1.5">Judul *</label>
                        <input v-model="form.judul" type="text" required
                               class="h-12 w-full rounded-xl border-ink-200 focus:ring-brand-500 focus:border-brand-500 text-lg"
                               placeholder="Judul berita..."/>
                        <p v-if="form.errors.judul" class="text-xs text-red-600 mt-1">{{ form.errors.judul }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-ink-700 mb-1.5">
                            Ringkasan * <span class="text-ink-400 font-normal">(tampil di kartu berita)</span>
                        </label>
                        <textarea v-model="form.ringkasan" rows="3" required maxlength="500"
                                  class="w-full rounded-xl border-ink-200 focus:ring-brand-500 focus:border-brand-500"
                                  placeholder="Ringkasan singkat, max 500 karakter..."></textarea>
                        <div class="flex justify-between">
                            <p v-if="form.errors.ringkasan" class="text-xs text-red-600 mt-1">{{ form.errors.ringkasan }}</p>
                            <p class="text-xs text-ink-400 mt-1 ml-auto">{{ form.ringkasan.length }}/500</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-ink-700 mb-1.5">Konten *</label>
                        <RichEditor v-model="form.konten" />
                        <p v-if="form.errors.konten" class="text-xs text-red-600 mt-1">{{ form.errors.konten }}</p>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <div class="card p-5 space-y-3">
                    <h3 class="font-display font-bold text-ink-900">Publikasi</h3>

                    <label class="flex items-center gap-2 text-sm text-ink-700">
                        <input type="checkbox" v-model="form.is_headline" class="rounded border-ink-300 text-brand-600 focus:ring-brand-500"/>
                        Jadikan <strong>Headline</strong>
                    </label>
                    <label class="flex items-center gap-2 text-sm text-ink-700">
                        <input type="checkbox" v-model="form.is_breaking" class="rounded border-ink-300 text-brand-600 focus:ring-brand-500"/>
                        Tampilkan sebagai <strong>Breaking News</strong>
                    </label>

                    <div>
                        <label class="block text-sm font-semibold text-ink-700 mb-1.5">Tanggal Publikasi</label>
                        <input v-model="form.published_at" type="datetime-local"
                               class="h-10 w-full rounded-xl border-ink-200 text-sm focus:ring-brand-500 focus:border-brand-500"/>
                        <p class="text-xs text-ink-500 mt-1">Kosongkan untuk menyimpan sebagai <strong>draft</strong>.</p>
                    </div>

                    <div class="flex flex-col gap-2 pt-2">
                        <button type="button" class="btn-primary w-full justify-center" :disabled="form.processing" @click="publishNow">
                            <svg v-if="form.processing" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" stroke-dasharray="60 20" stroke-linecap="round"/>
                            </svg>
                            {{ isEdit ? 'Perbarui & Publikasi' : 'Publikasikan' }}
                        </button>
                        <button type="button" class="btn-secondary w-full justify-center" :disabled="form.processing" @click="saveDraft">
                            Simpan Draft
                        </button>
                    </div>
                </div>

                <div class="card p-5 space-y-3">
                    <h3 class="font-display font-bold text-ink-900">Kategori *</h3>
                    <select v-model="form.kategori_id" required
                            class="h-10 w-full rounded-xl border-ink-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                        <option value="">- Pilih kategori -</option>
                        <option v-for="k in kategoris" :key="k.id" :value="k.id">{{ k.nama }}</option>
                    </select>
                    <p v-if="form.errors.kategori_id" class="text-xs text-red-600">{{ form.errors.kategori_id }}</p>
                </div>

                <div v-if="canPickAuthor" class="card p-5 space-y-3">
                    <h3 class="font-display font-bold text-ink-900">Penulis</h3>
                    <select v-model="form.author_id"
                            class="h-10 w-full rounded-xl border-ink-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                        <option value="">- Saya sendiri -</option>
                        <option v-for="a in authors" :key="a.id" :value="a.id">
                            {{ a.name }} ({{ a.role === 'admin' ? 'Admin' : 'Editor' }})
                        </option>
                    </select>
                    <p class="text-xs text-ink-500">Hanya admin yang bisa menetapkan penulis.</p>
                    <p v-if="form.errors.author_id" class="text-xs text-red-600">{{ form.errors.author_id }}</p>
                </div>

                <div class="card p-5 space-y-3">
                    <h3 class="font-display font-bold text-ink-900">Gambar Utama</h3>

                    <div v-if="imagePreview" class="relative rounded-xl overflow-hidden ring-1 ring-ink-200 aspect-[16/10]">
                        <img :src="imagePreview" class="absolute inset-0 h-full w-full object-cover"/>
                    </div>

                    <div class="flex gap-2 text-sm">
                        <button type="button" @click="imageSource = 'upload'"
                                class="flex-1 py-2 rounded-lg font-semibold transition"
                                :class="imageSource === 'upload' ? 'bg-brand-600 text-white' : 'bg-ink-100 text-ink-700'">
                            Upload
                        </button>
                        <button type="button" @click="imageSource = 'url'"
                                class="flex-1 py-2 rounded-lg font-semibold transition"
                                :class="imageSource === 'url' ? 'bg-brand-600 text-white' : 'bg-ink-100 text-ink-700'">
                            URL
                        </button>
                    </div>

                    <input v-if="imageSource === 'upload'" type="file" accept="image/*" @change="onFile"
                           class="block w-full text-sm text-ink-700 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 file:font-semibold file:px-3 file:py-2 hover:file:bg-brand-100"/>
                    <input v-else v-model="form.gambar_url" @input="onUrlChange" type="url"
                           placeholder="https://..."
                           class="h-10 w-full rounded-xl border-ink-200 text-sm focus:ring-brand-500 focus:border-brand-500"/>

                    <p v-if="form.errors.gambar_file" class="text-xs text-red-600">{{ form.errors.gambar_file }}</p>
                    <p v-if="form.errors.gambar_url" class="text-xs text-red-600">{{ form.errors.gambar_url }}</p>
                </div>

                <div class="card p-5 space-y-3">
                    <h3 class="font-display font-bold text-ink-900">Tags</h3>
                    <div class="flex flex-wrap gap-1.5">
                        <button v-for="t in tags" :key="t.id" type="button"
                                @click="toggleTag(t.id)"
                                class="chip transition"
                                :class="form.tag_ids.includes(t.id)
                                    ? 'bg-brand-600 text-white'
                                    : 'bg-white ring-1 ring-ink-200 text-ink-700 hover:ring-brand-300'">
                            {{ t.nama }}
                        </button>
                    </div>
                    <p v-if="!tags.length" class="text-xs text-ink-500">Belum ada tag. Buat di menu Tag.</p>
                </div>
            </div>
        </form>
    </AdminLayout>
</template>
