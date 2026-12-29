<script setup lang="ts">
import PublicNavigation from "@/components/PublicNavigation.vue";
import { Head, Link } from "@inertiajs/vue3";

interface Category {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    topics: string[] | null;
    courses_count: number;
    resources_count: number;
}

interface Course {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    cover_image_url: string | null;
    difficulty: string;
    estimated_duration: string | null;
    is_featured?: boolean;
    modules_count?: number;
    category: { id: number; name: string; slug: string } | null;
}

interface LearningResource {
    id: number;
    title: string;
    description: string | null;
    external_url: string | null;
    original_filename: string | null;
    file_type: string | null;
    file_size: number | null;
    category: { id: number; name: string } | null;
}

defineProps<{
    categories: Category[];
    featuredCourses: Course[];
    courses: Course[];
    resources: LearningResource[];
}>();

const learningApproach = [
    {
        number: "01",
        title: "Understand",
        description: "Start with the concepts and the reason they matter.",
    },
    {
        number: "02",
        title: "Apply",
        description:
            "Connect what you learn to practical examples and activities.",
    },
    {
        number: "03",
        title: "Improve",
        description:
            "Build confidence through practice and continuous learning.",
    },
];

function formatFileSize(bytes: number | null): string {
    if (!bytes) return "";

    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;

    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
}
</script>

