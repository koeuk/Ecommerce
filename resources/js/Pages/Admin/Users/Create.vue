<script setup>
import { computed } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '../Components/AdminLayout.vue'
import FlashMessages from '@/Components/Admin/FlashMessages.vue'

const props = defineProps({
    roles: { type: Array, required: true },
})

const defaultRole = computed(() =>
    props.roles.find((role) => role.value === 'staff')?.value ?? props.roles[0]?.value ?? '',
)

const form = useForm({
    name: '',
    email: '',
    phone: '',
    role: defaultRole.value,
    password: '',
    password_confirmation: '',
})

const submit = () => form.post(route('admin.users.store'))

const fieldClass = (hasError) => [
    'block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand-600 focus:ring-brand-600 dark:border-gray-600 dark:bg-gray-700 dark:text-white',
    hasError && 'border-red-500 focus:border-red-500 focus:ring-red-500',
]
</script>

<template>
    <Head title="Create user" />

    <AdminLayout>
        <main class="p-4 pt-20 md:ml-64">
            <FlashMessages />

            <div class="mx-auto max-w-3xl">
                <div class="mb-6">
                    <Link
                        :href="route('admin.users.index')"
                        class="text-sm font-medium text-brand-700 hover:underline dark:text-brand-400"
                    >
                        ← Users
                    </Link>
                    <h1 class="mt-3 text-2xl font-semibold text-gray-900 dark:text-white">Create user</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Add a customer or team account and choose its access level.
                    </p>
                </div>

                <form
                    class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    @submit.prevent="submit"
                >
                    <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
                        <div class="sm:col-span-2">
                            <label for="name" class="mb-1.5 block text-sm font-medium text-gray-800 dark:text-gray-100">Full name</label>
                            <input id="name" v-model="form.name" autocomplete="name" required :class="fieldClass(form.errors.name)" />
                            <p v-if="form.errors.name" class="mt-1 text-xs text-red-600">{{ form.errors.name }}</p>
                        </div>

                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-medium text-gray-800 dark:text-gray-100">Email address</label>
                            <input id="email" v-model="form.email" type="email" autocomplete="email" required :class="fieldClass(form.errors.email)" />
                            <p v-if="form.errors.email" class="mt-1 text-xs text-red-600">{{ form.errors.email }}</p>
                        </div>

                        <div>
                            <label for="phone" class="mb-1.5 block text-sm font-medium text-gray-800 dark:text-gray-100">Phone <span class="font-normal text-gray-400">(optional)</span></label>
                            <input id="phone" v-model="form.phone" type="tel" autocomplete="tel" :class="fieldClass(form.errors.phone)" />
                            <p v-if="form.errors.phone" class="mt-1 text-xs text-red-600">{{ form.errors.phone }}</p>
                        </div>

                        <div>
                            <label for="role" class="mb-1.5 block text-sm font-medium text-gray-800 dark:text-gray-100">Account role</label>
                            <select id="role" v-model="form.role" required :class="fieldClass(form.errors.role)">
                                <option v-for="role in roles" :key="role.value" :value="role.value">{{ role.label }}</option>
                            </select>
                            <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">This controls which admin areas the user can access.</p>
                            <p v-if="form.errors.role" class="mt-1 text-xs text-red-600">{{ form.errors.role }}</p>
                        </div>

                        <div class="hidden sm:block" />

                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-medium text-gray-800 dark:text-gray-100">Temporary password</label>
                            <input id="password" v-model="form.password" type="password" autocomplete="new-password" required :class="fieldClass(form.errors.password)" />
                            <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Use at least 8 characters.</p>
                            <p v-if="form.errors.password" class="mt-1 text-xs text-red-600">{{ form.errors.password }}</p>
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-800 dark:text-gray-100">Confirm password</label>
                            <input id="password_confirmation" v-model="form.password_confirmation" type="password" autocomplete="new-password" required :class="fieldClass(form.errors.password_confirmation)" />
                            <p v-if="form.errors.password_confirmation" class="mt-1 text-xs text-red-600">{{ form.errors.password_confirmation }}</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-gray-100 px-5 py-4 dark:border-gray-700 sm:px-6">
                        <Link
                            :href="route('admin.users.index')"
                            class="rounded-lg px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                        >Cancel</Link>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-lg bg-brand-700 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-800 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            {{ form.processing ? 'Creating…' : 'Create user' }}
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </AdminLayout>
</template>
