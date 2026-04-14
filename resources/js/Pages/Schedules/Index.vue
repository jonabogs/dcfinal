<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'

defineProps({ schedules: Array })

function deleteSchedule(id) {
    if (confirm('Remove this schedule?')) {
        router.delete(route('schedules.destroy', id))
    }
}
</script>

<template>

    <Head title="Schedules" />
    <AppLayout>
        <div class="max-w-7xl mx-auto py-8 px-4">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Schedules</h1>
                <Link :href="route('schedules.create')"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-500">
                    + Assign Schedule
                </Link>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                        <tr>
                            <th class="px-5 py-3 text-left">Employee</th>
                            <th class="px-5 py-3 text-left">Shift</th>
                            <th class="px-5 py-3 text-left">Time</th>
                            <th class="px-5 py-3 text-left">Date</th>
                            <th class="px-5 py-3 text-left">Notes</th>
                            <th class="px-5 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="s in schedules" :key="s.id" class="border-t border-gray-50 hover:bg-gray-50">
                            <td class="px-5 py-4 font-medium text-gray-800">{{ s.employee_name }}</td>
                            <td class="px-5 py-4 text-gray-600">{{ s.shift_name }}</td>
                            <td class="px-5 py-4 text-gray-500 font-mono text-xs">{{ s.start_time }} – {{ s.end_time }}
                            </td>
                            <td class="px-5 py-4 text-gray-500">{{ s.date }}</td>
                            <td class="px-5 py-4 text-gray-400 text-xs">{{ s.notes ?? '—' }}</td>
                            <td class="px-5 py-4 flex gap-2">
                                <Link :href="route('schedules.edit', s.id)"
                                    class="text-blue-500 hover:underline text-xs">Edit</Link>
                                <button @click="deleteSchedule(s.id)"
                                    class="text-red-400 hover:underline text-xs">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
