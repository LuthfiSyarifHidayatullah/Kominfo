<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const page = usePage();
const show = ref(false);
const msg = computed(() => page.props.flash?.success || page.props.flash?.error);
const type = computed(() => page.props.flash?.success ? 'success' : (page.props.flash?.error ? 'error' : null));

watch(msg, (v) => {
    if (v) {
        show.value = true;
        setTimeout(() => (show.value = false), 6000);
    }
}, { immediate: true });
</script>

<template>
    <transition
        enter-active-class="transition ease-out duration-200"
        enter-from-class="opacity-0 -translate-y-2"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="transition ease-in duration-150"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="show && msg"
            class="fixed top-4 right-4 z-50 max-w-sm rounded-xl shadow-glow px-4 py-3 pr-10 ring-1"
            :class="type === 'success'
                ? 'bg-white ring-emerald-200 text-emerald-700'
                : 'bg-white ring-red-200 text-red-700'"
        >
            <div class="flex items-start gap-2">
                <svg v-if="type === 'success'" class="h-5 w-5 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                <svg v-else class="h-5 w-5 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
                <p class="text-sm font-medium">{{ msg }}</p>
            </div>
            <button type="button" class="absolute top-2 right-2 p-1 rounded hover:bg-ink-100" @click="show = false" aria-label="Tutup">
                <svg class="h-4 w-4 text-ink-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </button>
        </div>
    </transition>
</template>
