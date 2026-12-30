<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import { useConfirm } from '@/composables/useConfirm';
import { ArrowLeft, Pencil, Plus, Trash2, X } from '@lucide/vue';

interface Category {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    topics: string[] | null;
    sort_order: number;
    courses_count: number;
}

const props = defineProps<{
    categories: Category[];
    flash?: {
        success?: string | null;
    };
}>();

const inputClass =
    'w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary';

const createForm = useForm({
    name: '',
    slug: '',
    description: '',
    topics: '',
    sort_order: 0,
});

const editingId = ref<number | null>(null);
const editForm = useForm({
    name: '',
    slug: '',
    description: '',
    topics: '',
    sort_order: 0,
});

function submitCreate() {
    createForm
        .transform((data) => ({
            ...data,
            topics: data.topics
                .split(',')
                .map((topic: string) => topic.trim())
                .filter(Boolean),
        }))
        .post('/dashboard/learning/categories', {
            preserveScroll: true,
            onSuccess: () => createForm.reset(),
        });
}

function startEdit(category: Category) {
    editingId.value = category.id;
    editForm.name = category.name;
    editForm.slug = category.slug;
    editForm.description = category.description ?? '';
    editForm.topics = (category.topics ?? []).join(', ');
    editForm.sort_order = category.sort_order;
    editForm.clearErrors();
}

function cancelEdit() {
    editingId.value = null;
}

function submitEdit(id: number) {
    editForm
        .transform((data) => ({
            ...data,
            topics: data.topics
                .split(',')
                .map((topic: string) => topic.trim())
                .filter(Boolean),
        }))
        .put(`/dashboard/learning/categories/${id}`, {
            preserveScroll: true,
            onSuccess: () => cancelEdit(),
        });
}

const { confirm, setLoading, state } = useConfirm();

