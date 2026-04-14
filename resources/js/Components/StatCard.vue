<script setup>
defineProps({
    label: String,
    value: [Number, String],
    color: { type: String, default: 'blue' },
})

const styles = {
    blue: { bg: 'bg-blue-50', text: 'text-blue-600', border: 'border-blue-100', num: 'text-blue-700' },
    green: { bg: 'bg-emerald-50', text: 'text-emerald-600', border: 'border-emerald-100', num: 'text-emerald-700' },
    purple: { bg: 'bg-violet-50', text: 'text-violet-600', border: 'border-violet-100', num: 'text-violet-700' },
    orange: { bg: 'bg-orange-50', text: 'text-orange-600', border: 'border-orange-100', num: 'text-orange-700' },
    red: { bg: 'bg-rose-50', text: 'text-rose-600', border: 'border-rose-100', num: 'text-rose-700' },
}
</script>

<template>
    <div :class="['bg-white rounded-2xl border overflow-hidden hover:shadow-sm transition-shadow', styles[color].border]">
        <div :class="['h-1', styles[color].bg]"></div>
        <div class="p-5">
            <p :class="['text-3xl font-semibold mb-1', styles[color].num]">{{ value }}</p>
            <p class="text-xs text-slate-500 font-medium">{{ label }}</p>
        </div>
    </div>
</template>
