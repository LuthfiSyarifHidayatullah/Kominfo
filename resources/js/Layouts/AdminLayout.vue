<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import FlashMessage from '@/Components/FlashMessage.vue';

defineProps({
    title: { type: String, default: 'Admin' },
});

const page = usePage();
const user = computed(() => page.props.auth?.user);
const isAdmin = computed(() => user.value?.is_admin);

const sidebarOpen = ref(false);
const userMenuOpen = ref(false);

function logout() {
    userMenuOpen.value = false;
    router.post('/admin/logout', {}, {
        onFinish: () => {
            // Fallback: jika session sudah invalid, force reload
            if (window.location.pathname.startsWith('/admin') &&
                !window.location.pathname.startsWith('/admin/login')) {
                window.location.href = '/admin/login';
            }
        },
    });
}

function isActive(path, exact = false) {
    const current = page.url.split('?')[0];
    return exact ? current === path : current.startsWith(path);
}

const menu = computed(() => {
    const items = [
        { label: 'Dashboard', href: '/admin',          icon: 'home',      match: '/admin', exact: true, roles: ['admin', 'editor'] },
        { label: 'Berita',    href: '/admin/berita',   icon: 'newspaper', match: '/admin/berita', roles: ['admin', 'editor'] },
        { label: 'Kategori',  href: '/admin/kategori', icon: 'folder',    match: '/admin/kategori', roles: ['admin'] },
        { label: 'Tag',       href: '/admin/tag',      icon: 'tag',       match: '/admin/tag', roles: ['admin'] },
        { label: 'Pengguna',  href: '/admin/user',     icon: 'users',     match: '/admin/user', roles: ['admin'] },
    ];
    return items.filter(i => i.roles.includes(user.value?.role));
});

const icons = {
    home:      'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10',
    newspaper: 'M4 6h16M4 10h16M4 14h10M4 18h10',
    folder:    'M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z',
    tag:       'M7 7h.01M7 3h5a2 2 0 011.41.59l7 7a2 2 0 010 2.82l-7 7a2 2 0 01-2.82 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z',
    users:     'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 014-4h1m4-4a4 4 0 10-8 0 4 4 0 008 0zm6-2a3 3 0 11-6 0 3 3 0 016 0z',
    logout:    'M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1',
    menu:      'M4 6h16M4 12h16M4 18h16',
    close:     'M6 6l12 12M18 6L6 18',
    external:  'M14 5l7 7m0 0l-7 7m7-7H3',
};
</script>