async function deleteCategory(category: Category): Promise<void> {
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
    router.delete(`/dashboard/learning/categories/${category.id}`, {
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
    <Head title="Learning Categories" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div>
            <Link
                href="/dashboard/learning"
                class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Back to learning management
            </Link>

            <h1 class="text-2xl font-bold tracking-tight text-foreground">
                Course Categories
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Organize courses into learning areas.
            </p>
        </div>

        <div
            v-if="flash?.success"
            class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800"
        >
            {{ flash.success }}
        </div>

        <form
            @submit.prevent="submitCreate"
            class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
        >
            <h2 class="mb-5 font-semibold text-foreground">Add a category</h2>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-2 block text-sm font-medium">
                        Category name *
                    </label>
                    <input
                        id="name"
                        v-model="createForm.name"
                        type="text"
                        required
                        maxlength="100"
                        placeholder="e.g. Project Management Fundamentals"
                        :class="inputClass"
                    />
                    <p
                        v-if="createForm.errors.name"
                        class="mt-1 text-sm text-destructive"
                    >
                        {{ createForm.errors.name }}
                    </p>
                </div>

                <div>
                    <label for="slug" class="mb-2 block text-sm font-medium">
                        URL slug
                    </label>
                    <input
                        id="slug"
                        v-model="createForm.slug"
                        type="text"
                        maxlength="120"
                        placeholder="Leave blank to generate automatically"
                        :class="inputClass"
                    />
                    <p
                        v-if="createForm.errors.slug"
                        class="mt-1 text-sm text-destructive"
                    >
                        {{ createForm.errors.slug }}
                    </p>
                </div>

                <div>
                    <label
                        for="sort_order"
                        class="mb-2 block text-sm font-medium"
                    >
                        Display order
                    </label>
                    <input
                        id="sort_order"
                        v-model.number="createForm.sort_order"
                        type="number"
                        min="0"
                        :class="inputClass"
                    />
                </div>

                <div>
                    <label for="topics" class="mb-2 block text-sm font-medium">
                        Topics
                    </label>
                    <input
                        id="topics"
                        v-model="createForm.topics"
                        type="text"
                        placeholder="Topic one, Topic two, Topic three"
                        :class="inputClass"
                    />
                    <p class="mt-1 text-xs text-muted-foreground">
                        Separate topics with commas.
                    </p>
                    <p
                        v-if="createForm.errors.topics"
                        class="mt-1 text-sm text-destructive"
                    >
                        {{ createForm.errors.topics }}
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <label
                        for="description"
                        class="mb-2 block text-sm font-medium"
                    >
                        Description
                    </label>
                    <textarea
                        id="description"
                        v-model="createForm.description"
                        rows="3"
                        maxlength="1000"
                        :class="inputClass"
                    />
                    <p
                        v-if="createForm.errors.description"
                        class="mt-1 text-sm text-destructive"
                    >
                        {{ createForm.errors.description }}
                    </p>
                </div>
            </div>

            <button
                type="submit"
                :disabled="createForm.processing"
                class="mt-6 inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:opacity-50"
            >
                <Plus class="size-4" />
                Add category
            </button>
        </form>

        <div class="rounded-xl border border-sidebar-border bg-card">
            <div class="border-b border-sidebar-border p-5">
                <h2 class="font-semibold text-foreground">All categories</h2>
            </div>

            <div
                v-if="props.categories.length === 0"
                class="px-6 py-12 text-center"
            >
                <h3 class="font-semibold text-foreground">No categories yet</h3>
                <p class="mt-2 text-sm text-muted-foreground">
                    Add your first category above.
                </p>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted/50 text-muted-foreground">
                        <tr>
                            <th class="px-5 py-3 font-medium">Category</th>
                            <th class="px-5 py-3 font-medium">Courses</th>
                            <th class="px-5 py-3 font-medium">Order</th>
                            <th class="px-5 py-3 text-right font-medium">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sidebar-border">
                        <template
                            v-for="category in props.categories"
                            :key="category.id"
                        >
                            <tr
                                v-if="editingId !== category.id"
                                class="transition hover:bg-muted/30"
                            >
                                <td class="max-w-sm px-5 py-4">
                                    <p
                                        class="truncate font-medium text-foreground"
                                    >
                                        {{ category.name }}
                                    </p>
                                    <p
                                        class="mt-1 truncate text-xs text-muted-foreground"
                                    >
                                        /{{ category.slug }}
                                    </p>
                                    <p
                                        v-if="category.description"
                                        class="mt-1 line-clamp-2 text-xs text-muted-foreground"
                                    >
                                        {{ category.description }}
                                    </p>
                                </td>
                                <td class="px-5 py-4 text-muted-foreground">
                                    {{ category.courses_count }}
                                </td>
                                <td class="px-5 py-4 text-muted-foreground">
                                    {{ category.sort_order }}
                                </td>
                                <td class="px-5 py-4">
                                    <div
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
                                </td>
                            </tr>

                            <tr v-else>
                                <td colspan="4" class="px-5 py-4">
                                    <form
                                        @submit.prevent="
                                            submitEdit(category.id)
                                        "
                                        class="grid gap-4 sm:grid-cols-2"
                                    >
                                        <div>
                                            <label
                                                :for="`edit-name-${category.id}`"
                                                class="mb-2 block text-sm font-medium"
                                            >
                                                Category name *
                                            </label>
                                            <input
                                                :id="`edit-name-${category.id}`"
                                                v-model="editForm.name"
                                                type="text"
                                                required
                                                maxlength="100"
                                                :class="inputClass"
                                            />
                                            <p
                                                v-if="editForm.errors.name"
                                                class="mt-1 text-sm text-destructive"
                                            >
                                                {{ editForm.errors.name }}
                                            </p>
                                        </div>
                                        <div>
                                            <label
                                                :for="`edit-slug-${category.id}`"
                                                class="mb-2 block text-sm font-medium"
                                            >
                                                URL slug
                                            </label>
                                            <input
                                                :id="`edit-slug-${category.id}`"
                                                v-model="editForm.slug"
                                                type="text"
                                                maxlength="120"
                                                :class="inputClass"
                                            />
                                            <p
                                                v-if="editForm.errors.slug"
                                                class="mt-1 text-sm text-destructive"
                                            >
                                                {{ editForm.errors.slug }}
                                            </p>
                                        </div>
                                        <div>
                                            <label
                                                :for="`edit-topics-${category.id}`"
                                                class="mb-2 block text-sm font-medium"
                                            >
                                                Topics
                                            </label>
                                            <input
                                                :id="`edit-topics-${category.id}`"
                                                v-model="editForm.topics"
                                                type="text"
                                                :class="inputClass"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                :for="`edit-sort-${category.id}`"
                                                class="mb-2 block text-sm font-medium"
                                            >
                                                Display order
                                            </label>
                                            <input
                                                :id="`edit-sort-${category.id}`"
                                                v-model.number="
                                                    editForm.sort_order
                                                "
                                                type="number"
                                                min="0"
                                                :class="inputClass"
                                            />
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label
                                                :for="`edit-desc-${category.id}`"
                                                class="mb-2 block text-sm font-medium"
                                            >
                                                Description
                                            </label>
                                            <textarea
                                                :id="`edit-desc-${category.id}`"
                                                v-model="editForm.description"
                                                rows="2"
                                                maxlength="1000"
                                                :class="inputClass"
                                            />
                                        </div>
                                        <div
                                            class="flex items-center gap-3 sm:col-span-2"
                                        >
                                            <button
                                                type="submit"
                                                :disabled="editForm.processing"
                                                class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:opacity-50"
                                            >
                                                Save changes
                                            </button>
                                            <button
                                                type="button"
                                                @click="cancelEdit"
                                                class="inline-flex items-center justify-center gap-2 rounded-lg border border-sidebar-border px-4 py-2.5 text-sm font-medium transition hover:bg-muted"
                                            >
                                                <X class="size-4" />
                                                Cancel
                                            </button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
