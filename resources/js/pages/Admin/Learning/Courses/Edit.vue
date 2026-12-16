<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save, Send, X, Image as ImageIcon } from '@lucide/vue';

interface CategoryOption {
    id: number;
    name: string;
}

interface Course {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    description: string | null;
    cover_image: string | null;
    cover_image_url: string | null;
    course_category_id: number | null;
    difficulty: 'beginner' | 'intermediate' | 'advanced';
    estimated_duration: string | null;
    learning_objectives: string | null;
    prerequisites: string | null;
    target_audience: string | null;
    technologies: string[] | null;
    sort_order: number;
    status: 'draft' | 'published';
    is_featured: boolean;
    published_at: string | null;
}

const props = defineProps<{
    course: Course;
    categories: CategoryOption[];
}>();

const technologiesInput = ref((props.course.technologies ?? []).join(', '));

function toDatetimeLocalValue(date: string | null): string {
    if (!date) return '';

    const parsed = new Date(date);
    const pad = (value: number) => String(value).padStart(2, '0');

    return `${parsed.getFullYear()}-${pad(parsed.getMonth() + 1)}-${pad(parsed.getDate())}T${pad(parsed.getHours())}:${pad(parsed.getMinutes())}`;
}

const form = useForm<{
    title: string;
    slug: string;
    excerpt: string;
    description: string;
    cover_image: File | null;
    remove_cover_image: boolean;
    course_category_id: number | null;
    difficulty: 'beginner' | 'intermediate' | 'advanced';
    estimated_duration: string;
    learning_objectives: string;
    prerequisites: string;
    target_audience: string;
    technologies: string[];
    sort_order: number;
    status: 'draft' | 'published';
    is_featured: boolean;
    published_at: string;
}>({
    title: props.course.title,
    slug: props.course.slug,
    excerpt: props.course.excerpt ?? '',
    description: props.course.description ?? '',
    cover_image: null,
    remove_cover_image: false,
    course_category_id: props.course.course_category_id,
    difficulty: props.course.difficulty,
    estimated_duration: props.course.estimated_duration ?? '',
    learning_objectives: props.course.learning_objectives ?? '',
    prerequisites: props.course.prerequisites ?? '',
    target_audience: props.course.target_audience ?? '',
    technologies: props.course.technologies ?? [],
    sort_order: props.course.sort_order,
    status: props.course.status,
    is_featured: props.course.is_featured,
    published_at: toDatetimeLocalValue(props.course.published_at),
});

const coverImagePreview = ref<string | null>(props.course.cover_image_url);

function handleCoverImageChange(event: Event) {
    const input = event.target as HTMLInputElement;
    if (input.files && input.files[0]) {
        form.cover_image = input.files[0];
        form.remove_cover_image = false;
        coverImagePreview.value = URL.createObjectURL(input.files[0]);
    }
}

function removeCoverImage() {
    form.cover_image = null;
    form.remove_cover_image = true;
    coverImagePreview.value = null;
}

function submit(status: 'draft' | 'published') {
    form.status = status;
    form.technologies = technologiesInput.value
        .split(',')
        .map((technology) => technology.trim())
        .filter(Boolean);

    form.transform((data) => ({
        ...data,
        _method: 'put',
    })).post(`/dashboard/learning/courses/${props.course.id}`, {
        forceFormData: true,
    });
}

const inputClass =
    'w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary';
</script>

