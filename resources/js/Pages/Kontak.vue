<script setup>
import { useForm } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

defineProps({
    kantor: { type: Object, default: () => ({}) },
    sosmed: { type: Array,  default: () => [] },
});

const form = useForm({
    nama: '',
    email: '',
    subjek: '',
    pesan: '',
});

function submit() {
    form.post('/kontak', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}
</script>

<template>
    <PublicLayout title="Kontak" description="Hubungi Diskominfo untuk informasi, kerjasama, atau pengaduan.">
        <section class="bg-gradient-to-br from-brand-800 via-brand-700 to-brand-900 text-white relative overflow-hidden">
            <div class="absolute inset-0 bg-hero-mesh opacity-40 pointer-events-none"></div>
            <div class="relative container-page py-14 lg:py-20">
                <span class="section-eyebrow text-accent-400">Hubungi Kami</span>
                <h1 class="mt-2 font-display text-3xl md:text-4xl lg:text-5xl font-extrabold">Mari Terhubung</h1>
                <p class="mt-3 text-ink-200 max-w-2xl">
                    Kami siap mendengar pertanyaan, masukan, maupun usulan kerjasama Anda.
                </p>
            </div>
        </section>

        <section class="section">
            <div class="container-page grid lg:grid-cols-5 gap-10">
                <!-- Info -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="card p-6">
                        <h3 class="font-display font-bold text-lg text-ink-900">Kantor Utama</h3>
                        <ul class="mt-4 space-y-4 text-sm text-ink-700">
                            <li class="flex gap-3">
                                <div class="h-10 w-10 rounded-xl bg-brand-50 text-brand-600 grid place-items-center shrink-0">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 11a3 3 0 100-6 3 3 0 000 6z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 8c0 7-7 13-7 13S5 15 5 8a7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-semibold text-ink-900">Alamat</div>
                                    <p>{{ kantor.alamat }}</p>
                                </div>
                            </li>
                            <li class="flex gap-3">
                                <div class="h-10 w-10 rounded-xl bg-brand-50 text-brand-600 grid place-items-center shrink-0">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2.28a2 2 0 011.94 1.52L10 8l-2 1a11 11 0 006 6l1-2 3.48.78A2 2 0 0120 15.72V18a2 2 0 01-2 2h-1C9.82 20 4 14.18 4 7V6a1 1 0 01-1-1z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-semibold text-ink-900">Telepon</div>
                                    <p>{{ kantor.telepon }}</p>
                                    <p class="text-xs text-ink-500">Fax: {{ kantor.fax }}</p>
                                </div>
                            </li>
                            <li class="flex gap-3">
                                <div class="h-10 w-10 rounded-xl bg-brand-50 text-brand-600 grid place-items-center shrink-0">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-semibold text-ink-900">Email</div>
                                    <a :href="`mailto:${kantor.email}`" class="text-brand-600 hover:underline">{{ kantor.email }}</a>
                                </div>
                            </li>
                            <li class="flex gap-3">
                                <div class="h-10 w-10 rounded-xl bg-brand-50 text-brand-600 grid place-items-center shrink-0">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-semibold text-ink-900">Jam Layanan</div>
                                    <p>{{ kantor.jam }}</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="card p-6">
                        <h3 class="font-display font-bold text-lg text-ink-900">Media Sosial</h3>
                        <div class="mt-4 grid grid-cols-2 gap-3">
                            <a v-for="s in sosmed" :key="s.nama" :href="s.url" target="_blank" rel="noopener"
                               class="flex items-center gap-3 rounded-xl bg-ink-50 hover:bg-brand-50 hover:text-brand-700 px-3 py-2 transition">
                                <div class="h-8 w-8 rounded-lg bg-white ring-1 ring-ink-200 grid place-items-center text-ink-600">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2C6.5 2 2 6.5 2 12c0 4.4 2.9 8.2 6.8 9.5.5.1.7-.2.7-.5v-1.7c-2.8.6-3.4-1.2-3.4-1.2-.5-1.2-1.1-1.5-1.1-1.5-.9-.6.1-.6.1-.6 1 .1 1.5 1 1.5 1 .9 1.5 2.3 1.1 2.9.8.1-.6.3-1.1.6-1.4-2.2-.3-4.6-1.1-4.6-5 0-1.1.4-2 1-2.7-.1-.3-.4-1.3.1-2.7 0 0 .8-.3 2.8 1 .8-.2 1.7-.3 2.6-.3.9 0 1.8.1 2.6.3 2-1.3 2.8-1 2.8-1 .6 1.4.2 2.4.1 2.7.6.7 1 1.6 1 2.7 0 3.9-2.4 4.7-4.6 5 .4.3.7.9.7 1.8v2.6c0 .3.2.6.7.5C19.1 20.2 22 16.4 22 12c0-5.5-4.5-10-10-10z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold text-ink-900 truncate">{{ s.nama }}</div>
                                    <div class="text-xs text-ink-500 truncate">{{ s.handle }}</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <div class="lg:col-span-3">
                    <div class="card p-6 lg:p-8">
                        <h3 class="font-display font-bold text-2xl text-ink-900">Kirim Pesan</h3>
                        <p class="text-sm text-ink-600 mt-1">Tim kami merespons dalam 1x24 jam kerja.</p>

                        <form @submit.prevent="submit" class="mt-6 grid sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-1">
                                <label class="block text-sm font-semibold text-ink-700 mb-1.5">Nama Lengkap</label>
                                <input v-model="form.nama" type="text" required
                                    class="h-11 w-full rounded-xl border-ink-200 focus:ring-brand-500 focus:border-brand-500"
                                    placeholder="Nama Anda"
                                />
                                <p v-if="form.errors.nama" class="text-xs text-red-600 mt-1">{{ form.errors.nama }}</p>
                            </div>
                            <div class="sm:col-span-1">
                                <label class="block text-sm font-semibold text-ink-700 mb-1.5">Email</label>
                                <input v-model="form.email" type="email" required
                                    class="h-11 w-full rounded-xl border-ink-200 focus:ring-brand-500 focus:border-brand-500"
                                    placeholder="nama@email.com"
                                />
                                <p v-if="form.errors.email" class="text-xs text-red-600 mt-1">{{ form.errors.email }}</p>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-semibold text-ink-700 mb-1.5">Subjek</label>
                                <input v-model="form.subjek" type="text" required
                                    class="h-11 w-full rounded-xl border-ink-200 focus:ring-brand-500 focus:border-brand-500"
                                    placeholder="Topik pesan Anda"
                                />
                                <p v-if="form.errors.subjek" class="text-xs text-red-600 mt-1">{{ form.errors.subjek }}</p>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-semibold text-ink-700 mb-1.5">Pesan</label>
                                <textarea v-model="form.pesan" rows="5" required
                                    class="w-full rounded-xl border-ink-200 focus:ring-brand-500 focus:border-brand-500"
                                    placeholder="Tuliskan pesan Anda..."
                                ></textarea>
                                <p v-if="form.errors.pesan" class="text-xs text-red-600 mt-1">{{ form.errors.pesan }}</p>
                            </div>
                            <div class="sm:col-span-2 flex items-center justify-between">
                                <p class="text-xs text-ink-500">Dengan mengirim, Anda menyetujui kebijakan privasi kami.</p>
                                <button type="submit" class="btn-primary" :disabled="form.processing">
                                    <svg v-if="form.processing" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v4m0 8v4m8-8h-4m-8 0H4"/>
                                    </svg>
                                    {{ form.processing ? 'Mengirim...' : 'Kirim Pesan' }}
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="mt-6 card overflow-hidden">
                        <iframe
                            title="Peta Lokasi"
                            src="https://www.openstreetmap.org/export/embed.html?bbox=106.82,-6.21,106.84,-6.19&amp;layer=mapnik"
                            class="w-full h-[320px] border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
