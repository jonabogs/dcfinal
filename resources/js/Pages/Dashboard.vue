<script setup>
import { Head, Link } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AuthenticatedLayout.vue";
import StatCard from "@/Components/StatCard.vue";
import HolidayWidget from "@/Components/HolidayWidget.vue";

defineProps({
    stats: Object,
    recentSchedules: Array,
});
</script>

<template>
    <Head title="Dashboard — SmartShift" />
    <AppLayout>
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-slate-800">Dashboard</h1>
            <p class="text-slate-400 text-sm mt-1">
                Overview of your workforce and schedules
            </p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
            <StatCard
                label="Total Employees"
                :value="stats.total_employees"
                color="blue"
            />
            <StatCard
                label="Active Employees"
                :value="stats.active_employees"
                color="green"
            />
            <StatCard
                label="Total Shifts"
                :value="stats.total_shifts"
                color="purple"
            />
            <StatCard
                label="Total Schedules"
                :value="stats.total_schedules"
                color="orange"
            />
            <StatCard
                label="Today's Shifts"
                :value="stats.todays_schedules"
                color="red"
            />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <Link
                v-for="action in quickActions"
                :key="action.title"
                :href="action.href"
                class="rounded-3xl border border-slate-200/10 bg-white/80 px-6 py-5 hover:-translate-y-0.5 hover:shadow-lg transition-all duration-200"
            >
                <p class="text-sm font-semibold text-slate-800 mb-2">
                    {{ action.title }}
                </p>
                <p class="text-sm text-slate-500 leading-relaxed">
                    {{ action.description }}
                </p>
            </Link>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Schedules -->
            <div
                class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 overflow-hidden"
            >
                <div
                    class="px-6 py-4 border-b border-slate-50 flex items-center justify-between"
                >
                    <div>
                        <h2 class="font-semibold text-slate-800 text-sm">
                            Recent Schedules
                        </h2>
                        <p class="text-slate-400 text-xs mt-0.5">
                            Latest employee shift assignments
                        </p>
                    </div>
                    <span
                        class="text-xs bg-blue-50 text-blue-600 px-3 py-1 rounded-full font-medium border border-blue-100"
                    >
                        {{ recentSchedules.length }} entries
                    </span>
                </div>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider"
                            >
                                Employee
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider"
                            >
                                Shift
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider"
                            >
                                Date
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider"
                            >
                                Notes
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(s, index) in recentSchedules"
                            :key="s.id"
                            class="border-t border-slate-50 hover:bg-slate-50/50 transition-colors"
                        >
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold text-white flex-shrink-0"
                                        :style="{
                                            background:
                                                avatarColors[
                                                    index % avatarColors.length
                                                ],
                                        }"
                                    >
                                        {{ s.employee_name.charAt(0) }}
                                    </div>
                                    <span class="font-medium text-slate-700">{{
                                        s.employee_name
                                    }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center gap-1.5 text-slate-600 text-xs bg-slate-100 px-2.5 py-1 rounded-lg"
                                >
                                    {{ s.shift_name }}
                                </span>
                            </td>
                            <td
                                class="px-6 py-4 text-slate-400 text-xs font-mono"
                            >
                                {{ s.date }}
                            </td>
                            <td class="px-6 py-4 text-slate-500 text-xs">
                                {{ s.notes ?? "—" }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Holiday Widget -->
            <HolidayWidget />
        </div>
    </AppLayout>
</template>

<script>
export default {
    data() {
        return {
            avatarColors: [
                "linear-gradient(135deg,#3b82f6,#6366f1)",
                "linear-gradient(135deg,#10b981,#059669)",
                "linear-gradient(135deg,#f59e0b,#d97706)",
                "linear-gradient(135deg,#ef4444,#dc2626)",
                "linear-gradient(135deg,#8b5cf6,#7c3aed)",
            ],
            quickActions: [
                // {
                //     title: 'Create a new schedule',
                //     description: 'Add a shift assignment in seconds with employee and time selection.',
                //     href: route('schedules.create'),
                // },
                // {
                //     title: 'Manage employees',
                //     description: 'Update employee profiles, status, and staffing groups from one place.',
                //     href: route('employees.index'),
                // },
                // {
                //     title: 'Review today’s shifts',
                //     description: 'See current day assignments and adjust staffing without delay.',
                //     href: route('schedules.index'),
                // },
            ],
        };
    },
};
</script>
