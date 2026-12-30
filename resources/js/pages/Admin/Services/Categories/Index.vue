<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import { useConfirm } from '@/composables/useConfirm';
import { Plus, Pencil, Trash2 } from '@lucide/vue';

interface ServiceCategory {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    sort_order: number;
    is_visible: boolean;
    services_count: number;
}

const props = defineProps<{
    categories: ServiceCategory[];
    flash?: {
        success?: string | null;
        errors?: { category?: string | null } | null;
    };
}>();

const inputClass =
    'w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary';

const { confirm, setLoading, state } = useConfirm();

async function deleteCategory(category: ServiceCategory): Promise<void> {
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
    router.delete(`/dashboard/services/categories/${category.id}`, {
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

const form = useForm<{
    name: string;
    slug: string;
    description: string;
    sort_order: number | null;
    is_visible: boolean;
}>({
    name: '',
    slug: '',
    description: '',
    sort_order: null,
    is_visible: true,
});

const editingId = ref<number | null>(null);
const editForm = useForm<{
    name: string;
    slug: string;
    description: string;
    sort_order: number | null;
    is_visible: boolean;
}>({
    name: '',
    slug: '',
    description: '',
    sort_order: null,
    is_visible: true,
});

function submitCategory() {
    form.post('/dashboard/services/categories');
}

function startEdit(category: ServiceCategory) {
    editingId.value = category.id;
    editForm.name = category.name;
    editForm.slug = category.slug;
    editForm.description = category.description ?? '';
    editForm.sort_order = category.sort_order;
    editForm.is_visible = category.is_visible;
    editForm.clearErrors();
}

function submitEdit(categoryId: number) {
    editForm.put(`/dashboard/services/categories/${categoryId}`);
    editingId.value = null;
}

function cancelEdit() {
    editingId.value = null;
    editForm.reset();
}
</script>

<template>
    <Head title="Service Categories" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div>
            <Link
                href="/dashboard/services"
                class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
            >
                Back to services
            </Link>

            <h1 class="text-2xl font-bold tracking-tight text-foreground">
                Service Categories
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Manage service categories and their visibility.
            </p>
        </div>

        <div
            v-if="flash?.success"
            class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800"
        >
            {{ flash.success }}
        </div>

        <div
            v-if="flash?.errors?.category"
            class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800"
        >
            {{ flash.errors.category }}
        </div>

        <!-- Create category -->
        <form
            @submit.prevent="submitCategory"
            class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
        >
            <h2 class="mb-5 font-semibold text-foreground">Create Category</h2>

            <div class="grid gap-5 sm:grid-cols-4">
                <div class="sm:col-span-2">
                    <label
                        for="category-name"
                        class="mb-2 block text-sm font-medium"
                    >
                        Name *
                    </label>
                    <input
                        id="category-name"
                        v-model="form.name"
                        type="text"
                        required
                        maxlength="100"
                        :class="inputClass"
                    />
                    <p
                        v-if="form.errors.name"
                        class="mt-1 text-sm text-destructive"
                    >
                        {{ form.errors.name }}
                    </p>
                </div>

                <div>
                    <label
                        for="category-slug"
                        class="mb-2 block text-sm font-medium"
                    >
                        Slug
                    </label>
                    <input
                        id="category-slug"
                        v-model="form.slug"
                        type="text"
                        maxlength="120"
                        :class="inputClass"
                    />
                    <p
                        v-if="form.errors.slug"
                        class="mt-1 text-sm text-destructive"
                    >
                        {{ form.errors.slug }}
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <label
                        for="category-description"
                        class="mb-2 block text-sm font-medium"
                    >
                        Description
                    </label>
                    <textarea
                        id="category-description"
                        v-model="form.description"
                        rows="3"
                        maxlength="1000"
                        :class="inputClass"
                    />
                    <p
                        v-if="form.errors.description"
                        class="mt-1 text-sm text-destructive"
                    >
                        {{ form.errors.description }}
                    </p>
                </div>

                <div>
                    <label
                        for="category-sort-order"
                        class="mb-2 block text-sm font-medium"
                    >
                        Sort order
                    </label>
                    <input
                        id="category-sort-order"
                        v-model.number="form.sort_order"
                        type="number"
                        min="0"
                        max="10000"
                        :class="inputClass"
                    />
                </div>

                <div class="flex items-end">
                    <label
                        for="category-visible"
                        class="mb-0 block pr-2 text-sm font-medium"
                    >
                        Visible
                    </label>
                    <input
                        id="category-visible"
                        v-model="form.is_visible"
                        type="checkbox"
                        class="rounded border-input bg-background text-primary focus:ring-primary"
                    />
                </div>

                <div class="flex items-end sm:col-span-4">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:opacity-50"
                    >
                        <Plus class="size-4" />
                        Create category
                    </button>
                </div>
            </div>
        </form>

        <!-- Categories list -->
        <div
            class="overflow-hidden rounded-xl border border-sidebar-border bg-card"
        >
            <table class="w-full text-sm">
                <thead class="border-b border-sidebar-border bg-muted/40">
                    <tr>
                        <th class="px-5 py-3 font-medium">Name</th>
                        <th class="px-5 py-3 font-medium">Slug</th>
                        <th class="px-5 py-3 font-medium">Services</th>
                        <th class="px-5 py-3 font-medium">Visible</th>
                        <th class="px-5 py-3 font-medium">Sort order</th>
                        <th class="px-5 py-3 text-right font-medium">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border">
                    <tr v-for="category in categories" :key="category.id">
                        <td class="px-5 py-4">
                            <p class="font-medium text-foreground">
                                {{ category.name }}
                            </p>
                            <p
                                v-if="category.description"
                                class="mt-0.5 line-clamp-2 text-xs text-muted-foreground"
                            >
                                {{ category.description }}
                            </p>
                        </td>
                        <td class="px-5 py-4 text-muted-foreground">
                            {{ category.slug }}
                        </td>
                        <td class="px-5 py-4 text-muted-foreground">
                            {{ category.services_count }}
                        </td>
                        <td class="px-5 py-4">
                            <span
                                class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium"
                                :class="
                                    category.is_visible
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-yellow-100 text-yellow-700'
                                "
                            >
                                {{ category.is_visible ? 'Visible' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-muted-foreground">
                            {{ category.sort_order }}
                        </td>
                        <td class="px-5 py-4">
                            <div
                                v-if="editingId !== category.id"
                                class="flex items-center justify-end gap-3"
                            >
                                <button
                                    type="button"
                                    @click="startEdit(category)"
                                    class="text-muted-foreground transition hover:text-primary"
                                    title="Edit category"
                                >
                                    <Pencil class="size-4" />
                                </button>
                                <button
                                    type="button"
                                    @click="deleteCategory(category)"
                                    class="text-muted-foreground transition hover:text-destructive"
                                    title="Delete category"
                                >
                                    <Trash2 class="size-4" />
                                </button>
                            </div>
                            <div
                                v-else
                                class="flex items-center justify-end gap-3"
                            >
                                <form
                                    @submit.prevent="submitEdit(category.id)"
                                    class="flex gap-2"
                                >
                                    <input
                                        v-model="editForm.name"
                                        type="text"
                                        class="w-32 rounded-lg border border-input bg-background px-2 py-1.5 text-sm outline-none focus:border-primary"
                                    />
                                    <button
                                        type="submit"
                                        :disabled="editForm.processing"
                                        class="rounded-lg bg-primary px-2 py-1.5 text-xs font-medium text-primary-foreground transition hover:opacity-90 disabled:opacity-50"
                                    >
                                        Save
                                    </button>
                                    <button
                                        type="button"
                                        @click="cancelEdit"
                                        class="rounded-lg border border-sidebar-border px-2 py-1.5 text-xs font-medium text-muted-foreground transition hover:bg-muted"
                                    >
                                        Cancel
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="categories.length === 0">
                        <td
                            colspan="6"
                            class="px-5 py-12 text-center text-muted-foreground"
                        >
                            No categories yet. Create your first category above.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
