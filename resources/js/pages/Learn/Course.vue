<script setup lang="ts">
import PublicNavigation from '@/components/PublicNavigation.vue';
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';

interface Category {
    id: number;
    name: string;
    slug: string;
}

interface Lesson {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    estimated_minutes: number | null;
    status?: string;
}

interface CourseModule {
    id: number;
    title: string;
    description: string | null;
    lessons: Lesson[];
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

interface Course {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    description: string | null;
    cover_image_url: string | null;
    difficulty: string;
    estimated_duration: string | null;
    learning_objectives: string | null;
    prerequisites: string | null;
    target_audience: string | null;
    technologies: string[] | null;
    is_featured: boolean;
    published_at: string | null;
    category: Category | null;
}

const props = withDefaults(
    defineProps<{
        course: Course;
        modules: CourseModule[];
        resources: LearningResource[];
        preview?: boolean;
    }>(),
    {
        preview: false,
    },
);

const metaDescription = (
    props.course.excerpt ??
    props.course.description ??
    props.course.title
).slice(0, 160);

const lessonCount = computed(() =>
    props.modules.reduce((total, module) => total + module.lessons.length, 0),
);

function formatFileSize(bytes: number | null): string {
    if (!bytes) return '';

    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;

    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
}
</script>

<template>
    <Head :title="`${course.title} | PlasyProject Hub`">
        <meta name="description" :content="metaDescription" />
    </Head>

    <div class="min-h-screen bg-[#FAF9F6] text-[#17233B]">
        <PublicNavigation />

        <div
            v-if="preview"
            class="bg-[#17233B] px-6 py-3 text-center text-sm font-semibold text-white lg:px-10"
        >
            Admin preview — this course may not be published publicly yet.
            <Link
                :href="`/dashboard/learning/courses/${course.id}`"
                class="ml-2 text-[#D8B978] underline underline-offset-4 transition hover:text-white"
            >
                Back to course management
            </Link>
        </div>

        <main>
            <header
                class="bg-[#17233B] px-6 py-20 text-white lg:px-10 lg:py-24"
            >
                <div class="mx-auto max-w-7xl">
                    <Link
                        href="/learn"
                        class="mb-10 inline-flex items-center gap-2 text-sm font-semibold text-white/60 transition hover:text-[#D8B978]"
                    >
                        <span aria-hidden="true">←</span>
                        Back to the Learning Hub
                    </Link>

                    <div class="grid items-center gap-10 lg:grid-cols-2">
                        <div>
                            <div
                                class="mb-6 flex flex-wrap items-center gap-3 text-xs"
                            >
                                <span
                                    v-if="course.is_featured"
                                    class="rounded-full bg-[#D8B978] px-4 py-2 text-xs font-semibold text-[#17233B]"
                                >
                                    Featured
                                </span>
                                <span
                                    v-if="course.category"
                                    class="rounded-full bg-white/10 px-4 py-2 text-xs font-semibold text-white"
                                >
                                    {{ course.category.name }}
                                </span>
                                <span
                                    class="rounded-full bg-white/10 px-4 py-2 text-xs font-semibold text-white capitalize"
                                >
                                    {{ course.difficulty }}
                                </span>
                            </div>

                            <h1
                                class="text-4xl leading-tight font-bold md:text-5xl"
                            >
                                {{ course.title }}
                            </h1>

                            <p
                                v-if="course.excerpt || course.description"
                                class="mt-6 max-w-2xl text-lg leading-8 text-white/75"
                            >
                                {{ course.excerpt ?? course.description }}
                            </p>

                            <p class="mt-6 text-sm text-white/55">
                                {{ modules.length }}
                                {{
                                    modules.length === 1 ? 'module' : 'modules'
                                }}
                                · {{ lessonCount }}
                                {{ lessonCount === 1 ? 'lesson' : 'lessons' }}
                                <span v-if="course.estimated_duration">
                                    · {{ course.estimated_duration }}
                                </span>
                            </p>
                        </div>

                        <img
                            v-if="course.cover_image_url"
                            :src="course.cover_image_url"
                            :alt="course.title"
                            class="h-72 w-full rounded-2xl object-cover lg:h-80"
                        />
                    </div>
                </div>
            </header>

            <section class="px-6 py-16 lg:px-10">
                <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-3">
                    <div class="space-y-12 lg:col-span-2">
                        <div v-if="course.description">
                            <h2 class="text-2xl font-bold">
                                About this course
                            </h2>
                            <p
                                class="mt-4 leading-8 whitespace-pre-line text-[#17233B]/70"
                            >
                                {{ course.description }}
                            </p>
                        </div>

                        <div v-if="course.learning_objectives">
                            <h2 class="text-2xl font-bold">
                                What you will learn
                            </h2>
                            <p
                                class="mt-4 leading-8 whitespace-pre-line text-[#17233B]/70"
                            >
                                {{ course.learning_objectives }}
                            </p>
                        </div>

