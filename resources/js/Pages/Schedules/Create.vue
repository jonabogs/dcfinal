<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
    employees: Array,
    shifts: Array,
})

const form = useForm({
    employee_id: '',
    shift_id: '',
    date: '',
    notes: '',
})

function submit() {
    form.post(route('schedules.store'))
}
</script>

<template>

    <Head title="Assign Schedule" />
    <AppLayout>
        <div class="max-w-lg mx-auto py-8 px-4">
            <div class="flex items-center gap-3 mb-6">
                <Link :href="route('schedules.index')" class="text-gray-400 hover:text-gray-600">←</Link>
                <h1 class="text-2xl font-bold text-gray-800">Assign Schedule</h1>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Employee</label>
                    <select v-model="form.employee_id"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                        <option value="" disabled>Select employee...</option>
                        <option v-for="e in employees" :key="e.id" :value="e.id">
                            {{ e.first_name }} {{ e.last_name }}
                        </option>
                    </select>
                    <p v-if="form.errors.employee_id" class="text-red-500 text-xs mt-1">{{ form.errors.employee_id }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Shift</label>
                    <select v-model="form.shift_id"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
                        <option value="" disabled>Select shift...</option>
                        <option v-for="s in shifts" :key="s.id" :value="s.id">
                            {{ s.name }} ({{ s.start_time }} – {{ s.end_time }})
                        </option>
                    </select>
                    <p v-if="form.errors.shift_id" class="text-red-500 text-xs mt-1">{{ form.errors.shift_id }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                    <input v-model="form.date" type="date"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300" />
                    <p v-if="form.errors.date" class="text-red-500 text-xs mt-1">{{ form.errors.date }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes (optional)</label>
                    <textarea v-model="form.notes" rows="2"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <Link :href="route('schedules.index')"
                        class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600">Cancel</Link>
                    <button type="submit" :disabled="form.processing"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-500 disabled:opacity-50">
                        Assign
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
