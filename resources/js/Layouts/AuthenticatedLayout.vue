<script setup>
import Sidebar from '@/Components/Sidebar.vue'
import { usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const page = usePage()
const flash = computed(() => page.props.flash)
</script>

<template>
    <div class="flex min-h-screen bg-slate-50">
        <Sidebar />

        <div class="flex-1 flex flex-col overflow-auto min-w-0">

            <!-- Top Bar -->
            <header
                class="sticky top-0 z-10 bg-white/80 backdrop-blur-sm border-b border-slate-100 px-8 py-3 flex items-center justify-between">
                <div class="text-sm text-slate-400">
                    {{ new Date().toLocaleDateString('en-PH', {
                        weekday: 'long', year: 'numeric', month: 'long', day:
                            'numeric'
                    }) }}
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 inline-block"></span>
                    <span class="text-xs text-slate-400">System Online</span>
                </div>
            </header>

            <!-- Flash Message -->
            <div v-if="flash?.success"
                class="mx-8 mt-4 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ flash.success }}
            </div>

            <div v-if="flash?.error"
                class="mx-8 mt-4 flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                {{ flash.error }}
            </div>

            <main class="flex-1 p-8">
                <slot />
            </main>
        </div>
    </div>
</template>
