<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'

defineProps({ shifts: Array })

function deleteShift(id) {
    if (confirm('Delete this shift?')) {
        router.delete(route('shifts.destroy', id))
    }
}
</script>

<template>

    <Head title="Shifts" />
    <AppLayout>
        <div class="max-w-5xl mx-auto py-8 px-4">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Shifts</h1>
                <Link :href="route('shifts.create')"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-500">
                    + New Shift
                </Link>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div v-for="shift in shifts" :key="shift.id"
                    class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-semibold text-gray-800">{{ shift.name }}</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ shift.start_time }} → {{ shift.end_time }}
                            </p>
                            <p v-if="shift.description" class="text-xs text-gray-400 mt-2">{{ shift.description }}</p>
                        </div>
                        <span class="text-xs bg-blue-50 text-blue-600 px-2 py-1 rounded-full font-semibold">
                            {{ shift.schedules_count }} schedules
                        </span>
                    </div>
                    <div class="flex gap-3 mt-4 pt-4 border-t border-gray-50">
                        <Link :href="route('shifts.edit', shift.id)" class="text-sm text-blue-500 hover:underline">Edit
                        </Link>
                        <button @click="deleteShift(shift.id)"
                            class="text-sm text-red-400 hover:underline">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
