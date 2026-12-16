<script setup lang="ts">
import PublicNavigation from '@/components/PublicNavigation.vue';
import ArticleContent from '@/components/ArticleContent.vue';
import type { JSONContent } from '@tiptap/core';
import { Head, Link } from '@inertiajs/vue3';

interface Category {
    id: number;
    name: string;
    slug: string;
}

interface Course {
    id: number;
    title: string;
    slug: string;
    category: Category | null;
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
    video_embed_url: string | null;
    estimated_minutes: number | null;
    status?: string;
}

interface LearningResource {
    id: number;
    title: string;
    description: string | null;
    external_url: string | null;
    original_filename: string | null;
    file_type: string | null;
    file_size: number | null;
}

interface LessonLink {
    id: number;
    title: string;
    slug: string;
}

const props = withDefaults(
    defineProps<{
        course: Course;
        module: CourseModule | null;
        lesson: Lesson;
        resources: LearningResource[];
        courseResources: LearningResource[];
        previousLesson: LessonLink | null;
        nextLesson: LessonLink | null;
        preview?: boolean;
    }>(),
    {
        preview: false,
    },
);

const metaDescription = (props.lesson.excerpt ?? props.lesson.title).slice(
    0,
    160,
);

function formatFileSize(bytes: number | null): string {
    if (!bytes) return '';

    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;

    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
}
</script>

