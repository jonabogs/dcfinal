<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const page = usePage()
const user = computed(() => page.props.auth.user)

const navItems = [
    { label: 'Dashboard', href: 'dashboard', match: '/dashboard' },
    { label: 'Employees', href: 'employees.index', match: '/employees', adminOnly: true },
    { label: 'Shifts', href: 'shifts.index', match: '/shifts', adminOnly: true },
    { label: 'Schedules', href: 'schedules.index', match: '/schedules', adminOnly: true },
]

const filteredNav = computed(() =>
    navItems.filter(item => !item.adminOnly || user.value?.role === 'admin')
)

const initials = computed(() =>
    user.value?.name?.split(' ').map(n => n[0]).join('').slice(0, 2).toUpperCase() ?? '??'
)
</script>

<template>
    <aside class="w-64 flex flex-col min-h-screen border-r border-slate-800" style="background: #0d1117;">

        <!-- Logo -->
        <div class="flex items-center gap-3 px-5 py-5 border-b border-slate-800">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center font-bold text-sm text-white flex-shrink-0"
                style="background: linear-gradient(135deg, #3b82f6, #6366f1)">S</div>
            <div>
                <p class="text-white font-semibold text-sm leading-tight">SmartShift</p>
                <p class="text-slate-500 text-xs">Scheduling System</p>
            </div>
        </div>

        <!-- Nav Section Label -->
        <div class="px-5 pt-5 pb-2">
            <p class="text-xs font-semibold text-slate-600 uppercase tracking-widest">Menu</p>
        </div>

        <!-- Nav Links -->
        <nav class="flex-1 px-3 space-y-0.5">
            <Link v-for="item in filteredNav" :key="item.href" :href="route(item.href)" :class="[
                'flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 group',
                $page.url.startsWith(item.match)
                    ? 'text-white'
                    : 'text-slate-400 hover:text-white hover:bg-white/5'
            ]"
                :style="$page.url.startsWith(item.match) ? 'background: linear-gradient(135deg, rgba(59,130,246,0.2), rgba(99,102,241,0.2)); border: 1px solid rgba(99,102,241,0.2);' : 'border: 1px solid transparent;'">
                <span :class="['w-2.5 h-2.5 rounded-full flex-shrink-0', $page.url.startsWith(item.match) ? 'bg-blue-400' : 'bg-slate-500/40']"></span>
                <span>{{ item.label }}</span>
                <span v-if="$page.url.startsWith(item.match)"
                    class="ml-auto w-1.5 h-1.5 rounded-full bg-blue-400 flex-shrink-0"></span>
            </Link>
        </nav>

        <!-- Bottom Section -->
        <div class="p-4 border-t border-slate-800 space-y-3">
            <!-- User Card -->
            <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-white/[0.03] border border-white/5">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold text-white flex-shrink-0"
                    style="background: linear-gradient(135deg, #6366f1, #a78bfa)">
                    {{ initials }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs text-slate-200 font-medium truncate">{{ user?.name }}</p>
                    <p class="text-xs capitalize font-medium"
                        :class="user?.role === 'admin' ? 'text-blue-400' : 'text-slate-500'">
                        {{ user?.role }}
                    </p>
                </div>
            </div>

            <!-- Logout -->
            <Link :href="route('logout')" method="post" as="button"
                class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-xs text-slate-500 hover:text-red-400 hover:bg-red-500/5 transition-all duration-150 border border-transparent hover:border-red-500/10">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 flex-shrink-0" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Log Out
            </Link>
        </div>
    </aside>
</template>
