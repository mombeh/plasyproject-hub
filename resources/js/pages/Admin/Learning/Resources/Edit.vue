<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save, Send, X } from '@lucide/vue';

interface Option {
    id: number;
    name?: string;
    title?: string;
}

interface LessonOption {
    id: number;
    title: string;
    course_id: number | null;
}

interface LearningResource {
    id: number;
    title: string;
    description: string | null;
    file_path: string | null;
    external_url: string | null;
    original_filename: string | null;
    file_type: string | null;
    file_size: number | null;
    course_category_id: number | null;
    course_id: number | null;
    lesson_id: number | null;
    sort_order: number;
    status: 'draft' | 'published';
}

const props = defineProps<{
    resource: LearningResource;
    categories: Option[];
    courses: Option[];
    lessons: LessonOption[];
}>();

const form = useForm<{
    title: string;
    description: string;
    file: File | null;
    external_url: string;
    course_category_id: number | null;
    course_id: number | null;
    lesson_id: number | null;
    sort_order: number | null;
    status: 'draft' | 'published';
}>({
    title: props.resource.title,
    description: props.resource.description ?? '',
    file: null,
    external_url: props.resource.external_url ?? '',
    course_category_id: props.resource.course_category_id,
    course_id: props.resource.course_id,
    lesson_id: props.resource.lesson_id,
    sort_order: props.resource.sort_order,
    status: props.resource.status,
});

const selectedFileName = ref<string | null>(null);

const filteredLessons = computed(() =>
    form.course_id
        ? props.lessons.filter((lesson) => lesson.course_id === form.course_id)
        : props.lessons,
);

watch(
    () => form.course_id,
    () => {
        if (
            form.lesson_id &&
            !filteredLessons.value.some(
                (lesson) => lesson.id === form.lesson_id,
            )
        ) {
            form.lesson_id = null;
        }
    },
);

function handleFileChange(event: Event) {
    const input = event.target as HTMLInputElement;

    if (input.files && input.files[0]) {
        form.file = input.files[0];
        form.external_url = '';
        selectedFileName.value = input.files[0].name;
    }
}

function removeFile() {
    form.file = null;
    selectedFileName.value = null;
}

function formatFileSize(bytes: number | null): string {
    if (!bytes) return '—';

    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;

    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
}

function submit(status: 'draft' | 'published') {
    form.status = status;

    form.transform((data) => ({
        ...data,
        _method: 'put',
    })).post(`/dashboard/learning/resources/${props.resource.id}`, {
        forceFormData: true,
    });
}

const inputClass =
    'w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary';
</script>

<template>
    <Head :title="`Edit ${resource.title}`" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div>
            <Link
                href="/dashboard/learning/resources"
                class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Back to resources
            </Link>

            <h1 class="text-2xl font-bold tracking-tight text-foreground">
                Edit Learning Resource
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Update "{{ resource.title }}". Uploading a new file replaces the
                current one; entering an external URL replaces the file.
            </p>
        </div>

        <form @submit.prevent="submit('draft')" class="space-y-6">
            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">
                    Resource information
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
                        <p class="mb-2 text-sm font-medium">Current source</p>
                        <p
                            v-if="resource.external_url"
                            class="text-sm text-muted-foreground"
                        >
                            External link:
                            <a
                                :href="resource.external_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="text-primary underline"
                            >
                                {{ resource.external_url }}
                            </a>
                        </p>
                        <p
                            v-else-if="resource.file_path"
                            class="text-sm text-muted-foreground"
                        >
                            {{
                                resource.original_filename || resource.file_path
                            }}
                            · {{ formatFileSize(resource.file_size) }}
                        </p>
                        <p v-else class="text-sm text-muted-foreground">
                            No file or external link set.
                        </p>
                    </div>

                    <div>
                        <label
                            for="file"
                            class="mb-2 block text-sm font-medium"
                        >
                            Replace with uploaded file
                        </label>
                        <div
                            class="rounded-lg border border-dashed border-input bg-muted/30 p-5 text-center"
                        >
                            <input
                                id="file"
                                type="file"
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.csv,.odt,.ods,.odp,.zip,.jpg,.jpeg,.png,.gif,.webp"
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

                    <div>
                        <label
                            for="external_url"
                            class="mb-2 block text-sm font-medium"
                        >
                            Or external URL
                        </label>
                        <input
                            id="external_url"
                            v-model="form.external_url"
                            type="url"
                            maxlength="2048"
                            placeholder="https://example.com/resource"
                            :disabled="form.file !== null"
                            :class="inputClass"
                        />
                        <p class="mt-1 text-xs text-muted-foreground">
                            Entering a URL replaces the uploaded file. Clearing
                            it while a file exists keeps the file.
                        </p>
                        <p
                            v-if="form.errors.external_url"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.external_url }}
                        </p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-3">
                        <div>
                            <label
                                for="course_category_id"
                                class="mb-2 block text-sm font-medium"
                            >
                                Category
                            </label>
                            <select
                                id="course_category_id"
                                v-model="form.course_category_id"
                                :class="inputClass"
                            >
                                <option :value="null">None</option>
                                <option
                                    v-for="category in categories"
                                    :key="category.id"
                                    :value="category.id"
                                >
                                    {{ category.name }}
                                </option>
                            </select>
                            <p
                                v-if="form.errors.course_category_id"
                                class="mt-1 text-sm text-destructive"
                            >
                                {{ form.errors.course_category_id }}
                            </p>
                        </div>

                        <div>
                            <label
                                for="course_id"
                                class="mb-2 block text-sm font-medium"
                            >
                                Course
                            </label>
                            <select
                                id="course_id"
                                v-model="form.course_id"
                                :class="inputClass"
                            >
                                <option :value="null">None</option>
                                <option
                                    v-for="course in courses"
                                    :key="course.id"
                                    :value="course.id"
                                >
                                    {{ course.title }}
                                </option>
                            </select>
                            <p
                                v-if="form.errors.course_id"
                                class="mt-1 text-sm text-destructive"
                            >
                                {{ form.errors.course_id }}
                            </p>
                        </div>

                        <div>
                            <label
                                for="lesson_id"
                                class="mb-2 block text-sm font-medium"
                            >
                                Lesson
                            </label>
                            <select
                                id="lesson_id"
                                v-model="form.lesson_id"
                                :class="inputClass"
                            >
                                <option :value="null">None</option>
                                <option
                                    v-for="lesson in filteredLessons"
                                    :key="lesson.id"
                                    :value="lesson.id"
                                >
                                    {{ lesson.title }}
                                </option>
                            </select>
                            <p
                                v-if="form.errors.lesson_id"
                                class="mt-1 text-sm text-destructive"
                            >
                                {{ form.errors.lesson_id }}
                            </p>
                        </div>
                    </div>

                    <div class="max-w-xs">
                        <label
                            for="sort_order"
                            class="mb-2 block text-sm font-medium"
                        >
                            Sort order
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
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:opacity-50"
                >
                    <Save class="size-4" />
                    Save as draft
                </button>
                <button
                    type="button"
                    :disabled="form.processing"
                    @click="submit('published')"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-sidebar-border bg-card px-4 py-2.5 text-sm font-medium transition hover:bg-muted disabled:opacity-50"
                >
                    <Send class="size-4" />
                    Publish resource
                </button>
            </div>
        </form>
    </div>
</template>