<template>
    <Head :title="`${lesson.title} | ${course.title} | PlasyProject Hub`">
        <meta name="description" :content="metaDescription" />
    </Head>

    <div class="min-h-screen bg-[#FAF9F6] text-[#17233B]">
        <PublicNavigation />

        <div
            v-if="preview"
            class="bg-[#17233B] px-6 py-3 text-center text-sm font-semibold text-white lg:px-10"
        >
            Admin preview — this lesson may not be published publicly yet.
            <Link
                :href="`/dashboard/learning/courses/${course.id}`"
                class="ml-2 text-[#D8B978] underline underline-offset-4 transition hover:text-white"
            >
                Back to course management
            </Link>
        </div>

        <main>
            <article class="px-6 pt-12 pb-16 lg:px-10 lg:pt-16">
                <div class="mx-auto max-w-4xl">
                    <Link
                        :href="`/learn/courses/${course.slug}`"
                        class="mb-10 inline-flex items-center gap-2 text-sm font-semibold text-[#17233B]/60 transition hover:text-[#B18A45]"
                    >
                        <span aria-hidden="true">←</span>
                        Back to {{ course.title }}
                    </Link>

                    <div class="mb-6 flex flex-wrap items-center gap-3 text-xs">
                        <span
                            v-if="course.category"
                            class="rounded-full bg-[#F4F0E7] px-4 py-2 text-xs font-semibold text-[#8B6B32]"
                        >
                            {{ course.category.name }}
                        </span>
                        <span
                            v-if="preview && lesson.status === 'draft'"
                            class="rounded-full bg-yellow-100 px-4 py-2 text-xs font-semibold text-yellow-700"
                        >
                            Draft
                        </span>
                        <span
                            v-if="lesson.estimated_minutes"
                            class="text-[#17233B]/60"
                        >
                            {{ lesson.estimated_minutes }} min read/watch
                        </span>
                        <span v-if="module" class="text-[#17233B]/60">
                            {{ course.title }} · {{ module.title }}
                        </span>
                    </div>

                    <div class="mb-7 h-1 w-14 rounded-full bg-[#B18A45]"></div>

                    <h1 class="text-4xl leading-tight font-bold md:text-5xl">
                        {{ lesson.title }}
                    </h1>

                    <p
                        v-if="lesson.excerpt"
                        class="mt-6 text-lg leading-8 text-[#17233B]/70"
                    >
                        {{ lesson.excerpt }}
                    </p>

                    <div
                        v-if="lesson.video_embed_url"
                        class="mt-10 overflow-hidden rounded-2xl border border-[#17233B]/10 bg-black"
                    >
                        <iframe
                            :src="lesson.video_embed_url"
                            :title="lesson.title"
                            class="aspect-video w-full"
                            loading="lazy"
                            allow="
                                accelerometer;
                                autoplay;
                                clipboard-write;
                                encrypted-media;
                                gyroscope;
                                picture-in-picture;
                                web-share;
                            "
                            allowfullscreen
                        ></iframe>
                    </div>

                    <div
                        v-if="lesson.content"
                        class="mt-10 rounded-2xl border border-[#17233B]/10 bg-white p-7 sm:p-10"
                    >
                        <ArticleContent :content="lesson.content" />
                    </div>

                    <section
                        v-if="resources.length"
                        class="mt-12 rounded-2xl border border-[#17233B]/10 bg-white p-7 sm:p-10"
                    >
                        <h2 class="text-xl font-bold">Lesson resources</h2>
                        <ul class="mt-6 space-y-6">
                            <li
                                v-for="resource in resources"
                                :key="resource.id"
                            >
                                <p class="font-semibold">
                                    {{ resource.title }}
                                </p>
                                <p
                                    v-if="resource.description"
                                    class="mt-1 text-sm leading-6 text-[#17233B]/65"
                                >
                                    {{ resource.description }}
                                </p>
                                <p class="mt-1 text-xs text-[#17233B]/50">
                                    <template v-if="resource.external_url">
                                        External resource
                                    </template>
                                    <template v-else>
                                        {{
                                            resource.original_filename || 'File'
                                        }}
                                        <span v-if="resource.file_size">
                                            ·
                                            {{
                                                formatFileSize(
                                                    resource.file_size,
                                                )
                                            }}
                                        </span>
                                    </template>
                                </p>
                                <a
                                    :href="`/learn/resources/${resource.id}/download`"
                                    class="mt-2 inline-flex text-sm font-semibold text-[#B18A45] transition hover:text-[#17233B]"
                                >
                                    Download →
                                </a>
                            </li>
                        </ul>
                    </section>

                    <section
                        v-if="courseResources.length"
                        class="mt-12 rounded-2xl border border-[#17233B]/10 bg-white p-7 sm:p-10"
                    >
                        <h2 class="text-xl font-bold">Course resources</h2>
                        <ul class="mt-6 space-y-6">
                            <li
                                v-for="resource in courseResources"
                                :key="resource.id"
                            >
                                <p class="font-semibold">
                                    {{ resource.title }}
                                </p>
                                <p
                                    v-if="resource.description"
                                    class="mt-1 text-sm leading-6 text-[#17233B]/65"
                                >
                                    {{ resource.description }}
                                </p>
                                <p class="mt-1 text-xs text-[#17233B]/50">
                                    <template v-if="resource.external_url">
                                        External resource
                                    </template>
                                    <template v-else>
                                        {{
                                            resource.original_filename || 'File'
                                        }}
                                        <span v-if="resource.file_size">
                                            ·
                                            {{
                                                formatFileSize(
                                                    resource.file_size,
                                                )
                                            }}
                                        </span>
                                    </template>
                                </p>
                                <a
                                    :href="`/learn/resources/${resource.id}/download`"
                                    class="mt-2 inline-flex text-sm font-semibold text-[#B18A45] transition hover:text-[#17233B]"
                                >
                                    Download →
                                </a>
                            </li>
                        </ul>
                    </section>

                    <nav
                        class="mt-12 grid gap-4 sm:grid-cols-2"
                        aria-label="Lesson navigation"
                    >
                        <Link
                            v-if="previousLesson"
                            :href="`/learn/courses/${course.slug}/lessons/${previousLesson.slug}`"
                            class="rounded-2xl border border-[#17233B]/10 bg-white p-6 transition hover:-translate-y-1 hover:shadow-lg"
                        >
                            <span
                                class="text-xs font-bold tracking-[0.2em] text-[#B18A45] uppercase"
                            >
                                Previous lesson
                            </span>
                            <span class="mt-3 block font-bold">
                                {{ previousLesson.title }}
                            </span>
                        </Link>
                        <span v-else></span>

                        <Link
                            v-if="nextLesson"
                            :href="`/learn/courses/${course.slug}/lessons/${nextLesson.slug}`"
                            class="rounded-2xl border border-[#17233B]/10 bg-white p-6 text-right transition hover:-translate-y-1 hover:shadow-lg"
                        >
                            <span
                                class="text-xs font-bold tracking-[0.2em] text-[#B18A45] uppercase"
                            >
                                Next lesson
                            </span>
                            <span class="mt-3 block font-bold">
                                {{ nextLesson.title }}
                            </span>
                        </Link>
                    </nav>
                </div>
            </article>
        </main>

        <footer class="bg-[#17233B] px-6 py-8 text-white/70 lg:px-10">
            <div
                class="mx-auto flex max-w-7xl flex-col justify-between gap-4 text-sm md:flex-row"
            >
                <p>
                    © {{ new Date().getFullYear() }} PlasyProject Hub. All
                    rights reserved.
                </p>
                <p>
                    Structured Operations. Clear Delivery. Measurable Results.
                </p>
            </div>
        </footer>
    </div>
</template>
