<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import { useConfirm } from '@/composables/useConfirm';
import { ArrowLeft, Plus, Pencil, Trash2, ArrowUpDown } from '@lucide/vue';

interface ResourceCategory {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    sort_order: number;
    is_visible: boolean;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface CategoryPagination {
    data: ResourceCategory[];
    current_page: number;
    last_page: number;
    total: number;
    links: PaginationLink[];
}

const props = defineProps<{
    categories: CategoryPagination;
    flash?: {
        success?: string | null;
    };
}>();

const { confirm, setLoading, state } = useConfirm();

async function deleteCategory(category: ResourceCategory): Promise<void> {
    const ok = await confirm({
        title: `Delete ${category.name}?`,
        description: 'This action will permanently delete this category. This operation cannot be undone.',
        confirmLabel: 'Delete category',
        destructive: true,
    })

    if (!ok) {
        return
    }

    setLoading(true)
    router.delete(`/dashboard/resources/categories/${category.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            setLoading(false)
            state.open = false
            toast.success('Category deleted successfully.')
        },
        onError: () => {
            setLoading(false)
            state.open = false
            toast.error('Unable to delete this category. Please try again.')
        },
    })
}
</script>

<template>
    <Head title="Resource Categories" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div>
            <Link
                href="/dashboard"
                class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Back to dashboard
            </Link>

            <div
                class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
            >
                <div>
                    <h1
                        class="text-2xl font-bold tracking-tight text-foreground"
                    >
                        Resource Categories
                    </h1>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Organize downloadable resources into categories for
                        easier browsing.
                    </p>
                </div>

                <Link
                    href="/dashboard/resources/categories/create"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90"
                >
                    <Plus class="size-4" />
                    Add category
                </Link>
            </div>
        </div>

        <div
            v-if="flash?.success"
            class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800"
        >
            {{ flash.success }}
        </div>

        <div
            class="overflow-hidden rounded-xl border border-sidebar-border bg-card"
        >
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left text-sm">
                    <thead class="border-b border-sidebar-border bg-muted/40">
                        <tr>
                            <th class="w-10 px-5 py-3 font-medium">Order</th>
                            <th class="px-5 py-3 font-medium">Name</th>
                            <th class="px-5 py-3 font-medium">Slug</th>
                            <th class="px-5 py-3 font-medium">Visibility</th>
                            <th class="px-5 py-3 text-right font-medium">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="category in categories.data"
                            :key="category.id"
                            class="border-b border-sidebar-border last:border-0"
                        >
                            <td class="px-5 py-4">
                                <span
                                    class="inline-flex items-center gap-1.5 text-muted-foreground"
                                >
                                    <ArrowUpDown class="size-3.5" />
                                    {{ category.sort_order }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-foreground">
                                    {{ category.name }}
                                </p>
                                <p
                                    v-if="category.description"
                                    class="mt-0.5 max-w-sm truncate text-xs text-muted-foreground"
                                >
                                    {{ category.description }}
                                </p>
                            </td>
                            <td
                                class="px-5 py-4 font-mono text-sm text-muted-foreground"
                            >
                                {{ category.slug }}
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="
                                        category.is_visible
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-red-100 text-red-700'
                                    "
                                >
                                    {{
                                        category.is_visible
                                            ? 'Visible'
                                            : 'Hidden'
                                    }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div
                                    class="flex items-center justify-end gap-3"
                                >
                                    <Link
                                        :href="`/dashboard/resources/categories/${category.id}/edit`"
                                        class="text-muted-foreground transition hover:text-primary"
                                        title="Edit category"
                                    >
                                        <Pencil class="size-4" />
                                    </Link>
                                    <button
                                        type="button"
                                        @click="deleteCategory(category)"
                                        class="text-muted-foreground transition hover:text-destructive"
                                        title="Delete category"
                                    >
                                        <Trash2 class="size-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="categories.data.length === 0">
                            <td
                                colspan="5"
                                class="px-5 py-12 text-center text-muted-foreground"
                            >
                                No resource categories yet. Create your first
                                category.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                v-if="categories.last_page > 1"
                class="flex flex-wrap items-center gap-2 border-t border-sidebar-border px-5 py-4"
            >
                <template v-for="link in categories.links" :key="link.label">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        class="rounded-lg px-3 py-1.5 text-sm transition"
                        :class="
                            link.active
                                ? 'bg-primary text-primary-foreground'
                                : 'text-muted-foreground hover:bg-muted hover:text-foreground'
                        "
                    >
                        {{ link.label }}
                    </Link>
                    <span
                        v-else
                        class="px-3 py-1.5 text-sm text-muted-foreground/50"
                    >
                        {{ link.label }}
                    </span>
                </template>
            </div>
        </div>
    </div>
</template>