<template>
    <Head :title="title" />

    <div class="min-h-screen bg-ink-50">
        <!-- Sidebar (desktop) -->
        <aside class="fixed inset-y-0 left-0 z-30 hidden lg:flex lg:flex-col w-64 bg-brand-900 text-ink-200">
            <div class="h-16 px-6 flex items-center gap-3 border-b border-white/10">
                <div class="h-9 w-9 rounded-lg bg-gradient-to-br from-brand-500 to-brand-700 grid place-items-center text-white shadow-glow">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M4 4h3v16H4zM9 4h11v3H9zM9 10h8v3H9zM9 16h11v3H9z"/>
                    </svg>
                </div>
                <div class="font-display font-bold text-white">Admin Panel</div>
            </div>

            <nav class="flex-1 p-3 space-y-1 overflow-y-auto">
                <Link v-for="item in menu" :key="item.href" :href="item.href"
                      class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition"
                      :class="isActive(item.match, item.exact)
                          ? 'bg-white/10 text-white'
                          : 'text-ink-300 hover:bg-white/5 hover:text-white'">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" :d="icons[item.icon]"/>
                    </svg>
                    {{ item.label }}
                </Link>
            </nav>

            <div class="p-3 border-t border-white/10">
                <a href="/" target="_blank"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-ink-300 hover:text-white hover:bg-white/5 transition">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" :d="icons.external"/>
                    </svg>
                    Lihat situs publik
                </a>
            </div>
        </aside>

        <!-- Sidebar mobile drawer -->
        <transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div v-if="sidebarOpen" class="fixed inset-0 z-40 bg-black/50 lg:hidden" @click="sidebarOpen = false"></div>
        </transition>
        <transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="-translate-x-full"
            enter-to-class="translate-x-0"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="translate-x-0"
            leave-to-class="-translate-x-full"
        >
            <aside v-if="sidebarOpen" class="fixed inset-y-0 left-0 z-50 w-64 bg-brand-900 text-ink-200 lg:hidden flex flex-col">
                <div class="h-16 px-4 flex items-center justify-between border-b border-white/10">
                    <div class="flex items-center gap-2">
                        <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-brand-500 to-brand-700 grid place-items-center text-white">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M4 4h3v16H4zM9 4h11v3H9zM9 10h8v3H9zM9 16h11v3H9z"/>
                            </svg>
                        </div>
                        <span class="font-display font-bold text-white">Admin</span>
                    </div>
                    <button @click="sidebarOpen = false" class="p-2 text-white/80 hover:text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" :d="icons.close"/>
                        </svg>
                    </button>
                </div>
                <nav class="flex-1 p-3 space-y-1 overflow-y-auto">
                    <Link v-for="item in menu" :key="item.href" :href="item.href"
                          @click="sidebarOpen = false"
                          class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition"
                          :class="isActive(item.match, item.exact)
                              ? 'bg-white/10 text-white'
                              : 'text-ink-300 hover:bg-white/5 hover:text-white'">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" :d="icons[item.icon]"/>
                        </svg>
                        {{ item.label }}
                    </Link>
                </nav>
            </aside>
        </transition>

        <!-- Main -->
        <div class="lg:pl-64">
            <!-- Top bar -->
            <header class="sticky top-0 z-20 bg-white border-b border-ink-100">
                <div class="h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <button @click="sidebarOpen = true" class="lg:hidden p-2 -ml-2 rounded-lg hover:bg-ink-100">
                            <svg class="h-6 w-6 text-ink-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" :d="icons.menu"/>
                            </svg>
                        </button>
                        <h1 class="font-display font-bold text-lg text-ink-900">{{ title }}</h1>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="chip"
                              :class="isAdmin ? 'bg-brand-50 text-brand-700 ring-1 ring-brand-100' : 'bg-accent-50 text-accent-600 ring-1 ring-accent-100'">
                            {{ isAdmin ? 'Admin' : 'Editor' }}
                        </span>

                        <div class="relative" v-click-outside="() => (userMenuOpen = false)">
                            <button type="button" @click="userMenuOpen = !userMenuOpen" class="flex items-center gap-2 p-1 rounded-lg hover:bg-ink-100">
                                <img v-if="user?.avatar" :src="user.avatar" class="h-8 w-8 rounded-full ring-1 ring-ink-200" />
                                <div v-else class="h-8 w-8 rounded-full bg-brand-100 text-brand-700 grid place-items-center font-semibold text-sm">
                                    {{ user?.name?.charAt(0) || '?' }}
                                </div>
                                <span class="hidden sm:block text-sm font-medium text-ink-800">{{ user?.name }}</span>
                            </button>

                            <transition
                                enter-active-class="transition ease-out duration-100"
                                enter-from-class="opacity-0 scale-95"
                                enter-to-class="opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-75"
                                leave-from-class="opacity-100"
                                leave-to-class="opacity-0 scale-95"
                            >
                                <div v-if="userMenuOpen"
                                     class="absolute right-0 mt-2 w-56 rounded-xl bg-white shadow-glow ring-1 ring-ink-100 py-2 z-50">
                                    <div class="px-4 py-2 border-b border-ink-100">
                                        <div class="text-sm font-semibold text-ink-900">{{ user?.name }}</div>
                                        <div class="text-xs text-ink-500 truncate">{{ user?.email }}</div>
                                    </div>
                                    <a href="/" target="_blank" class="flex items-center gap-2 px-4 py-2 text-sm text-ink-700 hover:bg-ink-50">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" :d="icons.external"/>
                                        </svg>
                                        Lihat situs publik
                                    </a>
                                    <button type="button" @click="logout" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" :d="icons.logout"/>
                                        </svg>
                                        Keluar
                                    </button>
                                </div>
                            </transition>
                        </div>
                    </div>
                </div>
            </header>

            <FlashMessage />

            <main class="p-4 sm:p-6 lg:p-8">
                <slot />
            </main>
        </div>
    </div>
</template>
