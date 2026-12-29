<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save, Send, X, Download } from '@lucide/vue';

interface ProfessionalDocument {
    id: number;
    title: string;
    slug: string;
    description: string | null;
    document_type: string;
    file_path: string | null;
    original_filename: string | null;
    file_type: string | null;
    file_size: number | null;
    is_primary_cv: boolean;
    is_featured: boolean;
    sort_order: number;
    status: 'draft' | 'published';
    published_at: string | null;
}

const props = defineProps<{
    document: ProfessionalDocument;
    documentTypes: Record<string, string>;
}>();

const form = useForm<{
    title: string;
    slug: string;
    description: string;
    document_type: string;
    file: File | null;
    is_primary_cv: boolean;
    is_featured: boolean;
    sort_order: number | null;
    status: 'draft' | 'published';
    published_at: string;
}>({
    title: props.document.title,
    slug: props.document.slug,
    description: props.document.description ?? '',
    document_type: props.document.document_type,
    file: null,
    is_primary_cv: props.document.is_primary_cv,
    is_featured: props.document.is_featured,
    sort_order: props.document.sort_order,
    status: props.document.status,
    published_at: toDatetimeLocalValue(props.document.published_at),
});

const selectedFileName = ref<string | null>(null);

function toDatetimeLocalValue(date: string | null): string {
    if (!date) return '';

    const parsed = new Date(date);
    const pad = (value: number) => String(value).padStart(2, '0');

    return `${parsed.getFullYear()}-${pad(parsed.getMonth() + 1)}-${pad(parsed.getDate())}T${pad(parsed.getHours())}:${pad(parsed.getMinutes())}`;
}

function handleFileChange(event: Event): void {
    const input = event.target as HTMLInputElement;

    if (input.files && input.files[0]) {
        form.file = input.files[0];
        form.is_primary_cv = false; // Reset primary CV when replacing file
        selectedFileName.value = input.files[0].name;
    }
}

function removeFile(): void {
    form.file = null;
    selectedFileName.value = null;
}

function formatFileSize(bytes: number | null): string {
    if (!bytes) return '—';

    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;

    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
}

