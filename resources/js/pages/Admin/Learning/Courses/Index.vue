<script setup lang="ts">
import { Head, Link, router } from "@inertiajs/vue3";
import { toast } from "vue-sonner";
import { useConfirm } from "@/composables/useConfirm";
import {
    Plus,
    Pencil,
    Trash2,
    ExternalLink,
    Eye,
    EyeOff,
    Send,
    Star,
    Layers,
} from "@lucide/vue";

interface Course {
    id: number;
    title: string;
    slug: string;
    difficulty: string;
    status: "draft" | "published";
    is_featured: boolean;
    published_at: string | null;
    updated_at: string;
    modules_count: number;
    lessons_count: number;
    category: { id: number; name: string } | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface CoursePagination {
    data: Course[];
    current_page: number;
    last_page: number;
    total: number;
    links: PaginationLink[];
}

defineProps<{
    courses: CoursePagination;
    flash?: {
        success?: string | null;
    };
}>();

function formatDate(date: string | null): string {
    if (!date) return "—";

    return new Date(date).toLocaleDateString(undefined, {
        day: "numeric",
        month: "short",
        year: "numeric",
    });
}

const { confirm, setLoading, state } = useConfirm();

async function deleteCourse(course: Course): Promise<void> {
    const ok = await confirm({
        title: `Delete ${course.title}?`,
        description: 'This action will permanently delete this course. This operation cannot be undone.',
        confirmLabel: 'Delete course',
        destructive: true,
    })

    if (!ok) {
        return
    }

    setLoading(true)
    router.delete(`/dashboard/learning/courses/${course.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            setLoading(false)
            state.open = false
            toast.success('Course deleted successfully.')
        },
        onError: () => {
            setLoading(false)
            state.open = false
            toast.error('Unable to delete this course. Please try again.')
        },
    })
}

function publishCourse(course: Course) {
    router.post(
        `/dashboard/learning/courses/${course.id}/publish`,
        {},
        { preserveScroll: true },
    );
}

function unpublishCourse(course: Course) {
    router.post(
        `/dashboard/learning/courses/${course.id}/unpublish`,
        {},
        { preserveScroll: true },
    );
}

function toggleFeatured(course: Course) {
    router.patch(
        `/dashboard/learning/courses/${course.id}/featured`,
        {},
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head title="Learning Courses" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <Link
                    href="/dashboard/learning"
                    class="mb-2 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
                >
                    ← Learning management
                </Link>
                <h1 class="text-2xl font-bold tracking-tight text-foreground">
                    Courses
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Create, organize, publish and manage courses.
                </p>
            </div>

            <Link
                href="/dashboard/learning/courses/create"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90"
            >
                <Plus class="size-4" />
                Create course
            </Link>
        </div>

        <div
            v-if="flash?.success"
            class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800"
        >
            {{ flash.success }}
        </div>

        <div class="rounded-xl border border-sidebar-border bg-card">
            <div class="border-b border-sidebar-border p-5">
                <h2 class="font-semibold text-foreground">All courses</h2>
                <p class="mt-1 text-sm text-muted-foreground">
                    {{ courses.total }} courses in total
                </p>
            </div>

            <div
                v-if="courses.data.length === 0"
                class="px-6 py-16 text-center"
            >
                <h3 class="font-semibold text-foreground">No courses yet</h3>
                <p class="mt-2 text-sm text-muted-foreground">
                    Create your first course to get started.
                </p>
                <Link
                    href="/dashboard/learning/courses/create"
                    class="mt-5 inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground"
                >
                    <Plus class="size-4" />
                    Create your first course
                </Link>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted/50 text-muted-foreground">
                        <tr>
                            <th class="px-5 py-3 font-medium">Course</th>
                            <th class="px-5 py-3 font-medium">Category</th>
                            <th class="px-5 py-3 font-medium">Content</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 font-medium">Featured</th>
                            <th class="px-5 py-3 font-medium">Updated</th>
                            <th class="px-5 py-3 text-right font-medium">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-sidebar-border">
                        <tr
                            v-for="course in courses.data"
                            :key="course.id"
                            class="transition hover:bg-muted/30"
                        >
                            <td class="max-w-xs px-5 py-4">
                                <p class="truncate font-medium text-foreground">
                                    {{ course.title }}
                                </p>
                                <p
                                    class="mt-1 truncate text-xs text-muted-foreground"
                                >
                                    /learn/courses/{{ course.slug }} ·
                                    {{ course.difficulty }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-muted-foreground">
                                {{ course.category?.name || "Uncategorized" }}
                            </td>

                            <td class="px-5 py-4 text-muted-foreground">
                                {{ course.modules_count }} modules ·
                                {{ course.lessons_count }} lessons
                            </td>

                            <td class="px-5 py-4">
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
                            </td>

                            <td class="px-5 py-4">
                                <button
                                    type="button"
                                    @click="toggleFeatured(course)"
                                    class="transition"
                                    :class="
                                        course.is_featured
                                            ? 'text-amber-500 hover:text-amber-600'
                                            : 'text-muted-foreground hover:text-amber-500'
                                    "
                                    :title="
                                        course.is_featured
                                            ? 'Unmark as featured'
                                            : 'Mark as featured'
                                    "
                                >
                                    <Star
                                        class="size-4"
                                        :fill="
                                            course.is_featured
                                                ? 'currentColor'
                                                : 'none'
                                        "
                                    />
                                </button>
                            </td>

                            <td
                                class="px-5 py-4 whitespace-nowrap text-muted-foreground"
                            >
                                {{ formatDate(course.updated_at) }}
                            </td>

                            <td class="px-5 py-4">
                                <div
                                    class="flex items-center justify-end gap-3"
                                >
                                    <Link
                                        :href="`/dashboard/learning/courses/${course.id}`"
                                        class="text-muted-foreground transition hover:text-primary"
                                        title="Manage modules and lessons"
                                    >
                                        <Layers class="size-4" />
                                    </Link>

                                    <Link
                                        :href="`/dashboard/learning/courses/${course.id}/preview`"
                                        class="text-muted-foreground transition hover:text-foreground"
                                        title="Preview course"
                                    >
                                        <Eye class="size-4" />
                                    </Link>

                                    <a
                                        v-if="course.status === 'published'"
                                        :href="`/learn/courses/${course.slug}`"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-muted-foreground transition hover:text-foreground"
                                        title="View course"
                                    >
                                        <ExternalLink class="size-4" />
                                    </a>

                                    <button
                                        v-if="course.status === 'draft'"
                                        type="button"
                                        @click="publishCourse(course)"
                                        class="text-muted-foreground transition hover:text-primary"
                                        title="Publish course"
                                    >
                                        <Send class="size-4" />
                                    </button>
                                    <button
                                        v-else
                                        type="button"
                                        @click="unpublishCourse(course)"
                                        class="text-muted-foreground transition hover:text-foreground"
                                        title="Unpublish course"
                                    >
                                        <EyeOff class="size-4" />
                                    </button>

                                    <Link
                                        :href="`/dashboard/learning/courses/${course.id}/edit`"
                                        class="text-muted-foreground transition hover:text-primary"
                                        title="Edit course"
                                    >
                                        <Pencil class="size-4" />
                                    </Link>

                                    <button
                                        type="button"
                                        @click="deleteCourse(course)"
                                        class="text-muted-foreground transition hover:text-destructive"
                                        title="Delete course"
                                    >
                                        <Trash2 class="size-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                v-if="courses.last_page > 1"
                class="flex flex-wrap items-center justify-between gap-3 border-t border-sidebar-border p-4"
            >
                <p class="text-sm text-muted-foreground">
                    Page {{ courses.current_page }} of
                    {{ courses.last_page }}
                </p>

                <div class="flex flex-wrap gap-1">
                    <template
                        v-for="(link, index) in courses.links"
                        :key="index"
                    >
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            preserve-scroll
                            class="rounded-md border px-3 py-1.5 text-sm transition"
                            :class="
                                link.active
                                    ? 'border-primary bg-primary text-primary-foreground'
                                    : 'border-sidebar-border text-foreground hover:bg-muted'
                            "
                            v-html="link.label"
                        />
                        <span
                            v-else
                            class="rounded-md border border-sidebar-border px-3 py-1.5 text-sm text-muted-foreground opacity-50"
                            v-html="link.label"
                        />
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>
