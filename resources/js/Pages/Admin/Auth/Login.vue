<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const showPassword = ref(false);

function submit() {
    form.post('/admin/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <Head title="Login Admin" />

    <div class="min-h-screen bg-ink-50 grid lg:grid-cols-2">
        <!-- Left branding -->
        <div class="relative hidden lg:flex items-center justify-center bg-brand-900 text-white p-12 overflow-hidden">
            <div class="absolute inset-0 bg-hero-mesh opacity-40"></div>
            <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(15,23,42,0.1),rgba(15,23,42,0.7))]"></div>
            <div class="relative max-w-md">
                <div class="h-14 w-14 rounded-2xl bg-white/10 grid place-items-center text-white ring-1 ring-white/20">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M4 4h3v16H4zM9 4h11v3H9zM9 10h8v3H9zM9 16h11v3H9z"/>
                    </svg>
                </div>
                <h1 class="mt-8 font-display text-4xl font-extrabold leading-tight">
                    Kelola publikasi Diskominfo dengan
                    <span class="bg-gradient-to-r from-accent-400 to-accent-500 bg-clip-text text-transparent">mudah & aman</span>
                </h1>
                <p class="mt-4 text-ink-200">
                    Panel admin untuk redaksi dan pengelola konten. Atur berita, kategori, tag, dan pengguna dalam satu tempat.
                </p>
                <ul class="mt-8 space-y-3 text-sm">
                    <li class="flex items-start gap-2">
                        <svg class="h-5 w-5 text-accent-400 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Role admin & editor dengan hak akses terpisah</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="h-5 w-5 text-accent-400 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Editor kaya dengan format lengkap & upload gambar</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="h-5 w-5 text-accent-400 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Dashboard statistik real-time</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Right form -->
        <div class="flex items-center justify-center p-6 lg:p-12">
            <div class="w-full max-w-md">
                <div class="lg:hidden flex items-center gap-3 mb-8">
                    <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-brand-600 to-brand-800 grid place-items-center text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M4 4h3v16H4zM9 4h11v3H9zM9 10h8v3H9zM9 16h11v3H9z"/>
                        </svg>
                    </div>
                    <div class="font-display font-bold text-ink-900">Portal Diskominfo</div>
                </div>

                <h2 class="font-display text-3xl font-extrabold text-ink-900">Masuk ke Admin</h2>
                <p class="mt-2 text-ink-600">Gunakan kredensial redaksi Anda untuk login.</p>

                <form @submit.prevent="submit" class="mt-8 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-ink-700 mb-1.5">Email</label>
                        <input v-model="form.email" type="email" required autofocus autocomplete="email"
                               placeholder="nama@diskominfo.go.id"
                               class="h-12 w-full rounded-xl border-ink-200 focus:ring-brand-500 focus:border-brand-500" />
                        <p v-if="form.errors.email" class="text-xs text-red-600 mt-1">{{ form.errors.email }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-ink-700 mb-1.5">Password</label>
                        <div class="relative">
                            <input v-model="form.password" :type="showPassword ? 'text' : 'password'" required autocomplete="current-password"
                                   class="h-12 w-full rounded-xl border-ink-200 pr-11 focus:ring-brand-500 focus:border-brand-500" />
                            <button type="button" @click="showPassword = !showPassword"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 p-2 text-ink-500 hover:text-ink-700">
                                <svg v-if="showPassword" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-5 0-9.27-3.11-11-7.5a11.8 11.8 0 013.04-4.33M9.88 9.88a3 3 0 104.24 4.24M3 3l18 18"/>
                                </svg>
                                <svg v-else class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7S2.5 12 2.5 12z"/>
                                </svg>
                            </button>
                        </div>
                        <p v-if="form.errors.password" class="text-xs text-red-600 mt-1">{{ form.errors.password }}</p>
                    </div>

                    <label class="flex items-center gap-2 text-sm text-ink-700">
                        <input v-model="form.remember" type="checkbox" class="rounded border-ink-300 text-brand-600 focus:ring-brand-500" />
                        Ingat saya di perangkat ini
                    </label>

                    <button type="submit" class="btn-primary w-full h-12 justify-center" :disabled="form.processing">
                        <svg v-if="form.processing" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" stroke-dasharray="60 20" stroke-linecap="round"/>
                        </svg>
                        {{ form.processing ? 'Memproses...' : 'Masuk' }}
                    </button>
                </form>

                <div class="mt-6 rounded-xl bg-brand-50 p-4 text-xs text-brand-800 ring-1 ring-brand-100">
                    <div class="font-semibold mb-1">Akun demo:</div>
                    <div>Admin: <code>admin.utama@diskominfo.go.id</code> / <code>password</code></div>
                    <div>Editor: <code>dewi.anggraini@diskominfo.go.id</code> / <code>password</code></div>
                </div>

                <a href="/" class="mt-6 inline-flex items-center gap-1 text-sm text-ink-500 hover:text-brand-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke beranda
                </a>
            </div>
        </div>
    </div>
</template>
