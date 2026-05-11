<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const kategoris = computed(() => (page.props.global_kategoris || []).slice(0, 6));
const year = new Date().getFullYear();
</script>

<template>
    <footer class="bg-brand-900 text-ink-300 mt-10">
        <!-- Newsletter -->
        <div class="relative overflow-hidden">
            <div class="absolute inset-0 bg-hero-mesh opacity-40 pointer-events-none"></div>
            <div class="container-page relative py-12 lg:py-16">
                <div class="grid lg:grid-cols-2 gap-8 items-center">
                    <div>
                        <h3 class="font-display text-2xl lg:text-3xl font-bold text-white">
                            Berlangganan Kabar Resmi Diskominfo
                        </h3>
                        <p class="mt-2 text-ink-300 max-w-xl">
                            Dapatkan rangkuman berita, pengumuman, dan layanan digital langsung ke email Anda — setiap Jumat.
                        </p>
                    </div>
                    <form class="flex flex-col sm:flex-row gap-3" @submit.prevent>
                        <input
                            type="email"
                            placeholder="nama@email.com"
                            class="flex-1 h-12 rounded-xl border-0 bg-white/10 text-white placeholder:text-ink-400 focus:ring-2 focus:ring-accent-400"
                        />
                        <button type="submit" class="btn-accent h-12 justify-center">Berlangganan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="container-page py-12 grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Brand -->
                <div>
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-white/10 grid place-items-center text-white">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M4 4h3v16H4zM9 4h11v3H9zM9 10h8v3H9zM9 16h11v3H9z"/>
                            </svg>
                        </div>
                        <div class="font-display font-bold text-white leading-tight">
                            Portal Diskominfo
                            <div class="text-xs font-sans font-normal text-ink-400">Komunikasi & Informatika</div>
                        </div>
                    </div>
                    <p class="mt-4 text-sm leading-relaxed">
                        Portal resmi Dinas Komunikasi dan Informatika untuk pelayanan informasi publik, berita, dan transformasi digital daerah.
                    </p>
                </div>

                <!-- Tautan -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2 text-sm">
                        <li><Link href="/berita" class="hover:text-white">Semua Berita</Link></li>
                        <li><Link href="/kategori" class="hover:text-white">Kategori</Link></li>
                        <li><Link href="/layanan" class="hover:text-white">Layanan</Link></li>
                        <li><Link href="/tentang" class="hover:text-white">Tentang Kami</Link></li>
                        <li><Link href="/kontak" class="hover:text-white">Kontak</Link></li>
                    </ul>
                </div>

                <!-- Kategori -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Kategori Populer</h4>
                    <ul class="space-y-2 text-sm">
                        <li v-for="k in kategoris" :key="k.id">
                            <Link :href="`/kategori/${k.slug}`" class="hover:text-white flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full" :style="{ background: k.warna }"></span>
                                {{ k.nama }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- Kontak -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Kantor</h4>
                    <ul class="space-y-3 text-sm">
                        <li class="flex gap-2">
                            <svg class="h-4 w-4 mt-0.5 shrink-0 text-accent-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 11a3 3 0 100-6 3 3 0 000 6z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 8c0 7-7 13-7 13S5 15 5 8a7 7 0 0114 0z"/>
                            </svg>
                            Jl. Diponegoro No. 22, Kota Digital 40123
                        </li>
                        <li class="flex gap-2">
                            <svg class="h-4 w-4 mt-0.5 shrink-0 text-accent-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2.28a2 2 0 011.94 1.52L10 8l-2 1a11 11 0 006 6l1-2 3.48.78A2 2 0 0120 15.72V18a2 2 0 01-2 2h-1C9.82 20 4 14.18 4 7V6a1 1 0 01-1-1z"/>
                            </svg>
                            (021) 1234-5678
                        </li>
                        <li class="flex gap-2">
                            <svg class="h-4 w-4 mt-0.5 shrink-0 text-accent-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            humas@diskominfo.go.id
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="container-page py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                <p>&copy; {{ year }} Dinas Komunikasi dan Informatika. Seluruh hak dilindungi.</p>
                <div class="flex items-center gap-4">
                    <a href="#" class="hover:text-white">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-white">Syarat &amp; Ketentuan</a>
                    <a href="#" class="hover:text-white">PPID</a>
                </div>
            </div>
        </div>
    </footer>
</template>