<template>
    <Head title="Learning Hub | PlasyProject Hub">
        <meta
            name="description"
            content="Explore practical courses in project management, computer fundamentals and digital productivity tools."
        />
    </Head>

    <div class="min-h-screen bg-[#FAF9F6] text-[#17233B]">
        <PublicNavigation />

        <main>
            <section
                class="bg-[#17233B] px-6 py-24 text-white lg:px-10 lg:py-32"
            >
                <div class="mx-auto max-w-7xl">
                    <p
                        class="mb-5 text-sm font-semibold tracking-[0.25em] text-[#D8B978] uppercase"
                    >
                        Public Learning Hub
                    </p>

                    <h1
                        class="max-w-4xl text-4xl leading-tight font-bold md:text-6xl"
                    >
                        Learn practical skills.
                        <span class="text-[#D8B978]"
                            >Build real confidence.</span
                        >
                    </h1>

                    <p class="mt-7 max-w-2xl text-lg leading-8 text-white/75">
                        Explore project management, computer fundamentals, and
                        digital productivity tools through accessible courses
                        designed to build practical knowledge.
                    </p>

                    <a
                        href="#courses"
                        class="mt-9 inline-flex rounded-full bg-[#D8B978] px-7 py-4 font-semibold text-[#17233B] transition hover:bg-white"
                    >
                        Explore Courses
                    </a>

                    <p class="mt-5 text-sm text-white/55">
                        Open learning access · No learner account required
                    </p>
                </div>
            </section>

            <section id="courses" class="px-6 py-20 lg:px-10">
                <div class="mx-auto max-w-7xl">
                    <div class="mb-12 max-w-2xl">
                        <p
                            class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                        >
                            Available Courses
                        </p>
                        <h2 class="mt-3 text-3xl font-bold md:text-4xl">
                            Start Learning
                        </h2>
                        <p class="mt-4 leading-7 text-[#17233B]/65">
                            Open a course to see its modules, lessons and
                            downloadable resources.
                        </p>
                    </div>

                    <div
                        v-if="featuredCourses.length"
                        class="mb-12 rounded-2xl border border-[#17233B]/10 bg-white p-7"
                    >
                        <p
                            class="mb-6 text-xs font-bold tracking-[0.2em] text-[#B18A45] uppercase"
                        >
                            Featured courses
                        </p>
                        <div class="grid gap-6 md:grid-cols-3">
                            <Link
                                v-for="course in featuredCourses"
                                :key="course.id"
                                :href="`/learn/courses/${course.slug}`"
                                class="group"
                            >
                                <h3
                                    class="text-lg leading-snug font-bold transition group-hover:text-[#B18A45]"
                                >
                                    {{ course.title }}
                                </h3>
                                <p
                                    v-if="course.excerpt"
                                    class="mt-2 line-clamp-3 text-sm leading-6 text-[#17233B]/65"
                                >
                                    {{ course.excerpt }}
                                </p>
                                <p class="mt-3 text-xs text-[#17233B]/50">
                                    {{ course.category?.name || "General" }}
                                    · {{ course.difficulty }}
                                    <span v-if="course.estimated_duration">
                                        ·
                                        {{ course.estimated_duration }}
                                    </span>
                                </p>
                            </Link>
                        </div>
                    </div>

                    <div
                        v-if="courses.length"
                        class="grid gap-6 md:grid-cols-2 xl:grid-cols-3"
                    >
                        <article
                            v-for="course in courses"
                            :key="course.id"
                            class="overflow-hidden rounded-2xl border border-[#17233B]/10 bg-white transition hover:-translate-y-1 hover:shadow-lg"
                        >
                            <Link
                                :href="`/learn/courses/${course.slug}`"
                                class="block"
                            >
                                <img
                                    v-if="course.cover_image_url"
                                    :src="course.cover_image_url"
                                    :alt="course.title"
                                    class="h-44 w-full object-cover"
                                    loading="lazy"
                                />
                                <div
                                    v-else
                                    class="flex h-44 items-center justify-center bg-[#F0EDE5] px-6 text-center"
                                >
                                    <span
                                        class="text-xs font-bold tracking-[0.2em] text-[#B18A45] uppercase"
                                    >
                                        {{ course.category?.name || "Course" }}
                                    </span>
                                </div>

                                <div class="p-7">
                                    <div
                                        class="flex flex-wrap items-center gap-2"
                                    >
                                        <span
                                            v-if="course.category"
                                            class="rounded-full bg-[#F4F0E7] px-3 py-1 text-xs font-semibold text-[#8B6B32]"
                                        >
                                            {{ course.category.name }}
                                        </span>
                                        <span
                                            class="rounded-full bg-[#17233B]/5 px-3 py-1 text-xs font-medium text-[#17233B]/60 capitalize"
                                        >
                                            {{ course.difficulty }}
                                        </span>
                                    </div>

                                    <h3
                                        class="mt-4 text-xl leading-snug font-bold"
                                    >
                                        {{ course.title }}
                                    </h3>

                                    <p
                                        v-if="course.excerpt"
                                        class="mt-3 line-clamp-3 text-sm leading-7 text-[#17233B]/70"
                                    >
                                        {{ course.excerpt }}
                                    </p>

                                    <p
                                        class="mt-5 text-xs font-medium text-[#17233B]/50"
                                    >
                                        <span
                                            v-if="
                                                course.modules_count !==
                                                undefined
                                            "
                                        >
                                            {{ course.modules_count }}
                                            {{
                                                course.modules_count === 1
                                                    ? "module"
                                                    : "modules"
                                            }}
                                        </span>
                                        <span v-if="course.estimated_duration">
                                            ·
                                            {{ course.estimated_duration }}
                                        </span>
                                    </p>

                                    <p
                                        class="mt-4 font-semibold text-[#B18A45]"
                                    >
                                        View course →
                                    </p>
                                </div>
                            </Link>
                        </article>
                    </div>

                    <div
                        v-else
                        class="rounded-2xl border border-[#17233B]/10 bg-white p-10 text-center"
                    >
                        <h3 class="text-xl font-bold">Courses coming soon</h3>
                        <p
                            class="mx-auto mt-3 max-w-xl leading-7 text-[#17233B]/65"
                        >
                            New courses are being prepared. In the meantime,
                            browse the learning categories and resources below.
                        </p>
                    </div>
                </div>
            </section>

            <section
                v-if="categories.length"
                id="learning-areas"
                class="bg-white px-6 py-20 lg:px-10"
            >
                <div class="mx-auto max-w-7xl">
                    <div class="mb-12 max-w-2xl">
                        <p
                            class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                        >
                            Explore the Topics
                        </p>
                        <h2 class="mt-3 text-3xl font-bold md:text-4xl">
                            Learning Areas
                        </h2>
                        <p class="mt-4 leading-7 text-[#17233B]/65">
                            Subject areas covered by the learning hub.
                        </p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                        <article
                            v-for="(category, index) in categories"
                            :key="category.id"
                            class="rounded-2xl border border-[#17233B]/10 bg-[#FAF9F6] p-7 transition hover:-translate-y-1 hover:shadow-lg"
                        >
                            <div class="flex items-center justify-between">
                                <span
                                    class="text-3xl font-bold text-[#B18A45]/60"
                                >
                                    {{ String(index + 1).padStart(2, "0") }}
                                </span>
                                <span
                                    class="text-right text-[10px] font-bold tracking-[0.15em] text-[#9A773C] uppercase"
                                >
                                    {{ category.name }}
                                </span>
                            </div>

                            <h3 class="mt-6 text-xl leading-snug font-bold">
                                {{ category.name }}
                            </h3>

                            <p
                                v-if="category.description"
                                class="mt-4 text-sm leading-7 text-[#17233B]/70"
                            >
                                {{ category.description }}
                            </p>

                            <div
                                v-if="category.topics?.length"
                                class="mt-6 border-t border-[#17233B]/10 pt-5"
                            >
                                <p
                                    class="mb-3 text-xs font-bold tracking-wider text-[#17233B]/50 uppercase"
                                >
                                    Topics covered
                                </p>
                                <ul class="space-y-3">
                                    <li
                                        v-for="topic in category.topics"
                                        :key="topic"
                                        class="flex items-start gap-3 text-sm text-[#17233B]/75"
                                    >
                                        <span class="mt-1 text-[#B18A45]"
                                            >●</span
                                        >
                                        {{ topic }}
                                    </li>
                                </ul>
                            </div>

                            <p
                                class="mt-6 border-t border-[#17233B]/10 pt-4 text-xs font-medium text-[#17233B]/45"
                            >
                                {{ category.courses_count }}
                                {{
                                    category.courses_count === 1
                                        ? "course"
                                        : "courses"
                                }}
                                ·
                                {{ category.resources_count }}
                                {{
                                    category.resources_count === 1
                                        ? "resource"
                                        : "resources"
                                }}
                            </p>
                        </article>
                    </div>
                </div>
            </section>

            <section v-if="resources.length" class="px-6 py-20 lg:px-10">
                <div class="mx-auto max-w-7xl">
                    <div class="mb-12 max-w-2xl">
                        <p
                            class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                        >
                            Downloads
                        </p>
                        <h2 class="mt-3 text-3xl font-bold md:text-4xl">
                            Learning Resources
                        </h2>
                        <p class="mt-4 leading-7 text-[#17233B]/65">
                            Guides, documents and links shared alongside the
                            courses.
                        </p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                        <article
                            v-for="resource in resources"
                            :key="resource.id"
                            class="rounded-2xl border border-[#17233B]/10 bg-white p-7 transition hover:-translate-y-1 hover:shadow-lg"
                        >
                            <span
                                v-if="resource.category"
                                class="rounded-full bg-[#F4F0E7] px-3 py-1 text-xs font-semibold text-[#8B6B32]"
                            >
                                {{ resource.category.name }}
                            </span>

                            <h3 class="mt-4 text-lg leading-snug font-bold">
                                {{ resource.title }}
                            </h3>

                            <p
                                v-if="resource.description"
                                class="mt-3 line-clamp-3 text-sm leading-7 text-[#17233B]/70"
                            >
                                {{ resource.description }}
                            </p>

                            <p
                                class="mt-4 text-xs font-medium text-[#17233B]/50"
                            >
                                <template v-if="resource.external_url">
                                    External resource
                                </template>
                                <template v-else>
                                    {{ resource.original_filename || "File" }}
                                    <span v-if="resource.file_type">
                                        ·
                                        {{ resource.file_type.toUpperCase() }}
                                    </span>
                                    <span v-if="resource.file_size">
                                        ·
                                        {{ formatFileSize(resource.file_size) }}
                                    </span>
                                </template>
                            </p>

                            <a
                                :href="`/learn/resources/${resource.id}/download`"
                                class="mt-4 inline-flex font-semibold text-[#B18A45] transition hover:text-[#17233B]"
                            >
                                Download →
                            </a>
                        </article>
                    </div>
                </div>
            </section>

            <section class="bg-white px-6 py-20 lg:px-10">
                <div class="mx-auto max-w-7xl">
                    <div class="mb-12 max-w-2xl">
                        <p
                            class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                        >
                            Our Learning Approach
                        </p>
                        <h2 class="mt-3 text-3xl font-bold md:text-4xl">
                            From understanding to application.
                        </h2>
                    </div>

                    <div class="grid gap-6 md:grid-cols-3">
                        <article
                            v-for="step in learningApproach"
                            :key="step.number"
                            class="border-l-2 border-[#B18A45] bg-[#FAF9F6] p-7 shadow-sm"
                        >
                            <span class="text-sm font-bold text-[#B18A45]">
                                STEP {{ step.number }}
                            </span>
                            <h3 class="mt-4 text-2xl font-bold">
                                {{ step.title }}
                            </h3>
                            <p class="mt-3 leading-7 text-[#17233B]/65">
                                {{ step.description }}
                            </p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="bg-[#F0EDE5] px-6 py-20 lg:px-10">
                <div class="mx-auto max-w-4xl text-center">
                    <p
                        class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                    >
                        Keep Growing
                    </p>

                    <h2 class="mt-4 text-3xl font-bold md:text-4xl">
                        Learning is the beginning of better opportunities.
                    </h2>

                    <p
                        class="mx-auto mt-5 max-w-2xl leading-8 text-[#17233B]/70"
                    >
                        Have questions about a topic or need guidance developing
                        practical skills? Get in touch to discuss learning and
                        mentorship.
                    </p>

                    <Link
                        href="/contact"
                        class="mt-8 inline-flex rounded-full bg-[#17233B] px-8 py-4 font-semibold text-white transition hover:bg-[#B18A45]"
                    >
                        Contact Us
                    </Link>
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
