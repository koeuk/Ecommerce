<script setup>
import { ref, watch } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { debounce } from '@/utils/debounce'
import AdminLayout from '../Components/AdminLayout.vue'
import PageHeader from '@/Components/Admin/PageHeader.vue'
import FlashMessages from '@/Components/Admin/FlashMessages.vue'

const props = defineProps({
    users: { type: Object, required: true },
    search: { type: String, default: '' },
})

const query = ref(props.search)
const refresh = debounce(() => {
    router.get(route('admin.users.index'), { search: query.value || undefined }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    })
}, 300)

watch(query, refresh)
</script>

<template>
    <Head title="Users" />

    <AdminLayout>
        <main class="p-4 pt-20 md:ml-64">
            <FlashMessages />

            <PageHeader
                title="Users"
                :subtitle="`${users.total} account${users.total === 1 ? '' : 's'}`"
                action-label="Create user"
                :action-href="route('admin.users.create')"
            />

            <div class="mb-4">
                <label for="user-search" class="sr-only">Search users</label>
                <input
                    id="user-search"
                    v-model="query"
                    type="search"
                    placeholder="Search by name or email…"
                    class="w-full max-w-sm rounded-lg border-gray-300 text-sm focus:border-brand-600 focus:ring-brand-600 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                />
            </div>

            <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <table class="w-full text-left text-sm text-gray-600 dark:text-gray-300">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-5 py-3">User</th>
                            <th scope="col" class="px-5 py-3">Role</th>
                            <th scope="col" class="px-5 py-3">Status</th>
                            <th scope="col" class="px-5 py-3">Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="user in users.data"
                            :key="user.id"
                            class="border-t border-gray-100 dark:border-gray-700"
                        >
                            <td class="px-5 py-4">
                                <p class="font-medium text-gray-900 dark:text-white">{{ user.name }}</p>
                                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">{{ user.email }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap gap-1.5">
                                    <span
                                        v-for="role in user.roles"
                                        :key="role"
                                        class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-700 dark:text-gray-200"
                                    >{{ role }}</span>
                                    <span v-if="user.roles.length === 0" class="text-gray-400">—</span>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="user.is_active
                                        ? 'bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-300'
                                        : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'"
                                >{{ user.is_active ? 'Active' : 'Inactive' }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-gray-500 dark:text-gray-400">
                                {{ user.joined_at }}
                            </td>
                        </tr>
                        <tr v-if="users.data.length === 0">
                            <td colspan="4" class="px-5 py-12 text-center">
                                <p class="font-medium text-gray-800 dark:text-gray-100">No users found</p>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Try a different search or create a user.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="users.links.length > 3" class="mt-4 flex flex-wrap gap-1">
                <Link
                    v-for="link in users.links"
                    :key="link.label"
                    :href="link.url || ''"
                    :class="[
                        'rounded-lg border px-3 py-1.5 text-sm',
                        link.active
                            ? 'border-brand-700 bg-brand-700 text-white'
                            : 'border-gray-300 text-gray-600 dark:border-gray-600 dark:text-gray-300',
                        !link.url && 'pointer-events-none opacity-40',
                    ]"
                    v-html="link.label"
                />
            </div>
        </main>
    </AdminLayout>
</template>
