<script setup lang="ts">
import { Head, Link } from "@inertiajs/vue3";
import {
    ArrowLeft,
    BookOpen,
    FolderOpen,
    GraduationCap,
    Layers,
    FileDown,
    PlayCircle,
} from "@lucide/vue";

interface Stats {
    categories: number;
    courses: number;
    published_courses: number;
    draft_courses: number;
    modules: number;
    lessons: number;
    published_lessons: number;
    resources: number;
    published_resources: number;
}

interface RecentCourse {
    id: number;
    title: string;
    slug: string;
    difficulty: string;
    status: "draft" | "published";
    is_featured: boolean;
    published_at: string | null;
    updated_at: string;
    category: { id: number; name: string } | null;
}

defineProps<{
    stats: Stats;
    recentCourses: RecentCourse[];
    flash?: {
        success?: string | null;
    };
}>();

const sections = [
    {
        title: "Courses",
        description:
            "Create courses and manage modules, lessons and publishing.",
        href: "/dashboard/learning/courses",
        action: "Manage courses",
        icon: GraduationCap,
    },
    {
        title: "Categories",
        description: "Organize courses into learning areas and categories.",
        href: "/dashboard/learning/categories",
        action: "Manage categories",
        icon: FolderOpen,
    },
    {
        title: "Learning Resources",
        description: "Upload and manage downloadable learning materials.",
        href: "/dashboard/learning/resources",
        action: "Manage resources",
        icon: FileDown,
    },
];

function formatDate(date: string | null): string {
    if (!date) return "—";

    return new Date(date).toLocaleDateString(undefined, {
        day: "numeric",
        month: "short",
        year: "numeric",
    });
}
</script>

<template>
    <Head title="Learning Management" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div>
            <Link
                href="/dashboard"
                class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Back to dashboard
            </Link>

            <h1 class="text-2xl font-bold tracking-tight text-foreground">
                Learning Management
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Manage courses, categories, modules, lessons and learning
                resources.
            </p>
        </div>

        <div
            v-if="flash?.success"
            class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800"
        >
            {{ flash.success }}
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-sidebar-border bg-card p-5">
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-muted p-3">
                        <GraduationCap class="size-5 text-foreground" />
                    </div>
                    <p class="text-sm font-medium text-muted-foreground">
                        Courses
                    </p>
                </div>
                <p class="mt-4 text-3xl font-bold text-foreground">
                    {{ stats.courses }}
                </p>
                <p class="mt-1 text-xs text-muted-foreground">
                    {{ stats.published_courses }} published ·
                    {{ stats.draft_courses }} draft
                </p>
            </div>

            <div class="rounded-xl border border-sidebar-border bg-card p-5">
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-muted p-3">
                        <Layers class="size-5 text-foreground" />
                    </div>
                    <p class="text-sm font-medium text-muted-foreground">
                        Modules
                    </p>
                </div>
                <p class="mt-4 text-3xl font-bold text-foreground">
                    {{ stats.modules }}
                </p>
                <p class="mt-1 text-xs text-muted-foreground">
                    Across all courses
                </p>
            </div>

            <div class="rounded-xl border border-sidebar-border bg-card p-5">
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-muted p-3">
                        <PlayCircle class="size-5 text-foreground" />
                    </div>
                    <p class="text-sm font-medium text-muted-foreground">
                        Lessons
                    </p>
                </div>
                <p class="mt-4 text-3xl font-bold text-foreground">
                    {{ stats.lessons }}
                </p>
                <p class="mt-1 text-xs text-muted-foreground">
                    {{ stats.published_lessons }} published
                </p>
            </div>

            <div class="rounded-xl border border-sidebar-border bg-card p-5">
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-muted p-3">
                        <FileDown class="size-5 text-foreground" />
                    </div>
                    <p class="text-sm font-medium text-muted-foreground">
                        Resources
                    </p>
                </div>
                <p class="mt-4 text-3xl font-bold text-foreground">
                    {{ stats.resources }}
                </p>
                <p class="mt-1 text-xs text-muted-foreground">
                    {{ stats.published_resources }} published ·{{
                        stats.categories
                    }}
                    categories
                </p>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <Link
                v-for="section in sections"
                :key="section.title"
                :href="section.href"
                class="group rounded-xl border border-border bg-card p-5 transition hover:border-primary/50 hover:shadow-sm"
            >
                <div class="w-fit rounded-lg bg-muted p-3">
                    <component
                        :is="section.icon"
                        class="size-5 text-foreground"
                    />
                </div>
                <h2 class="mt-4 font-semibold text-foreground">
                    {{ section.title }}
                </h2>
                <p class="mt-1 text-sm text-muted-foreground">
                    {{ section.description }}
                </p>
                <p
                    class="mt-4 text-sm font-medium text-primary transition group-hover:underline"
                >
                    {{ section.action }} →
                </p>
            </Link>
        </div>

        <div class="rounded-xl border border-sidebar-border bg-card">
            <div
                class="flex items-center justify-between border-b border-sidebar-border p-5"
            >
                <div>
                    <h2 class="font-semibold text-foreground">
                        Recent courses
                    </h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Courses you updated most recently.
                    </p>
                </div>
                <BookOpen class="size-5 text-muted-foreground" />
            </div>

            <div
                v-if="recentCourses.length === 0"
                class="px-6 py-12 text-center"
            >
                <h3 class="font-semibold text-foreground">No courses yet</h3>
                <p class="mt-2 text-sm text-muted-foreground">
                    Create your first course to get started.
                </p>
            </div>

            <ul v-else class="divide-y divide-sidebar-border">
                <li
                    v-for="course in recentCourses"
                    :key="course.id"
                    class="flex flex-wrap items-center justify-between gap-3 px-5 py-4"
                >
                    <div>
                        <Link
                            :href="`/dashboard/learning/courses/${course.id}`"
                            class="font-medium text-foreground transition hover:text-primary"
                        >
                            {{ course.title }}
                        </Link>
                        <p class="mt-1 text-xs text-muted-foreground">
                            {{ course.category?.name || "Uncategorized" }}
                            · {{ course.difficulty }} · Updated
                            {{ formatDate(course.updated_at) }}
                        </p>
                    </div>
                    <span
                        class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium"
                        :class="
                            course.status === 'published'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-yellow-100 text-yellow-700'
                        "
                    >
                        {{
                            course.status === "published"
                                ? "Published"
                                : "Draft"
                        }}
                    </span>
                </li>
            </ul>
        </div>
    </div>
</template>
