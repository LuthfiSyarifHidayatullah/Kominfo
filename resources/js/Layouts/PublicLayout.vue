<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import TopBar from '@/Components/TopBar.vue';
import SiteNavbar from '@/Components/SiteNavbar.vue';
import SiteFooter from '@/Components/SiteFooter.vue';
import FlashMessage from '@/Components/FlashMessage.vue';

defineProps({
    title: { type: String, default: '' },
    description: { type: String, default: '' },
});

const page = usePage();
const appName = computed(() => page.props.app?.name || 'Portal Diskominfo');
</script>

<template>
    <Head :title="title">
        <meta v-if="description" name="description" :content="description" />
    </Head>

    <div class="min-h-screen flex flex-col bg-ink-50">
        <TopBar />
        <SiteNavbar />
        <FlashMessage />

        <main class="flex-1">
            <slot />
        </main>

        <SiteFooter />
    </div>
</template>