function submit(status: 'draft' | 'published'): void {
    form.status = status;

    if (status === 'published' && !form.published_at) {
        const now = new Date();
        const pad = (value: number) => String(value).padStart(2, '0');
        form.published_at = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}T${pad(now.getHours())}:${pad(now.getMinutes())}`;
    }

    form.transform((data) => ({
        ...data,
        _method: 'put',
    })).post(`/dashboard/documents/${props.document.id}`, {
        forceFormData: true,
    });
}

const inputClass =
    'w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary';
</script>

<template>
    <Head :title="`Edit ${document.title}`" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div>
            <Link
                href="/dashboard/documents"
                class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Back to documents
            </Link>

            <h1 class="text-2xl font-bold tracking-tight text-foreground">
                Edit Professional Document
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Update "{{ document.title }}". Uploading a new file replaces the
                current one.
            </p>
        </div>

        <form @submit.prevent="submit('draft')" class="space-y-8">
            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">
                    Document information
                </h2>

                <div class="space-y-5">
                    <div>
                        <label
                            for="title"
                            class="mb-2 block text-sm font-medium"
                        >
                            Title *
                        </label>
                        <input
                            id="title"
                            v-model="form.title"
                            type="text"
                            required
                            maxlength="180"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.title"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.title }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="slug"
                            class="mb-2 block text-sm font-medium"
                        >
                            URL Slug
                        </label>
                        <input
                            id="slug"
                            v-model="form.slug"
                            type="text"
                            maxlength="200"
                            :class="inputClass"
                        />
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
                            maxlength="5000"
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
                            for="document_type"
                            class="mb-2 block text-sm font-medium"
                        >
                            Document Type *
                        </label>
                        <select
                            id="document_type"
                            v-model="form.document_type"
                            :class="inputClass"
                        >
                            <option
                                v-for="(label, value) in documentTypes"
                                :key="value"
                                :value="value"
                            >
                                {{ label }}
                            </option>
                        </select>
                        <p
                            v-if="form.errors.document_type"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.document_type }}
                        </p>
                    </div>

                    <div>
                        <p class="mb-2 text-sm font-medium">Current File</p>
                        <p
                            v-if="document.file_path"
                            class="text-sm text-muted-foreground"
                        >
                            {{
                                document.original_filename || document.file_path
                            }}
                            · {{ formatFileSize(document.file_size) }}
                        </p>
                        <p v-else class="text-sm text-muted-foreground">
                            No file uploaded.
                        </p>
                    </div>

                    <div>
                        <label
                            for="file"
                            class="mb-2 block text-sm font-medium"
                        >
                            Replace with new file
                        </label>
                        <div
                            class="rounded-lg border border-dashed border-input bg-muted/30 p-5 text-center"
                        >
                            <input
                                id="file"
                                type="file"
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.csv,.txt"
                                class="mx-auto block text-sm"
                                @change="handleFileChange"
                            />
                            <p class="mt-2 text-xs text-muted-foreground">
                                Max 10 MB. Leave empty to keep the current file.
                            </p>
                            <div
                                v-if="selectedFileName"
                                class="mt-3 inline-flex items-center gap-2 rounded-full bg-background px-3 py-1.5 text-xs font-medium"
                            >
                                {{ selectedFileName }}
                                <button
                                    type="button"
                                    class="text-muted-foreground transition hover:text-destructive"
                                    title="Remove selected file"
                                    @click="removeFile"
                                >
                                    <X class="size-3.5" />
                                </button>
                            </div>
                        </div>
                        <p
                            v-if="form.errors.file"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.file }}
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

                        <div class="max-w-xs">
                            <label
                                for="published_at"
                                class="mb-2 block text-sm font-medium"
                            >
                                Publication Date
                            </label>
                            <input
                                id="published_at"
                                v-model="form.published_at"
                                type="datetime-local"
                                :class="inputClass"
                            />
                            <p
                                v-if="form.errors.published_at"
                                class="mt-1 text-sm text-destructive"
                            >
                                {{ form.errors.published_at }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <label
                            class="flex items-center gap-3 text-sm font-medium"
                        >
                            <input
                                v-model="form.is_primary_cv"
                                type="checkbox"
                                class="size-4 rounded border-input accent-primary"
                            />
                            Primary CV
                            <span
                                class="text-xs font-normal text-muted-foreground"
                            >
                                Only one published CV can be primary at a time.
                            </span>
                        </label>

                        <label
                            class="flex items-center gap-3 text-sm font-medium"
                        >
                            <input
                                v-model="form.is_featured"
                                type="checkbox"
                                class="size-4 rounded border-input accent-primary"
                            />
                            Featured
                        </label>
                    </div>
                </div>
            </div>

            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">
                    Publishing settings
                </h2>

                <div class="space-y-5">
                    <div>
                        <label
                            for="status"
                            class="mb-2 block text-sm font-medium"
                        >
                            Status
                        </label>
                        <select
                            id="status"
                            v-model="form.status"
                            :class="inputClass"
                        >
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                        <p
                            v-if="form.errors.status"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.status }}
                        </p>
                    </div>

                    <div v-if="form.status === 'published'">
                        <label
                            for="published_at"
                            class="mb-2 block text-sm font-medium"
                        >
                            Publication Date
                        </label>
                        <input
                            id="published_at"
                            v-model="form.published_at"
                            type="datetime-local"
                            :class="inputClass"
                        />
                        <p class="mt-1 text-xs text-muted-foreground">
                            Leave empty to use current date/time.
                        </p>
                        <p
                            v-if="form.errors.published_at"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.published_at }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <Link
                    href="/dashboard/documents"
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
                    {{ form.processing ? 'Saving...' : 'Save as draft' }}
                </button>

                <button
                    type="button"
                    :disabled="form.processing"
                    @click="submit('published')"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-sidebar-border bg-card px-4 py-2.5 text-sm font-medium transition hover:bg-muted disabled:opacity-50"
                >
                    <Send class="size-4" />
                    Publish document
                </button>
            </div>
        </form>
    </div>
</template>
