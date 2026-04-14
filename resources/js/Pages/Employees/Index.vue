<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'

defineProps({ employees: Array })

function deleteEmployee(id) {
    if (confirm('Delete this employee?')) {
        router.delete(route('employees.destroy', id))
    }
}
</script>

<template>

    <Head title="Employees" />
    <AppLayout>
        <div class="max-w-7xl mx-auto py-8 px-4">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Employees</h1>
                <Link :href="route('employees.create')"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-500 transition">
                    + Add Employee
                </Link>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                        <tr>
                            <th class="px-5 py-3 text-left">Name</th>
                            <th class="px-5 py-3 text-left">Email</th>
                            <th class="px-5 py-3 text-left">Department</th>
                            <th class="px-5 py-3 text-left">Position</th>
                            <th class="px-5 py-3 text-left">Status</th>
                            <th class="px-5 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="emp in employees" :key="emp.id"
                            class="border-t border-gray-50 hover:bg-gray-50 transition">
                            <td class="px-5 py-4 font-medium text-gray-800">{{ emp.full_name }}</td>
                            <td class="px-5 py-4 text-gray-500">{{ emp.email }}</td>
                            <td class="px-5 py-4 text-gray-500">{{ emp.department }}</td>
                            <td class="px-5 py-4 text-gray-500">{{ emp.position }}</td>
                            <td class="px-5 py-4">
                                <span :class="[
                                    'px-2 py-1 rounded-full text-xs font-semibold',
                                    emp.status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'
                                ]">{{ emp.status }}</span>
                            </td>
                            <td class="px-5 py-4 flex gap-2">
                                <Link :href="route('employees.edit', emp.id)"
                                    class="text-blue-500 hover:underline text-xs">Edit</Link>
                                <button @click="deleteEmployee(emp.id)"
                                    class="text-red-400 hover:underline text-xs">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
