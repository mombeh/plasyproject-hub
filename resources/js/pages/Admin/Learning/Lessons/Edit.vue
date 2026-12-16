<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save, Send } from '@lucide/vue';
import type { JSONContent } from '@tiptap/core';
import ArticleEditor from '@/components/ArticleEditor.vue';

interface Course {
    id: number;
    title: string;
}

interface CourseModule {
    id: number;
    title: string;
}

interface Lesson {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    content: JSONContent | null;
    video_url: string | null;
    estimated_minutes: number | null;
    sort_order: number;
    status: 'draft' | 'published';
    published_at: string | null;
}

const props = defineProps<{
    course: Course;
    module: CourseModule;
    lesson: Lesson;
}>();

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
    content: JSONContent;
    video_url: string;
    estimated_minutes: number | null;
    sort_order: number | null;
    status: 'draft' | 'published';
    published_at: string;
}>({
    title: props.lesson.title,
    slug: props.lesson.slug,
    excerpt: props.lesson.excerpt ?? '',
    content: props.lesson.content ?? {
        type: 'doc',
        content: [{ type: 'paragraph' }],
    },
    video_url: props.lesson.video_url ?? '',
    estimated_minutes: props.lesson.estimated_minutes,
    sort_order: props.lesson.sort_order,
    status: props.lesson.status,
    published_at: toDatetimeLocalValue(props.lesson.published_at),
});

function submit(status: 'draft' | 'published') {
    form.status = status;

    form.put(
        `/dashboard/learning/courses/${props.course.id}/modules/${props.module.id}/lessons/${props.lesson.id}`,
    );
}

const inputClass =
    'w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary';
</script>

<template>
    <Head :title="`Edit ${lesson.title}`" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div>
            <Link
                :href="`/dashboard/learning/courses/${course.id}`"
                class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Back to course content
            </Link>

            <h1 class="text-2xl font-bold tracking-tight text-foreground">
                Edit Lesson
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Update "{{ lesson.title }}" in "{{ module.title }}".
            </p>
        </div>

        <form @submit.prevent="submit('draft')" class="space-y-6">
            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">
                    Lesson information
                </h2>

                <div class="space-y-5">
                    <div>
                        <label
                            for="title"
                            class="mb-2 block text-sm font-medium"
                        >
                            Lesson title *
                        </label>
                        <input
                            id="title"
                            v-model="form.title"
                            type="text"
                            required
                            maxlength="180"
                            placeholder="e.g. Understanding Project Scope"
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
                            Slug
                        </label>
                        <input
                            id="slug"
                            v-model="form.slug"
                            type="text"
                            maxlength="200"
                            placeholder="Auto-generated from the title if left blank"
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
                            for="excerpt"
                            class="mb-2 block text-sm font-medium"
                        >
                            Excerpt
                        </label>
                        <textarea
                            id="excerpt"
                            v-model="form.excerpt"
                            rows="3"
                            maxlength="1000"
                            placeholder="A short summary shown in course and lesson navigation"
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
                        <label class="mb-2 block text-sm font-medium">
                            Lesson content *
                        </label>
                        <ArticleEditor v-model="form.content" />
                        <p
                            v-if="form.errors.content"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.content }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="video_url"
                            class="mb-2 block text-sm font-medium"
                        >
                            Video URL
                        </label>
                        <input
                            id="video_url"
                            v-model="form.video_url"
                            type="url"
                            maxlength="2048"
                            placeholder="https://www.youtube.com/watch?v=... or https://vimeo.com/..."
                            :class="inputClass"
                        />
                        <p class="mt-1 text-xs text-muted-foreground">
                            Only YouTube and Vimeo URLs can be embedded.
                        </p>
                        <p
                            v-if="form.errors.video_url"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.video_url }}
                        </p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-3">
                        <div>
                            <label
                                for="estimated_minutes"
                                class="mb-2 block text-sm font-medium"
                            >
                                Estimated minutes
                            </label>
                            <input
                                id="estimated_minutes"
                                v-model.number="form.estimated_minutes"
                                type="number"
                                min="0"
                                max="10000"
                                placeholder="10"
                                :class="inputClass"
                            />
                            <p
                                v-if="form.errors.estimated_minutes"
                                class="mt-1 text-sm text-destructive"
                            >
                                {{ form.errors.estimated_minutes }}
                            </p>
                        </div>

                        <div>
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

                        <div>
                            <label
                                for="published_at"
                                class="mb-2 block text-sm font-medium"
                            >
                                Publish date/time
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
                    Publish lesson
                </button>
            </div>
        </form>
    </div>
</template>