<template>
    <Head :title="`Edit ${course.title}`" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div>
            <Link
                href="/dashboard/learning/courses"
                class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Back to courses
            </Link>

            <h1 class="text-2xl font-bold tracking-tight text-foreground">
                Edit Course
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Update "{{ course.title }}".
            </p>
        </div>

        <form @submit.prevent="submit('draft')" class="space-y-6">
            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">
                    Course information
                </h2>

                <div class="space-y-5">
                    <div>
                        <label
                            for="title"
                            class="mb-2 block text-sm font-medium"
                        >
                            Course title *
                        </label>
                        <input
                            id="title"
                            v-model="form.title"
                            type="text"
                            required
                            maxlength="180"
                            placeholder="Enter the course title"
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
                            URL slug
                        </label>
                        <input
                            id="slug"
                            v-model="form.slug"
                            type="text"
                            maxlength="200"
                            placeholder="Leave blank to generate automatically"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.slug"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.slug }}
                        </p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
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
                                <option :value="null">No category</option>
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
                                for="difficulty"
                                class="mb-2 block text-sm font-medium"
                            >
                                Difficulty level *
                            </label>
                            <select
                                id="difficulty"
                                v-model="form.difficulty"
                                :class="inputClass"
                            >
                                <option value="beginner">Beginner</option>
                                <option value="intermediate">
                                    Intermediate
                                </option>
                                <option value="advanced">Advanced</option>
                            </select>
                            <p
                                v-if="form.errors.difficulty"
                                class="mt-1 text-sm text-destructive"
                            >
                                {{ form.errors.difficulty }}
                            </p>
                        </div>

                        <div>
                            <label
                                for="estimated_duration"
                                class="mb-2 block text-sm font-medium"
                            >
                                Estimated duration
                            </label>
                            <input
                                id="estimated_duration"
                                v-model="form.estimated_duration"
                                type="text"
                                maxlength="100"
                                placeholder="e.g. 4 hours, 2 weeks"
                                :class="inputClass"
                            />
                            <p
                                v-if="form.errors.estimated_duration"
                                class="mt-1 text-sm text-destructive"
                            >
                                {{ form.errors.estimated_duration }}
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
                                v-model.number="form.sort_order"
                                type="number"
                                min="0"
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

                    <div>
                        <label
                            for="excerpt"
                            class="mb-2 block text-sm font-medium"
                        >
                            Short description
                        </label>
                        <textarea
                            id="excerpt"
                            v-model="form.excerpt"
                            rows="3"
                            maxlength="1000"
                            placeholder="Write a short introduction to the course..."
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.excerpt"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.excerpt }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="description"
                            class="mb-2 block text-sm font-medium"
                        >
                            Full description
                        </label>
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="6"
                            placeholder="Describe the course in full..."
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
                            for="learning_objectives"
                            class="mb-2 block text-sm font-medium"
                        >
                            Learning objectives
                        </label>
                        <textarea
                            id="learning_objectives"
                            v-model="form.learning_objectives"
                            rows="4"
                            placeholder="What will learners be able to do after this course?"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.learning_objectives"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.learning_objectives }}
                        </p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label
                                for="prerequisites"
                                class="mb-2 block text-sm font-medium"
                            >
                                Prerequisites
                                <span class="text-muted-foreground"
                                    >(optional)</span
                                >
                            </label>
                            <textarea
                                id="prerequisites"
                                v-model="form.prerequisites"
                                rows="3"
                                :class="inputClass"
                            />
                        </div>

                        <div>
                            <label
                                for="target_audience"
                                class="mb-2 block text-sm font-medium"
                            >
                                Target audience
                                <span class="text-muted-foreground"
                                    >(optional)</span
                                >
                            </label>
                            <textarea
                                id="target_audience"
                                v-model="form.target_audience"
                                rows="3"
                                :class="inputClass"
                            />
                        </div>
                    </div>

                    <div>
                        <label
                            for="technologies"
                            class="mb-2 block text-sm font-medium"
                        >
                            Technologies or tools covered
                        </label>
                        <input
                            id="technologies"
                            v-model="technologiesInput"
                            type="text"
                            placeholder="Trello, Google Workspace, Canva"
                            :class="inputClass"
                        />
                        <p class="mt-1 text-xs text-muted-foreground">
                            Separate technologies with commas. Maximum 20 items.
                        </p>
                        <p
                            v-if="form.errors.technologies"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.technologies }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="cover_image"
                            class="mb-2 block text-sm font-medium"
                        >
                            Cover image
                        </label>
                        <div class="space-y-3">
                            <div
                                v-if="coverImagePreview"
                                class="relative aspect-video overflow-hidden rounded-lg bg-muted"
                            >
                                <img
                                    :src="coverImagePreview"
                                    alt="Course cover preview"
                                    class="h-full w-full object-cover"
                                />
                                <button
                                    type="button"
                                    @click="removeCoverImage"
                                    class="absolute top-2 right-2 rounded-full bg-black/50 p-1 text-white transition hover:bg-black/70"
                                    aria-label="Remove cover image"
                                >
                                    <X class="size-4" />
                                </button>
                            </div>

                            <label
                                v-else
                                for="cover_image"
                                class="flex cursor-pointer flex-col items-center justify-center gap-3 rounded-lg border-2 border-dashed border-border bg-muted/50 px-6 py-8 text-center transition hover:border-primary hover:bg-primary/5"
                            >
                                <ImageIcon
                                    class="size-8 text-muted-foreground"
                                />
                                <div>
                                    <p
                                        class="text-sm font-medium text-foreground"
                                    >
                                        Click to upload the cover image
                                    </p>
                                    <p class="text-xs text-muted-foreground">
                                        PNG, JPG, GIF up to 2MB
                                    </p>
                                </div>
                                <input
                                    id="cover_image"
                                    type="file"
                                    accept="image/*"
                                    @change="handleCoverImageChange"
                                    class="sr-only"
                                    :disabled="form.processing"
                                />
                            </label>

                            <p
                                v-if="form.errors.cover_image"
                                class="text-sm text-destructive"
                            >
                                {{ form.errors.cover_image }}
                            </p>
                        </div>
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

                    <div>
                        <label
                            for="published_at"
                            class="mb-2 block text-sm font-medium"
                        >
                            Publication date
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

                    <label class="flex items-center gap-3 text-sm font-medium">
                        <input
                            v-model="form.is_featured"
                            type="checkbox"
                            class="size-4 rounded border-input accent-primary"
                        />
                        Featured course
                        <span class="text-xs font-normal text-muted-foreground">
                            Featured courses are highlighted on the learning
                            page.
                        </span>
                    </label>
                </div>
            </div>

            <div
                class="flex flex-col-reverse justify-between gap-3 sm:flex-row sm:items-center"
            >
                <Link
                    href="/dashboard/learning/courses"
                    class="inline-flex items-center justify-center rounded-lg border border-sidebar-border px-4 py-2.5 text-sm font-medium transition hover:bg-muted"
                >
                    Cancel
                </Link>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-sidebar-border px-4 py-2.5 text-sm font-medium transition hover:bg-muted disabled:opacity-50"
                    >
                        <Save class="size-4" />
                        Save as draft
                    </button>

                    <button
                        type="button"
                        :disabled="form.processing"
                        @click="submit('published')"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:opacity-50"
                    >
                        <Send class="size-4" />
                        Publish course
                    </button>
                </div>
            </div>
        </form>
    </div>
</template>
