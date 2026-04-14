<script setup>
import { Head, Link } from '@inertiajs/vue3'

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
})
</script>

<template>

    <Head>
        <title>SmartShift — Intelligent Shift Scheduling</title>
        <meta name="description"
            content="Smart Shift is a modern web-based shift scheduling system for managing employee work schedules efficiently." />
        <meta name="keywords" content="shift scheduling, employee management, work schedule, admin panel" />
    </Head>

    <div class="min-h-screen bg-[#0a0f1e] text-white font-sans overflow-x-hidden">

        <!-- Subtle grid background -->
        <div class="fixed inset-0 opacity-[0.03]"
            style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(90deg, #fff 1px, transparent 1px); background-size: 40px 40px;">
        </div>

        <!-- Navbar -->
        <nav class="relative z-10 flex items-center justify-between px-8 py-5 border-b border-white/5 backdrop-blur-sm">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center font-bold text-sm"
                    style="background: linear-gradient(135deg, #3b82f6, #6366f1)">S</div>
                <span class="text-lg font-semibold tracking-tight">SmartShift</span>
                <span
                    class="ml-2 text-xs px-2 py-0.5 rounded-full border border-blue-500/30 text-blue-400 font-medium">v1.0</span>
            </div>
            <div class="flex items-center gap-3">
                <Link v-if="canLogin" :href="route('login')"
                    class="px-5 py-2 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-all duration-200">
                    Log In
                </Link>
                <Link v-if="canRegister" :href="route('register')"
                    class="px-5 py-2 rounded-xl text-sm font-medium text-white transition-all duration-200"
                    style="background: linear-gradient(135deg, #3b82f6, #6366f1)">
                    Get Started
                </Link>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative z-10 max-w-5xl mx-auto text-center px-6 pt-24 pb-20">
            <div
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-blue-500/20 bg-blue-500/5 text-blue-400 text-xs font-medium mb-8">
                <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse inline-block"></span>
                Workforce Scheduling Made Intelligent
            </div>

            <h1 class="text-6xl font-bold leading-[1.1] tracking-tight mb-6">
                Schedule Smarter,<br />
                <span
                    style="background: linear-gradient(135deg, #3b82f6, #a78bfa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    Work Better
                </span>
            </h1>

            <p class="text-slate-400 text-lg max-w-xl mx-auto mb-10 leading-relaxed">
                Assign, manage, and track employee work shifts from one unified dashboard. Built for teams who value
                clarity.
            </p>

            <div class="flex items-center justify-center gap-4">
                <Link :href="route('register')"
                    class="px-7 py-3 rounded-xl text-sm font-semibold text-white transition-all duration-200 hover:opacity-90 hover:scale-105"
                    style="background: linear-gradient(135deg, #3b82f6, #6366f1)">
                    Start for Free →
                </Link>
                <Link :href="route('login')"
                    class="px-7 py-3 rounded-xl text-sm font-medium text-slate-300 border border-white/10 hover:border-white/20 hover:bg-white/5 transition-all duration-200">
                    Sign In
                </Link>
            </div>
        </section>

        <!-- Stats Bar -->
        <div class="relative z-10 max-w-4xl mx-auto px-6 mb-20">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="rounded-3xl border border-white/5 bg-white/[0.02] p-6">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500 mb-3">Fast setup</p>
                    <h3 class="text-xl font-semibold text-white mb-3">Launch quickly</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Add employees, build shifts, and start scheduling today without complex setup.</p>
                </div>
                <div class="rounded-3xl border border-white/5 bg-white/[0.02] p-6">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500 mb-3">Accurate planning</p>
                    <h3 class="text-xl font-semibold text-white mb-3">Prevent overlap</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Automatic conflict detection helps your team stay compliant and on the right shift.</p>
                </div>
                <div class="rounded-3xl border border-white/5 bg-white/[0.02] p-6">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500 mb-3">Clear oversight</p>
                    <h3 class="text-xl font-semibold text-white mb-3">Stay aligned</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">A single dashboard gives managers a clear view of staffing and upcoming coverage.</p>
                </div>
            </div>
        </div>

        <!-- Features -->
        <section class="relative z-10 max-w-5xl mx-auto px-6 pb-28">
            <p class="text-center text-xs text-slate-600 uppercase tracking-widest font-semibold mb-10">Everything you
                need</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div v-for="feature in features" :key="feature.title"
                    class="rounded-2xl border border-white/5 bg-white/[0.02] p-6 hover:bg-white/[0.04] hover:border-white/10 transition-all duration-200">
                    <div class="w-10 h-10 rounded-xl mb-4" :style="{ background: feature.bg }"></div>
                    <h3 class="font-semibold text-white mb-2 text-sm">{{ feature.title }}</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">{{ feature.desc }}</p>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <div class="relative z-10 border-t border-white/5 py-6 text-center">
            <p class="text-xs text-slate-600">SmartShift Scheduling System &copy; {{ new Date().getFullYear() }}</p>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
            stats: [
                { value: '100+', label: 'Shifts managed daily' },
                { value: '99.9%', label: 'Uptime reliability' },
                { value: '0', label: 'Scheduling conflicts' },
            ],
            features: [
                {
                    title: 'Employee Management',
                    desc: 'Full CRUD for team profiles, roles, and availability data in one accessible place.',
                    bg: 'rgba(59,130,246,0.12)'
                },
                {
                    title: 'Shift Builder',
                    desc: 'Create reusable shift templates with precise start/end times and staffing details.',
                    bg: 'rgba(99,102,241,0.12)'
                },
                {
                    title: 'Conflict Prevention',
                    desc: 'Automated schedule checks help avoid overlapping assignments and burnout.',
                    bg: 'rgba(139,92,246,0.12)'
                },
                {
                    title: 'Role-Based Access',
                    desc: 'Control who can manage schedules, view reports, and access sensitive data.',
                    bg: 'rgba(236,72,153,0.12)'
                },
                {
                    title: 'Operational Insights',
                    desc: 'Track staffing levels, open slots, and daily coverage with instant visibility.',
                    bg: 'rgba(20,184,166,0.12)'
                },
                {
                    title: 'Holiday Planning',
                    desc: 'Keep your team aligned around Philippine holidays and special dates automatically.',
                    bg: 'rgba(234,179,8,0.12)'
                },
            ]
        }
    }
}
</script>
