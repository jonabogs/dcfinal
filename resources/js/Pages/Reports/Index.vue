<!-- resources/js/Pages/Reports/Index.vue -->
<script setup>
import { Head, Link, router } from "@inertiajs/vue3";
import { ref, computed, onMounted } from "vue";
import AppLayout from "@/Layouts/AuthenticatedLayout.vue";
import axios from "axios";

const props = defineProps({
    reportData: Object,
    filters: Object,
});

const loading = ref(false);
const exportLoading = ref(false);
const csvLoading = ref(false);
const dateRange = ref({
    start: props.filters.start_date,
    end: props.filters.end_date,
});

// Computed properties for formatted data
const employeeStats = computed(() => props.reportData.employee_stats);
const departmentStats = computed(() => props.reportData.department_stats);
const positionStats = computed(() => props.reportData.position_stats);
const shiftStats = computed(() => props.reportData.shift_stats);
const scheduleStats = computed(() => props.reportData.schedule_stats);
const employeePerformance = computed(
    () => props.reportData.employee_performance,
);
const recentActivities = computed(() => props.reportData.recent_activities);
const dailyTrends = computed(() => props.reportData.daily_trends);
const summaryStats = computed(() => props.reportData.summary_stats);

// Calculate overall metrics
const overallAttendanceRate = computed(() => {
    const avg = employeePerformance.value.reduce(
        (sum, emp) => sum + emp.completion_rate,
        0,
    );
    return employeePerformance.value.length > 0
        ? (avg / employeePerformance.value.length).toFixed(1)
        : 0;
});

const activeEmployeePercentage = computed(() => {
    const total = employeeStats.value.total_employees;
    const active = employeeStats.value.active_employees;
    return total > 0 ? ((active / total) * 100).toFixed(1) : 0;
});

// Format date for display
const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString("en-US", {
        year: "numeric",
        month: "short",
        day: "numeric",
    });
};

const formatDateTime = (dateString) => {
    return new Date(dateString).toLocaleString("en-US", {
        year: "numeric",
        month: "short",
        day: "numeric",
        hour: "2-digit",
        minute: "2-digit",
    });
};

// Apply date filters
const applyFilters = () => {
    loading.value = true;
    router.get(
        route("reports.index"),
        {
            start_date: dateRange.value.start,
            end_date: dateRange.value.end,
        },
        {
            preserveState: false,
            onFinish: () => {
                loading.value = false;
            },
        },
    );
};

// Reset to default (last 30 days)
const resetFilters = () => {
    const end = new Date();
    const start = new Date();
    start.setDate(start.getDate() - 30);

    dateRange.value = {
        start: start.toISOString().split("T")[0],
        end: end.toISOString().split("T")[0],
    };
    applyFilters();
};

// Export to PDF
const exportToPdf = () => {
    exportLoading.value = true;
    router.get(
        route("reports.export.pdf"),
        {
            start_date: dateRange.value.start,
            end_date: dateRange.value.end,
        },
        {
            preserveState: false,
            onFinish: () => {
                exportLoading.value = false;
            },
        },
    );
};

// Export to CSV
const exportToCsv = () => {
    csvLoading.value = true;
    router.get(
        route("reports.export.csv"),
        {
            start_date: dateRange.value.start,
            end_date: dateRange.value.end,
        },
        {
            preserveState: false,
            onFinish: () => {
                csvLoading.value = false;
            },
        },
    );
};

// Get status color for badges
const getStatusColor = (status) => {
    const colors = {
        active: "emerald",
        inactive: "slate",
        "on-leave": "amber",
        completed: "blue",
        pending: "amber",
        cancelled: "red",
        scheduled: "purple",
    };
    return colors[status?.toLowerCase()] || "slate";
};

const getStatusBadgeClass = (status) => {
    const color = getStatusColor(status);
    return `px-2 py-1 rounded-full text-xs font-semibold bg-${color}-100 text-${color}-700`;
};

