<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref, onMounted, onBeforeUnmount } from 'vue';

const page = usePage();
const nav = computed(() => page.props.navigation || []);
const appName = computed(() => page.props.app?.name || 'Portal Diskominfo');
const authUser = computed(() => page.props.auth?.user);

const open = ref(false);
const scrolled = ref(false);
const search = ref('');

const onScroll = () => { scrolled.value = window.scrollY > 8; };
onMounted(() => window.addEventListener('scroll', onScroll, { passive: true }));
onBeforeUnmount(() => window.removeEventListener('scroll', onScroll));

function submitSearch() {
    const q = search.value.trim();
    if (!q) return;
    window.location.href = `/berita?q=${encodeURIComponent(q)}`;
}

function isActive(route) {
    const current = page.url.split('?')[0];
    const hrefs = {
        'home': '/',
        'berita.index': '/berita',
        'kategori.index': '/kategori',
        'layanan': '/layanan',
        'tentang': '/tentang',
        'kontak': '/kontak',
    };
    const href = hrefs[route];
    if (href === '/') return current === '/';
    return current.startsWith(href);
}
</script>

<template>
    <header
        class="sticky top-0 z-40 transition-all"
        :class="scrolled ? 'bg-white/90 backdrop-blur shadow-soft' : 'bg-white'"
    >
        <div class="container-page flex h-16 items-center justify-between gap-4">
            <!-- Logo -->
            <Link href="/" class="flex items-center gap-3 shrink-0">
                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-brand-600 to-brand-800 grid place-items-center text-white shadow-glow">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M4 4h3v16H4zM9 4h11v3H9zM9 10h8v3H9zM9 16h11v3H9z"/>
                    </svg>
                </div>
                <div class="leading-tight">
                    <div class="text-sm font-display font-bold text-ink-900">{{ appName }}</div>
                    <div class="text-[11px] text-ink-500 hidden sm:block">Dinas Komunikasi dan Informatika</div>
                </div>
            </Link>

            <!-- Desktop Nav -->
            <nav class="hidden lg:flex items-center gap-1">
                <Link
                    v-for="item in nav"
                    :key="item.route"
                    :href="item.href"
                    class="px-3 py-2 rounded-lg text-sm font-semibold transition"
                    :class="isActive(item.route)
                        ? 'text-brand-700 bg-brand-50'
                        : 'text-ink-700 hover:text-brand-700 hover:bg-ink-100'"
                >
                    {{ item.label }}
                </Link>
            </nav>

            <!-- Search + CTA -->
            <div class="hidden md:flex items-center gap-2">
                <form @submit.prevent="submitSearch" class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-ink-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z"/>
                    </svg>
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Cari berita..."
                        class="h-10 w-56 lg:w-64 rounded-xl border-ink-200 bg-ink-50 pl-9 pr-3 text-sm focus:bg-white focus:ring-brand-500 focus:border-brand-500"
                    />
                </form>
                <Link v-if="authUser" href="/admin" class="btn-primary h-10">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10"/>
                    </svg>
                    Admin Panel
                </Link>
                <Link v-else href="/admin/login" class="btn-primary h-10">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Login
                </Link>
            </div>

            <!-- Mobile trigger -->
            <button
                type="button"
                class="lg:hidden p-2 rounded-lg text-ink-700 hover:bg-ink-100"
                @click="open = !open"
                aria-label="Menu"
            >
                <svg v-if="!open" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg v-else class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </button>
        </div>

        <!-- Mobile menu -->
        <transition
            enter-active-class="transition ease-out duration-150"
            enter-from-class="opacity-0 -translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-100"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div v-if="open" class="lg:hidden border-t border-ink-100 bg-white">
                <div class="container-page py-4 space-y-1">
                    <form @submit.prevent="submitSearch" class="relative mb-3">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-ink-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z"/>
                        </svg>
                        <input
                            v-model="search"
                            type="search"
                            placeholder="Cari berita..."
                            class="h-11 w-full rounded-xl border-ink-200 bg-ink-50 pl-9 pr-3 text-sm focus:bg-white focus:ring-brand-500 focus:border-brand-500"
                        />
                    </form>
                    <Link
                        v-for="item in nav"
                        :key="item.route"
                        :href="item.href"
                        class="block px-3 py-3 rounded-lg text-sm font-semibold"
                        :class="isActive(item.route)
                            ? 'text-brand-700 bg-brand-50'
                            : 'text-ink-700 hover:bg-ink-100'"
                        @click="open = false"
                    >
                        {{ item.label }}
                    </Link>
                </div>
            </div>
        </transition>
    </header>
</template>
