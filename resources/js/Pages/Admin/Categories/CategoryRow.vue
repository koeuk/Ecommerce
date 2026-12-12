<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
    node: { type: Object, required: true },
})

defineEmits(['delete'])

const expanded = ref(false)
</script>

<template>
    <tr class="border-t border-gray-100 transition-colors hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700/40">
        <td class="px-5 py-3">
            <div class="flex min-w-0 items-center">
                <span class="truncate font-medium text-gray-900 dark:text-white">{{ node.name.en }}</span>
                <span
                    v-if="node.is_featured"
                    class="ml-2 shrink-0 rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-medium text-amber-700 dark:bg-amber-900/40 dark:text-amber-300"
                >
                    Featured
                </span>
            </div>
        </td>
        <td class="truncate px-4 py-3 font-mono text-xs text-gray-500 dark:text-gray-400" :title="node.slug">{{ node.slug }}</td>
        <td class="px-4 py-3 text-center tabular-nums">{{ node.products_count }}</td>
        <td class="px-4 py-3">
            <span
                class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium"
                :class="node.is_active
                    ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300'
                    : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400'"
            >
                {{ node.is_active ? 'Active' : 'Inactive' }}
            </span>
        </td>
        <td class="whitespace-nowrap px-4 py-3 text-right">
            <Link
                :href="route('admin.categories.edit', node.id)"
                class="inline-flex items-center rounded-md px-2.5 py-1.5 text-xs font-medium text-brand-700 hover:bg-brand-50 dark:text-brand-300 dark:hover:bg-brand-900/30"
            >
                Edit
            </Link>
            <button
                type="button"
                class="ml-1 inline-flex items-center rounded-md px-2.5 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
                @click="$emit('delete', node)"
            >
                Delete
            </button>
        </td>
    </tr>

</template>