// Get performance bar color
const getPerformanceColor = (rate) => {
    if (rate >= 90) return "emerald";
    if (rate >= 75) return "blue";
    if (rate >= 60) return "amber";
    return "red";
};

// Top and low performers
const topPerformers = computed(() => {
    return employeePerformance.value
        .filter((emp) => emp.total_schedules > 0)
        .slice(0, 5);
});

const lowPerformers = computed(() => {
    return employeePerformance.value
        .filter((emp) => emp.total_schedules > 0)
        .slice(-5)
        .reverse();
});

// Chart data for daily trends
const chartData = computed(() => {
    return {
        labels: dailyTrends.value.map((trend) => formatDate(trend.date)),
        datasets: [
            {
                label: "Total Schedules",
                data: dailyTrends.value.map((trend) => trend.total),
                borderColor: "#3b82f6",
                backgroundColor: "rgba(59, 130, 246, 0.1)",
            },
            {
                label: "Completed",
                data: dailyTrends.value.map((trend) => trend.completed),
                borderColor: "#10b981",
                backgroundColor: "rgba(16, 185, 129, 0.1)",
            },
        ],
    };
});
</script>

<template>
    <Head title="Reports - SmartShift" />
    <AppLayout>
        <!-- Page Header -->
        <div
            class="mb-8 relative overflow-hidden rounded-2xl bg-gradient-to-r from-blue-50 via-purple-50 to-pink-50 p-8 border border-white/50 backdrop-blur-sm"
        >
            <div
                class="absolute inset-0 bg-gradient-to-r from-blue-500/5 via-purple-500/5 to-pink-500/5 animate-pulse"
            ></div>
            <div class="relative z-10">
                <div
                    class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4"
                >
                    <div>
                        <h1 class="text-3xl font-bold text-slate-800 mb-2">
                            Admin Reports
                        </h1>
                        <p class="text-slate-600 text-sm">
                            Comprehensive data analysis and reporting
                        </p>
                        <div class="mt-4 flex flex-wrap items-center gap-6">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-3 h-3 rounded-full bg-blue-400 animate-pulse"
                                ></div>
                                <span class="text-sm text-slate-500">
                                    {{
                                        formatDate(reportData.period.start_date)
                                    }}
                                    -
                                    {{ formatDate(reportData.period.end_date) }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-3 h-3 rounded-full bg-purple-400"
                                ></div>
                                <span class="text-sm text-slate-500"
                                    >{{ reportData.period.total_days }} days
                                    analyzed</span
                                >
                            </div>
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-3 h-3 rounded-full bg-emerald-400"
                                ></div>
                                <span class="text-sm text-slate-500"
                                    >Generated:
                                    {{
                                        formatDateTime(reportData.generated_at)
                                    }}</span
                                >
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <button
                            @click="exportToCsv"
                            :disabled="csvLoading"
                            class="px-5 py-2.5 bg-gradient-to-r from-emerald-500 to-teal-500 text-white rounded-xl text-sm font-medium hover:from-emerald-600 hover:to-teal-600 transition-all duration-300 flex items-center gap-2 shadow-lg hover:shadow-xl disabled:opacity-50"
                        >
                            <svg
                                v-if="!csvLoading"
                                class="w-4 h-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"
                                ></path>
                            </svg>
                            <div
                                v-else
                                class="w-4 h-4 animate-spin rounded-full border-2 border-white border-t-transparent"
                            ></div>
                            {{ csvLoading ? "Exporting..." : "CSV" }}
                        </button>
                        <button
                            @click="exportToPdf"
                            :disabled="exportLoading"
                            class="px-6 py-2.5 bg-gradient-to-r from-blue-500 to-purple-500 text-white rounded-xl text-sm font-medium hover:from-blue-600 hover:to-purple-600 transition-all duration-300 flex items-center gap-2 shadow-lg hover:shadow-xl disabled:opacity-50"
                        >
                            <svg
                                v-if="!exportLoading"
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                ></path>
                            </svg>
                            <div
                                v-else
                                class="w-5 h-5 animate-spin rounded-full border-2 border-white border-t-transparent"
                            ></div>
                            {{ exportLoading ? "Exporting..." : "PDF Report" }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Date Filters -->
        <div
            class="bg-white rounded-2xl border border-slate-100/50 shadow-lg hover:shadow-xl transition-all duration-300 p-6 mb-6"
        >
            <div class="flex flex-col lg:flex-row gap-4 items-end">
                <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label
                            class="block text-sm font-medium text-slate-700 mb-2"
                            >Start Date</label
                        >
                        <input
                            v-model="dateRange.start"
                            type="date"
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200"
                        />
                    </div>
                    <div>
                        <label
                            class="block text-sm font-medium text-slate-700 mb-2"
                            >End Date</label
                        >
                        <input
                            v-model="dateRange.end"
                            type="date"
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-200"
                        />
                    </div>
                </div>
                <div class="flex gap-3">
                    <button
                        @click="resetFilters"
                        class="px-5 py-2.5 bg-slate-100 text-slate-700 rounded-xl text-sm font-medium hover:bg-slate-200 transition-all duration-200"
                    >
                        Reset
                    </button>
                    <button
                        @click="applyFilters"
                        :disabled="loading"
                        class="px-6 py-2.5 bg-gradient-to-r from-blue-500 to-purple-500 text-white rounded-xl text-sm font-medium hover:from-blue-600 hover:to-purple-600 transition-all duration-300 flex items-center gap-2 shadow-lg hover:shadow-xl disabled:opacity-50"
                    >
                        <svg
                            v-if="!loading"
                            class="w-4 h-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.707A1 1 0 013 7V4z"
                            ></path>
                        </svg>
                        <div
                            v-else
                            class="w-4 h-4 animate-spin rounded-full border-2 border-white border-t-transparent"
                        ></div>
                        {{ loading ? "Loading..." : "Apply Filters" }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Key Metrics Summary -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Employee Stats -->
            <div
                class="bg-white rounded-2xl border border-slate-100/50 p-6 shadow-lg hover:shadow-xl transition-all duration-300"
            >
                <div class="flex items-center justify-between mb-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center"
                    >
                        <svg
                            class="w-6 h-6 text-white"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
                            ></path>
                        </svg>
                    </div>
                    <span class="text-xs text-slate-500 font-medium"
                        >Employees</span
                    >
                </div>
                <div class="space-y-2">
                    <div class="text-2xl font-bold text-slate-800">
                        {{ employeeStats.total_employees }}
                    </div>
                    <div class="flex items-center gap-2 text-sm">
                        <span :class="getStatusBadgeClass('active')">
                            {{ employeeStats.active_employees }} active
                        </span>
                        <span class="text-slate-500"
                            >{{
                                employeeStats.new_employees_this_period
                            }}
                            new</span
                        >
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-1.5">
                        <div
                            class="bg-blue-500 h-1.5 rounded-full"
                            :style="{ width: activeEmployeePercentage + '%' }"
                        ></div>
                    </div>
                </div>
            </div>

            <!-- Schedule Stats -->
            <div
                class="bg-white rounded-2xl border border-slate-100/50 p-6 shadow-lg hover:shadow-xl transition-all duration-300"
            >
                <div class="flex items-center justify-between mb-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center"
                    >
                        <svg
                            class="w-6 h-6 text-white"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                            ></path>
                        </svg>
                    </div>
                    <span class="text-xs text-slate-500 font-medium"
                        >Schedules</span
                    >
                </div>
                <div class="space-y-2">
                    <div class="text-2xl font-bold text-slate-800">
                        {{ scheduleStats.total_schedules }}
                    </div>
                    <div class="flex items-center gap-2 text-sm">
                        <span
                            class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-semibold"
                        >
                            {{ scheduleStats.completed_schedules || 0 }}
                            completed
                        </span>
                        <span
                            class="px-2 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-semibold"
                        >
                            {{ scheduleStats.pending_schedules || 0 }} pending
                        </span>
                    </div>
                </div>
            </div>

            <!-- Attendance Rate -->
            <div
                class="bg-white rounded-2xl border border-slate-100/50 p-6 shadow-lg hover:shadow-xl transition-all duration-300"
            >
                <div class="flex items-center justify-between mb-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center"
                    >
                        <svg
                            class="w-6 h-6 text-white"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                            ></path>
                        </svg>
                    </div>
                    <span class="text-xs text-slate-500 font-medium"
                        >Attendance</span
                    >
                </div>
                <div class="space-y-2">
                    <div class="text-2xl font-bold text-slate-800">
                        {{ overallAttendanceRate }}%
                    </div>
                    <div class="flex items-center gap-2 text-sm">
                        <span class="text-slate-500"
                            >Overall completion rate</span
                        >
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-1.5">
                        <div
                            class="bg-emerald-500 h-1.5 rounded-full"
                            :style="{ width: overallAttendanceRate + '%' }"
                        ></div>
                    </div>
                </div>
            </div>

            <!-- Summary Stats -->
            <div
                class="bg-white rounded-2xl border border-slate-100/50 p-6 shadow-lg hover:shadow-xl transition-all duration-300"
            >
                <div class="flex items-center justify-between mb-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 flex items-center justify-center"
                    >
                        <svg
                            class="w-6 h-6 text-white"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"
                            ></path>
                        </svg>
                    </div>
                    <span class="text-xs text-slate-500 font-medium"
                        >Insights</span
                    >
                </div>
                <div class="space-y-1">
                    <div class="text-sm font-medium text-slate-700">
                        {{ summaryStats.most_active_department }}
                    </div>
                    <div class="text-xs text-slate-500">
                        Most active department
                    </div>
                    <div class="text-sm font-medium text-slate-700 mt-2">
                        {{ summaryStats.avg_schedules_per_day }}/day
                    </div>
                    <div class="text-xs text-slate-500">
                        Average schedules per day
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Department Distribution -->
            <div
                class="bg-white rounded-2xl border border-slate-100/50 shadow-lg hover:shadow-xl transition-all duration-300 p-6"
            >
                <h2
                    class="text-lg font-semibold text-slate-800 mb-4 flex items-center gap-2"
                >
                    <svg
                        class="w-5 h-5 text-blue-500"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                        ></path>
                    </svg>
                    Department Distribution
                </h2>
                <div class="space-y-3">
                    <div
                        v-for="dept in departmentStats"
                        :key="dept.department"
                        class="flex items-center justify-between p-3 bg-slate-50 rounded-lg hover:bg-slate-100 transition-colors duration-200"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white text-sm font-bold"
                            >
                                {{ dept.department.charAt(0) }}
                            </div>
                            <div>
                                <span class="font-medium text-slate-700">{{
                                    dept.department
                                }}</span>
                                <div class="text-xs text-slate-500">
                                    {{ dept.count }} employees
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-semibold text-slate-800"
                                >{{ dept.percentage }}%</span
                            >
                            <div class="w-24 bg-slate-200 rounded-full h-2">
                                <div
                                    class="bg-gradient-to-r from-blue-500 to-purple-500 h-2 rounded-full"
                                    :style="{ width: dept.percentage + '%' }"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shift Distribution -->
            <div
                class="bg-white rounded-2xl border border-slate-100/50 shadow-lg hover:shadow-xl transition-all duration-300 p-6"
            >
                <h2
                    class="text-lg font-semibold text-slate-800 mb-4 flex items-center gap-2"
                >
                    <svg
                        class="w-5 h-5 text-purple-500"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                        ></path>
                    </svg>
                    Shift Distribution
                </h2>
                <div class="space-y-3">
                    <div
                        v-for="shift in shiftStats.shift_types"
                        :key="shift.name"
                        class="flex items-center justify-between p-3 bg-slate-50 rounded-lg hover:bg-slate-100 transition-colors duration-200"
                    >
                        <div>
                            <span class="font-medium text-slate-700">{{
                                shift.name
                            }}</span>
                            <div class="text-xs text-slate-500">
                                {{ shift.start_time }} - {{ shift.end_time }}
                            </div>
                        </div>
                        <div class="text-lg font-bold text-slate-800">
                            {{ shift.count }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employee Performance Tables -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Top Performers -->
            <div
                class="bg-white rounded-2xl border border-slate-100/50 shadow-lg hover:shadow-xl transition-all duration-300 p-6"
            >
                <h2
                    class="text-lg font-semibold text-slate-800 mb-4 flex items-center gap-2"
                >
                    <svg
                        class="w-5 h-5 text-emerald-500"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                        ></path>
                    </svg>
                    Top Performers
                </h2>
                <div class="space-y-3">
                    <div
                        v-for="employee in topPerformers"
                        :key="employee.id"
                        class="flex items-center justify-between p-3 bg-slate-50 rounded-lg hover:bg-slate-100 transition-colors duration-200"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center text-white text-sm font-bold"
                            >
                                {{ employee.name.charAt(0) }}
                            </div>
                            <div>
                                <div class="font-medium text-slate-700">
                                    {{ employee.name }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    {{ employee.department || "N/A" }} •
                                    {{ employee.position || "N/A" }}
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold text-emerald-600">
                                {{ employee.completion_rate }}%
                            </div>
                            <div class="text-xs text-slate-500">
                                {{ employee.completed_schedules }}/{{
                                    employee.total_schedules
                                }}
                                schedules
                            </div>
                        </div>
                    </div>
                    <div
                        v-if="topPerformers.length === 0"
                        class="text-center text-slate-500 py-8"
                    >
                        No schedule data available for this period
                    </div>
                </div>
            </div>

            <!-- Needs Improvement -->
            <div
                class="bg-white rounded-2xl border border-slate-100/50 shadow-lg hover:shadow-xl transition-all duration-300 p-6"
            >
                <h2
                    class="text-lg font-semibold text-slate-800 mb-4 flex items-center gap-2"
                >
                    <svg
                        class="w-5 h-5 text-amber-500"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
                        ></path>
                    </svg>
                    Needs Improvement
                </h2>
                <div class="space-y-3">
                    <div
                        v-for="employee in lowPerformers"
                        :key="employee.id"
                        class="flex items-center justify-between p-3 bg-slate-50 rounded-lg hover:bg-slate-100 transition-colors duration-200"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-500 to-amber-600 flex items-center justify-center text-white text-sm font-bold"
                            >
                                {{ employee.name.charAt(0) }}
                            </div>
                            <div>
                                <div class="font-medium text-slate-700">
                                    {{ employee.name }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    {{ employee.department || "N/A" }} •
                                    {{ employee.position || "N/A" }}
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold text-amber-600">
                                {{ employee.completion_rate }}%
                            </div>
                            <div class="text-xs text-slate-500">
                                {{ employee.completed_schedules }}/{{
                                    employee.total_schedules
                                }}
                                schedules
                            </div>
                        </div>
                    </div>
                    <div
                        v-if="lowPerformers.length === 0"
                        class="text-center text-slate-500 py-8"
                    >
                        All employees performing well!
                    </div>
                </div>
            </div>
        </div>

        <!-- Daily Trends Table -->
        <div
            class="bg-white rounded-2xl border border-slate-100/50 shadow-lg hover:shadow-xl transition-all duration-300 p-6 mb-8"
        >
            <h2
                class="text-lg font-semibold text-slate-800 mb-4 flex items-center gap-2"
            >
                <svg
                    class="w-5 h-5 text-blue-500"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M7 12l3-3 3 3 4-4m0 0l-4 4m4-4h-4"
                    ></path>
                </svg>
                Daily Schedule Trends
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr
                            class="bg-gradient-to-r from-slate-50/80 to-slate-50/50"
                        >
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider"
                            >
                                Date
                            </th>
                            <th
                                class="px-4 py-3 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider"
                            >
                                Total
                            </th>
                            <th
                                class="px-4 py-3 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider"
                            >
                                Completed
                            </th>
                            <th
                                class="px-4 py-3 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider"
                            >
                                Pending
                            </th>
                            <th
                                class="px-4 py-3 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider"
                            >
                                Cancelled
                            </th>
                            <th
                                class="px-4 py-3 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider"
                            >
                                Rate
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="trend in dailyTrends"
                            :key="trend.date"
                            class="border-t border-slate-50/50 hover:bg-gradient-to-r hover:from-blue-50/30 hover:to-purple-50/30 transition-all duration-200"
                        >
                            <td class="px-4 py-3 text-slate-700 font-medium">
                                {{ formatDate(trend.date) }}
                            </td>
                            <td class="px-4 py-3 text-center text-slate-600">
                                {{ trend.total }}
                            </td>
                            <td
                                class="px-4 py-3 text-center text-emerald-600 font-medium"
                            >
                                {{ trend.completed || 0 }}
                            </td>
                            <td class="px-4 py-3 text-center text-amber-600">
                                {{ trend.pending || 0 }}
                            </td>
                            <td class="px-4 py-3 text-center text-red-600">
                                {{ trend.cancelled || 0 }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span
                                    :class="
                                        getStatusBadgeClass(
                                            trend.total > 0
                                                ? (trend.completed /
                                                      trend.total) *
                                                      100 >=
                                                  80
                                                    ? 'completed'
                                                    : 'pending'
                                                : 'inactive',
                                        )
                                    "
                                >
                                    {{
                                        trend.total > 0
                                            ? Math.round(
                                                  (trend.completed /
                                                      trend.total) *
                                                      100,
                                              )
                                            : 0
                                    }}%
                                </span>
                            </td>
                        </tr>
                        <tr v-if="dailyTrends.length === 0">
                            <td
                                colspan="6"
                                class="px-4 py-8 text-center text-slate-500"
                            >
                                No schedule data available for this period
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Activities -->
        <div
            class="bg-white rounded-2xl border border-slate-100/50 shadow-lg hover:shadow-xl transition-all duration-300 p-6"
        >
            <h2
                class="text-lg font-semibold text-slate-800 mb-4 flex items-center gap-2"
            >
                <svg
                    class="w-5 h-5 text-purple-500"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                    ></path>
                </svg>
                Recent Activities
                <span class="text-xs text-slate-400 ml-2">Last 50 records</span>
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr
                            class="bg-gradient-to-r from-slate-50/80 to-slate-50/50"
                        >
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider"
                            >
                                Date
                            </th>
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider"
                            >
                                Employee
                            </th>
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider"
                            >
                                Shift
                            </th>
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider"
                            >
                                Time
                            </th>
                            <th
                                class="px-4 py-3 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider"
                            >
                                Status
                            </th>
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider"
                            >
                                Notes
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="activity in recentActivities"
                            :key="activity.id"
                            class="border-t border-slate-50/50 hover:bg-gradient-to-r hover:from-blue-50/30 hover:to-purple-50/30 transition-all duration-200"
                        >
                            <td
                                class="px-4 py-3 text-slate-700 whitespace-nowrap"
                            >
                                {{ formatDate(activity.date) }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-6 h-6 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white text-xs font-bold"
                                    >
                                        {{ activity.employee_name.charAt(0) }}
                                    </div>
                                    <span class="font-medium text-slate-700">{{
                                        activity.employee_name
                                    }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                {{ activity.shift_name }}
                            </td>
                            <td class="px-4 py-3 text-slate-500 text-xs">
                                {{ activity.shift_time }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span
                                    :class="
                                        getStatusBadgeClass(activity.status)
                                    "
                                >
                                    {{ activity.status }}
                                </span>
                            </td>
                            <td
                                class="px-4 py-3 text-slate-500 text-sm max-w-xs truncate"
                            >
                                {{ activity.notes || "-" }}
                            </td>
                        </tr>
                        <tr v-if="recentActivities.length === 0">
                            <td
                                colspan="6"
                                class="px-4 py-8 text-center text-slate-500"
                            >
                                No recent activities found
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
