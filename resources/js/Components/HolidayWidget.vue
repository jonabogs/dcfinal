<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const holidays = ref([])
const loading = ref(true)
const error = ref(null)

onMounted(async () => {
    try {
        const year = new Date().getFullYear()
        const res = await axios.get(`https://date.nager.at/api/v3/PublicHolidays/${year}/PH`)
        const today = new Date().toISOString().split('T')[0]
        holidays.value = res.data.filter(h => h.date >= today).slice(0, 6)
    } catch {
        error.value = 'Could not load holidays.'
    } finally {
        loading.value = false
    }
})

function formatDate(dateStr) {
    const d = new Date(dateStr)
    return d.toLocaleDateString('en-PH', { month: 'short', day: 'numeric' })
}

function daysUntil(dateStr) {
    const today = new Date()
    today.setHours(0, 0, 0, 0)
    const target = new Date(dateStr)
    const diff = Math.round((target - today) / (1000 * 60 * 60 * 24))
    if (diff === 0) return 'Today'
    if (diff === 1) return 'Tomorrow'
    return `In ${diff}d`
}
</script>

<template>
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-50">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-slate-100 flex items-center justify-center text-slate-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-semibold text-slate-800 text-sm">Upcoming Holidays</h2>
                    <p class="text-slate-400 text-xs">Philippine public holidays</p>
                </div>
            </div>
        </div>

        <div class="p-4">
            <div v-if="loading" class="space-y-3">
                <div v-for="i in 4" :key="i" class="flex items-center gap-3 animate-pulse">
                    <div class="w-12 h-10 bg-slate-100 rounded-xl flex-shrink-0"></div>
                    <div class="flex-1 space-y-1.5">
                        <div class="h-3 bg-slate-100 rounded w-3/4"></div>
                        <div class="h-2.5 bg-slate-50 rounded w-1/4"></div>
                    </div>
                </div>
            </div>

            <div v-else-if="error" class="text-center py-6">
                <p class="text-red-400 text-sm">{{ error }}</p>
            </div>

            <div v-else class="space-y-2">
                <div v-for="h in holidays" :key="h.date"
                    class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group">
                    <div
                        class="w-12 h-11 rounded-xl bg-blue-50 border border-blue-100 flex flex-col items-center justify-center flex-shrink-0">
                        <span class="text-blue-600 font-bold text-sm leading-tight">
                            {{ new Date(h.date).getDate() }}
                        </span>
                        <span class="text-blue-400 text-xs leading-tight uppercase font-medium">
                            {{ new Date(h.date).toLocaleDateString('en', { month: 'short' }) }}
                        </span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-slate-700 text-xs font-medium truncate">{{ h.localName }}</p>
                        <p class="text-slate-400 text-xs">{{ daysUntil(h.date) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-3 bg-slate-50/50 border-t border-slate-50">
            <p class="text-xs text-slate-300 text-center">via date.nager.at</p>
        </div>
    </div>
</template>
