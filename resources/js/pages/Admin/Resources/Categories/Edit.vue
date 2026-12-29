<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save } from '@lucide/vue';

interface ResourceCategory {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    sort_order: number;
    is_visible: boolean;
}

const props = defineProps<{
    category: ResourceCategory;
}>();

const pageTitle = computed(() => `Edit ${props.category.name}`);

const form = useForm<{
    name: string;
    slug: string;
    description: string;
    sort_order: number | null;
    is_visible: boolean;
}>({
    name: props.category.name,
    slug: props.category.slug,
    description: props.category.description ?? '',
    sort_order: props.category.sort_order,
    is_visible: props.category.is_visible,
});

function submit(): void {
    form.transform((data) => ({
        ...data,
        _method: 'put',
    })).post(`/dashboard/resources/categories/${props.category.id}`);
}

const inputClass =
    'w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary';
</script>

<template>
    <Head :title="pageTitle" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div>
            <Link
                href="/dashboard/resources/categories"
                class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Back to categories
            </Link>

            <h1 class="text-2xl font-bold tracking-tight text-foreground">
                Edit Resource Category
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Update "{{ category.name }}".
            </p>
        </div>

        <form @submit.prevent="submit" class="space-y-6">
            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">
                    Category information
                </h2>

                <div class="space-y-5">
                    <div>
                        <label
                            for="name"
                            class="mb-2 block text-sm font-medium"
                        >
                            Name *
                        </label>
                        <input
                            id="name"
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
                            for="slug"
                            class="mb-2 block text-sm font-medium"
                        >
                            Slug *
                        </label>
                        <input
                            id="slug"
                            v-model="form.slug"
                            type="text"
                            required
                            maxlength="120"
                            :class="inputClass"
                        />
                        <p class="mt-1 text-xs text-muted-foreground">
                            URL-friendly identifier. Only lowercase letters,
                            numbers, and hyphens.
                        </p>
                        <p
                            v-if="form.errors.slug"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.slug }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="description"
                            class="mb-2 block text-sm font-medium"
                        >
                            Description
                        </label>
                        <textarea
                            id="description"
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

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label
                                for="sort_order"
                                class="mb-2 block text-sm font-medium"
                            >
                                Sort Order
                            </label>
                            <input
                                id="sort_order"
                                v-model.number="form.sort_order"
                                type="number"
                                min="0"
                                max="10000"
                                :class="inputClass"
                            />
                            <p
                                v-if="form.errors.sort_order"
                                class="mt-1 text-sm text-destructive"
                            >
                                {{ form.errors.sort_order }}
                            </p>
                        </div>

                        <label
                            class="flex items-center gap-3 text-sm font-medium"
                        >
                            <input
                                v-model="form.is_visible"
                                type="checkbox"
                                class="size-4 rounded border-input accent-primary"
                            />
                            Visible on public site
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <Link
                    href="/dashboard/resources/categories"
                    class="inline-flex items-center justify-center rounded-lg border border-sidebar-border px-4 py-2.5 text-sm font-medium transition hover:bg-muted"
                >
                    Cancel
                </Link>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:opacity-50"
                >
                    <Save class="size-4" />
                    {{ form.processing ? 'Saving...' : 'Save changes' }}
                </button>
            </div>
        </form>
    </div>
</template>