                        <div v-if="course.prerequisites">
                            <h2 class="text-2xl font-bold">Prerequisites</h2>
                            <p
                                class="mt-4 leading-8 whitespace-pre-line text-[#17233B]/70"
                            >
                                {{ course.prerequisites }}
                            </p>
                        </div>

                        <div v-if="course.target_audience">
                            <h2 class="text-2xl font-bold">
                                Who this course is for
                            </h2>
                            <p
                                class="mt-4 leading-8 whitespace-pre-line text-[#17233B]/70"
                            >
                                {{ course.target_audience }}
                            </p>
                        </div>

                        <div>
                            <h2 class="text-2xl font-bold">Course content</h2>

                            <div v-if="modules.length" class="mt-6 space-y-6">
                                <section
                                    v-for="(module, moduleIndex) in modules"
                                    :key="module.id"
                                    class="rounded-2xl border border-[#17233B]/10 bg-white p-7"
                                >
                                    <h3 class="text-lg font-bold">
                                        Module {{ moduleIndex + 1 }}:
                                        {{ module.title }}
                                    </h3>
                                    <p
                                        v-if="module.description"
                                        class="mt-2 text-sm leading-7 text-[#17233B]/65"
                                    >
                                        {{ module.description }}
                                    </p>

                                    <ul
                                        v-if="module.lessons.length"
                                        class="mt-5 divide-y divide-[#17233B]/10"
                                    >
                                        <li
                                            v-for="(
                                                lesson, lessonIndex
                                            ) in module.lessons"
                                            :key="lesson.id"
                                            class="py-4"
                                        >
                                            <Link
                                                :href="`/learn/courses/${course.slug}/lessons/${lesson.slug}`"
                                                class="group flex items-start justify-between gap-4"
                                            >
                                                <span>
                                                    <span
                                                        class="font-semibold transition group-hover:text-[#B18A45]"
                                                    >
                                                        {{ lessonIndex + 1 }}.
                                                        {{ lesson.title }}
                                                    </span>
                                                    <span
                                                        v-if="lesson.excerpt"
                                                        class="mt-1 block text-sm text-[#17233B]/60"
                                                    >
                                                        {{ lesson.excerpt }}
                                                    </span>
                                                </span>
                                                <span
                                                    class="shrink-0 text-xs font-medium text-[#17233B]/50"
                                                >
                                                    <span
                                                        v-if="
                                                            preview &&
                                                            lesson.status ===
                                                                'draft'
                                                        "
                                                        class="mr-2 rounded-full bg-yellow-100 px-2 py-0.5 font-semibold text-yellow-700"
                                                    >
                                                        Draft
                                                    </span>
                                                    {{
                                                        lesson.estimated_minutes
                                                            ? `${lesson.estimated_minutes} min`
                                                            : ''
                                                    }}
                                                </span>
                                            </Link>
                                        </li>
                                    </ul>

                                    <p
                                        v-else
                                        class="mt-4 text-sm text-[#17233B]/55"
                                    >
                                        Lessons coming soon.
                                    </p>
                                </section>
                            </div>

                            <p
                                v-else
                                class="mt-6 rounded-2xl border border-[#17233B]/10 bg-white p-7 text-[#17233B]/65"
                            >
                                Course content is being prepared. Check back
                                soon.
                            </p>
                        </div>
                    </div>

                    <aside class="space-y-6">
                        <div
                            v-if="course.technologies?.length"
                            class="rounded-2xl border border-[#17233B]/10 bg-white p-7"
                        >
                            <h2
                                class="text-xs font-bold tracking-[0.2em] text-[#B18A45] uppercase"
                            >
                                Tools & topics
                            </h2>
                            <div class="mt-4 flex flex-wrap gap-2">
                                <span
                                    v-for="technology in course.technologies"
                                    :key="technology"
                                    class="rounded-full bg-[#F4F0E7] px-3 py-1.5 text-xs font-semibold text-[#8B6B32]"
                                >
                                    {{ technology }}
                                </span>
                            </div>
                        </div>

                        <div
                            v-if="resources.length"
                            class="rounded-2xl border border-[#17233B]/10 bg-white p-7"
                        >
                            <h2
                                class="text-xs font-bold tracking-[0.2em] text-[#B18A45] uppercase"
                            >
                                Course resources
                            </h2>
                            <ul class="mt-5 space-y-5">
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
                                                resource.original_filename ||
                                                'File'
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
                        </div>

                        <div class="rounded-2xl bg-[#17233B] p-7 text-white">
                            <h2 class="text-lg font-bold">
                                Questions about this course?
                            </h2>
                            <p class="mt-3 text-sm leading-7 text-white/70">
                                Get in touch to discuss learning, training or
                                mentorship.
                            </p>
                            <Link
                                href="/contact"
                                class="mt-5 inline-flex rounded-full bg-[#D8B978] px-6 py-3 text-sm font-semibold text-[#17233B] transition hover:bg-white"
                            >
                                Contact Us
                            </Link>
                        </div>
                    </aside>
                </div>
            </section>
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
