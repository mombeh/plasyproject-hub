<script setup lang="ts">
import { computed, ref } from "vue";
import { Head, Link, router, useForm } from "@inertiajs/vue3";
import { toast } from "vue-sonner";
import { useConfirm } from "@/composables/useConfirm";
import {
    ArrowLeft,
    ArrowDown,
    ArrowUp,
    Eye,
    EyeOff,
    Pencil,
    Plus,
    Send,
    Star,
    Trash2,
    X,
} from "@lucide/vue";

interface Lesson {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    estimated_minutes: number | null;
    sort_order: number;
    status: "draft" | "published";
    published_at: string | null;
    course_module_id: number;
    resources?: unknown[];
}

interface CourseModule {
    id: number;
    title: string;
    description: string | null;
    sort_order: number;
    status: "draft" | "published";
    lessons: Lesson[];
}

interface Course {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    difficulty: string;
    estimated_duration: string | null;
    status: "draft" | "published";
    is_featured: boolean;
    published_at: string | null;
    category: { id: number; name: string; slug: string } | null;
    modules: CourseModule[];
}

const props = defineProps<{
    course: Course;
    flash?: {
        success?: string | null;
    };
}>();

const inputClass =
    "w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary";

const moduleForm = useForm({
    title: "",
    description: "",
    sort_order: null as number | null,
    status: "draft" as "draft" | "published",
});

const editingModuleId = ref<number | null>(null);
const moduleEditForm = useForm({
    title: "",
    description: "",
    sort_order: 0,
    status: "draft" as "draft" | "published",
});

const lessonCount = computed(() =>
    props.course.modules.reduce(
        (total, module) => total + module.lessons.length,
        0,
    ),
);

function submitModule() {
    moduleForm.post(`/dashboard/learning/courses/${props.course.id}/modules`, {
        preserveScroll: true,
        onSuccess: () => moduleForm.reset(),
    });
}

function startEditModule(module: CourseModule) {
    editingModuleId.value = module.id;
    moduleEditForm.title = module.title;
    moduleEditForm.description = module.description ?? "";
    moduleEditForm.sort_order = module.sort_order;
    moduleEditForm.status = module.status;
    moduleEditForm.clearErrors();
}

function submitModuleEdit(moduleId: number) {
    moduleEditForm.put(
        `/dashboard/learning/courses/${props.course.id}/modules/${moduleId}`,
        {
            preserveScroll: true,
            onSuccess: () => {
                editingModuleId.value = null;
            },
        },
    );
}

const { confirm, setLoading, state } = useConfirm();

async function deleteModule(module: CourseModule): Promise<void> {
    const ok = await confirm({
        title: `Delete module "${module.title}"?`,
        description: 'Its lessons will also be deleted. This operation cannot be undone.',
        confirmLabel: 'Delete module',
        destructive: true,
    })

    if (!ok) {
        return
    }

    setLoading(true)
    router.delete(
        `/dashboard/learning/courses/${props.course.id}/modules/${module.id}`,
        {
            preserveScroll: true,
            onSuccess: () => {
                setLoading(false)
                state.open = false
                toast.success('Module deleted successfully.')
            },
            onError: () => {
                setLoading(false)
                state.open = false
                toast.error('Unable to delete this module. Please try again.')
            },
        },
    )
}

function publishModule(module: CourseModule) {
    router.post(
        `/dashboard/learning/courses/${props.course.id}/modules/${module.id}/publish`,
        {},
        { preserveScroll: true },
    );
}

function unpublishModule(module: CourseModule) {
    router.post(
        `/dashboard/learning/courses/${props.course.id}/modules/${module.id}/unpublish`,
        {},
        { preserveScroll: true },
    );
}

function moveModule(index: number, direction: -1 | 1) {
    const ids = props.course.modules.map((module) => module.id);
    const target = index + direction;

    if (target < 0 || target >= ids.length) return;

    [ids[index], ids[target]] = [ids[target], ids[index]];

    router.patch(
        `/dashboard/learning/courses/${props.course.id}/modules/reorder`,
        { module_ids: ids },
        { preserveScroll: true },
    );
}

async function deleteLesson(module: CourseModule, lesson: Lesson): Promise<void> {
    const ok = await confirm({
        title: `Delete lesson "${lesson.title}"?`,
        description: 'This action will permanently delete this lesson. This operation cannot be undone.',
        confirmLabel: 'Delete lesson',
        destructive: true,
    })

    if (!ok) {
        return
    }

    setLoading(true)
    router.delete(
        `/dashboard/learning/courses/${props.course.id}/modules/${module.id}/lessons/${lesson.id}`,
        {
            preserveScroll: true,
            onSuccess: () => {
                setLoading(false)
                state.open = false
                toast.success('Lesson deleted successfully.')
            },
            onError: () => {
                setLoading(false)
                state.open = false
                toast.error('Unable to delete this lesson. Please try again.')
            },
        },
    )
}

function publishLesson(module: CourseModule, lesson: Lesson) {
    router.post(
        `/dashboard/learning/courses/${props.course.id}/modules/${module.id}/lessons/${lesson.id}/publish`,
        {},
        { preserveScroll: true },
    );
}

function unpublishLesson(module: CourseModule, lesson: Lesson) {
    router.post(
        `/dashboard/learning/courses/${props.course.id}/modules/${module.id}/lessons/${lesson.id}/unpublish`,
        {},
        { preserveScroll: true },
    );
}

function moveLesson(module: CourseModule, index: number, direction: -1 | 1) {
    const ids = module.lessons.map((lesson) => lesson.id);
    const target = index + direction;

    if (target < 0 || target >= ids.length) return;

    [ids[index], ids[target]] = [ids[target], ids[index]];

    router.patch(
        `/dashboard/learning/courses/${props.course.id}/modules/${module.id}/lessons/reorder`,
        { lesson_ids: ids },
        { preserveScroll: true },
    );
}

function publishCourse() {
    router.post(
        `/dashboard/learning/courses/${props.course.id}/publish`,
        {},
        { preserveScroll: true },
    );
}

function unpublishCourse() {
    router.post(
        `/dashboard/learning/courses/${props.course.id}/unpublish`,
        {},
        { preserveScroll: true },
    );
}

function toggleFeatured() {
    router.patch(
        `/dashboard/learning/courses/${props.course.id}/featured`,
        {},
        { preserveScroll: true },
    );
}

async function deleteCourse(): Promise<void> {
    const ok = await confirm({
        title: `Delete course "${props.course.title}"?`,
        description: 'Its modules and lessons will also be deleted. This operation cannot be undone.',
        confirmLabel: 'Delete course',
        destructive: true,
    })

    if (!ok) {
        return
    }

    setLoading(true)
    router.delete(`/dashboard/learning/courses/${props.course.id}`, {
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
</script>

<template>
    <Head :title="`Manage ${course.title}`" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div>
            <Link
                href="/dashboard/learning/courses"
                class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Back to courses
            </Link>

            <div
                class="flex flex-col justify-between gap-4 lg:flex-row lg:items-start"
            >
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <h1
                            class="text-2xl font-bold tracking-tight text-foreground"
                        >
                            {{ course.title }}
                        </h1>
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
                        <span
                            v-if="course.is_featured"
                            class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-1 text-xs font-medium text-amber-700"
                        >
                            <Star class="size-3" fill="currentColor" />
                            Featured
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-muted-foreground">
                        {{ course.category?.name || "Uncategorized" }} ·
                        {{ course.difficulty }} ·
                        {{ course.estimated_duration || "Duration not set" }}
                        · {{ course.modules.length }} modules ·
                        {{ lessonCount }} lessons
                    </p>
                    <p
                        v-if="course.excerpt"
                        class="mt-2 max-w-2xl text-sm text-muted-foreground"
                    >
                        {{ course.excerpt }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <Link
                        :href="`/dashboard/learning/courses/${course.id}/preview`"
                        class="inline-flex items-center gap-2 rounded-lg border border-sidebar-border px-3 py-2 text-sm font-medium transition hover:bg-muted"
                    >
                        <Eye class="size-4" />
                        Preview
                    </Link>
                    <a
                        v-if="course.status === 'published'"
                        :href="`/learn/courses/${course.slug}`"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-lg border border-sidebar-border px-3 py-2 text-sm font-medium transition hover:bg-muted"
                    >
                        View public course
                    </a>
                    <Link
                        :href="`/dashboard/learning/courses/${course.id}/edit`"
                        class="inline-flex items-center gap-2 rounded-lg border border-sidebar-border px-3 py-2 text-sm font-medium transition hover:bg-muted"
                    >
                        <Pencil class="size-4" />
                        Edit course details
                    </Link>
                    <button
                        v-if="course.status === 'draft'"
                        type="button"
                        @click="publishCourse"
                        class="inline-flex items-center gap-2 rounded-lg bg-primary px-3 py-2 text-sm font-medium text-primary-foreground transition hover:opacity-90"
                    >
                        <Send class="size-4" />
                        Publish
                    </button>
                    <button
                        v-else
                        type="button"
                        @click="unpublishCourse"
                        class="inline-flex items-center gap-2 rounded-lg border border-sidebar-border px-3 py-2 text-sm font-medium transition hover:bg-muted"
                    >
                        <EyeOff class="size-4" />
                        Unpublish
                    </button>
                    <button
                        type="button"
                        @click="toggleFeatured"
                        class="inline-flex items-center gap-2 rounded-lg border border-sidebar-border px-3 py-2 text-sm font-medium transition hover:bg-muted"
                        :class="
                            course.is_featured
                                ? 'text-amber-600'
                                : 'text-muted-foreground'
                        "
                    >
                        <Star
                            class="size-4"
                            :fill="course.is_featured ? 'currentColor' : 'none'"
                        />
                        {{ course.is_featured ? "Featured" : "Feature" }}
                    </button>
                    <button
                        type="button"
                        @click="deleteCourse"
                        class="inline-flex items-center gap-2 rounded-lg border border-destructive/30 px-3 py-2 text-sm font-medium text-destructive transition hover:bg-destructive/10"
                    >
                        <Trash2 class="size-4" />
                        Delete course
                    </button>
                </div>
            </div>
        </div>

        <div
            v-if="flash?.success"
            class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800"
        >
            {{ flash.success }}
        </div>

        <!-- Add module -->
        <form
            @submit.prevent="submitModule"
            class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
        >
            <h2 class="mb-5 font-semibold text-foreground">Add a module</h2>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label
                        for="module-title"
                        class="mb-2 block text-sm font-medium"
                    >
                        Module title *
                    </label>
                    <input
                        id="module-title"
                        v-model="moduleForm.title"
                        type="text"
                        required
                        maxlength="180"
                        placeholder="e.g. Introduction to Project Management"
                        :class="inputClass"
                    />
                    <p
                        v-if="moduleForm.errors.title"
                        class="mt-1 text-sm text-destructive"
                    >
                        {{ moduleForm.errors.title }}
                    </p>
                </div>

                <div>
                    <label
                        for="module-status"
                        class="mb-2 block text-sm font-medium"
                    >
                        Status
                    </label>
                    <select
                        id="module-status"
                        v-model="moduleForm.status"
                        :class="inputClass"
                    >
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label
                        for="module-description"
                        class="mb-2 block text-sm font-medium"
                    >
                        Module description
                    </label>
                    <textarea
                        id="module-description"
                        v-model="moduleForm.description"
                        rows="3"
                        maxlength="5000"
                        :class="inputClass"
                    />
                    <p
                        v-if="moduleForm.errors.description"
                        class="mt-1 text-sm text-destructive"
                    >
                        {{ moduleForm.errors.description }}
                    </p>
                </div>
            </div>

            <button
                type="submit"
                :disabled="moduleForm.processing"
                class="mt-6 inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:opacity-50"
            >
                <Plus class="size-4" />
                Add module
            </button>
        </form>

        <!-- Modules -->
        <div
            v-if="course.modules.length === 0"
            class="rounded-xl border border-sidebar-border bg-card px-6 py-14 text-center"
        >
            <h3 class="font-semibold text-foreground">No modules yet</h3>
            <p class="mt-2 text-sm text-muted-foreground">
                Add a module above, then add lessons inside it.
            </p>
        </div>

        <div v-else class="space-y-6">
            <section
                v-for="(module, moduleIndex) in course.modules"
                :key="module.id"
                class="rounded-xl border border-sidebar-border bg-card"
            >
                <div class="border-b border-sidebar-border p-5">
                    <div
                        v-if="editingModuleId !== module.id"
                        class="flex flex-wrap items-start justify-between gap-3"
                    >
                        <div>
                            <div class="flex flex-wrap items-center gap-3">
                                <h2 class="font-semibold text-foreground">
                                    {{ moduleIndex + 1 }}. {{ module.title }}
                                </h2>
                                <span
                                    class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="
                                        module.status === 'published'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-yellow-100 text-yellow-700'
                                    "
                                >
                                    {{
                                        module.status === "published"
                                            ? "Published"
                                            : "Draft"
                                    }}
                                </span>
                            </div>
                            <p
                                v-if="module.description"
                                class="mt-1 max-w-2xl text-sm text-muted-foreground"
                            >
                                {{ module.description }}
                            </p>
                            <p class="mt-1 text-xs text-muted-foreground">
                                {{ module.lessons.length }} lessons
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <button
                                type="button"
                                class="rounded-lg border border-sidebar-border p-2 transition hover:bg-muted disabled:opacity-40"
                                :disabled="moduleIndex === 0"
                                title="Move module up"
                                @click="moveModule(moduleIndex, -1)"
                            >
                                <ArrowUp class="size-4" />
                            </button>
                            <button
                                type="button"
                                class="rounded-lg border border-sidebar-border p-2 transition hover:bg-muted disabled:opacity-40"
                                :disabled="
                                    moduleIndex === course.modules.length - 1
                                "
                                title="Move module down"
                                @click="moveModule(moduleIndex, 1)"
                            >
                                <ArrowDown class="size-4" />
                            </button>
                            <button
                                v-if="module.status === 'draft'"
                                type="button"
                                @click="publishModule(module)"
                                class="inline-flex items-center gap-1 rounded-lg border border-sidebar-border px-3 py-2 text-sm font-medium transition hover:bg-muted"
                            >
                                <Send class="size-4" />
                                Publish
                            </button>
                            <button
                                v-else
                                type="button"
                                @click="unpublishModule(module)"
                                class="inline-flex items-center gap-1 rounded-lg border border-sidebar-border px-3 py-2 text-sm font-medium transition hover:bg-muted"
                            >
                                <EyeOff class="size-4" />
                                Unpublish
                            </button>
                            <button
                                type="button"
                                @click="startEditModule(module)"
                                class="inline-flex items-center gap-1 rounded-lg border border-sidebar-border px-3 py-2 text-sm font-medium transition hover:bg-muted"
                            >
                                <Pencil class="size-4" />
                                Edit
                            </button>
                            <button
                                type="button"
                                @click="deleteModule(module)"
                                class="text-muted-foreground transition hover:text-destructive"
                                title="Delete module"
                            >
                                <Trash2 class="size-4" />
                            </button>
                        </div>
                    </div>

                    <form
                        v-else
                        @submit.prevent="submitModuleEdit(module.id)"
                        class="grid gap-4 sm:grid-cols-2"
                    >
                        <div>
                            <label
                                :for="`module-edit-title-${module.id}`"
                                class="mb-2 block text-sm font-medium"
                            >
                                Module title *
                            </label>
                            <input
                                :id="`module-edit-title-${module.id}`"
                                v-model="moduleEditForm.title"
                                type="text"
                                required
                                maxlength="180"
                                :class="inputClass"
                            />
                            <p
                                v-if="moduleEditForm.errors.title"
                                class="mt-1 text-sm text-destructive"
                            >
                                {{ moduleEditForm.errors.title }}
                            </p>
                        </div>
                        <div>
                            <label
                                :for="`module-edit-status-${module.id}`"
                                class="mb-2 block text-sm font-medium"
                            >
                                Status
                            </label>
                            <select
                                :id="`module-edit-status-${module.id}`"
                                v-model="moduleEditForm.status"
                                :class="inputClass"
                            >
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label
                                :for="`module-edit-desc-${module.id}`"
                                class="mb-2 block text-sm font-medium"
                            >
                                Description
                            </label>
                            <textarea
                                :id="`module-edit-desc-${module.id}`"
                                v-model="moduleEditForm.description"
                                rows="3"
                                maxlength="5000"
                                :class="inputClass"
                            />
                        </div>
                        <div class="flex items-center gap-3 sm:col-span-2">
                            <button
                                type="submit"
                                :disabled="moduleEditForm.processing"
                                class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:opacity-50"
                            >
                                Save module
                            </button>
                            <button
                                type="button"
                                @click="editingModuleId = null"
                                class="inline-flex items-center justify-center gap-2 rounded-lg border border-sidebar-border px-4 py-2.5 text-sm font-medium transition hover:bg-muted"
                            >
                                <X class="size-4" />
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>

                <div class="p-5">
                    <div
                        v-if="module.lessons.length === 0"
                        class="text-sm text-muted-foreground"
                    >
                        No lessons in this module yet.
                    </div>

                    <ul v-else class="space-y-3">
                        <li
                            v-for="(lesson, lessonIndex) in module.lessons"
                            :key="lesson.id"
                            class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-sidebar-border bg-background px-4 py-3"
                        >
                            <div>
                                <p class="font-medium text-foreground">
                                    {{ lessonIndex + 1 }}. {{ lesson.title }}
                                </p>
                                <p class="mt-0.5 text-xs text-muted-foreground">
                                    /learn/courses/{{ course.slug }}/lessons/{{
                                        lesson.slug
                                    }}
                                    ·
                                    {{
                                        lesson.estimated_minutes
                                            ? `${lesson.estimated_minutes} min`
                                            : "No time estimate"
                                    }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2">
                                <span
                                    class="mr-2 inline-flex rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="
                                        lesson.status === 'published'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-yellow-100 text-yellow-700'
                                    "
                                >
                                    {{
                                        lesson.status === "published"
                                            ? "Published"
                                            : "Draft"
                                    }}
                                </span>
                                <button
                                    type="button"
                                    class="rounded-lg border border-sidebar-border p-2 transition hover:bg-muted disabled:opacity-40"
                                    :disabled="lessonIndex === 0"
                                    title="Move lesson up"
                                    @click="moveLesson(module, lessonIndex, -1)"
                                >
                                    <ArrowUp class="size-4" />
                                </button>
                                <button
                                    type="button"
                                    class="rounded-lg border border-sidebar-border p-2 transition hover:bg-muted disabled:opacity-40"
                                    :disabled="
                                        lessonIndex ===
                                        module.lessons.length - 1
                                    "
                                    title="Move lesson down"
                                    @click="moveLesson(module, lessonIndex, 1)"
                                >
                                    <ArrowDown class="size-4" />
                                </button>
                                <Link
                                    :href="`/dashboard/learning/courses/${course.id}/modules/${module.id}/lessons/${lesson.id}/preview`"
                                    class="text-muted-foreground transition hover:text-foreground"
                                    title="Preview lesson"
                                >
                                    <Eye class="size-4" />
                                </Link>
                                <button
                                    v-if="lesson.status === 'draft'"
                                    type="button"
                                    @click="publishLesson(module, lesson)"
                                    class="text-muted-foreground transition hover:text-primary"
                                    title="Publish lesson"
                                >
                                    <Send class="size-4" />
                                </button>
                                <button
                                    v-else
                                    type="button"
                                    @click="unpublishLesson(module, lesson)"
                                    class="text-muted-foreground transition hover:text-foreground"
                                    title="Unpublish lesson"
                                >
                                    <EyeOff class="size-4" />
                                </button>
                                <Link
                                    :href="`/dashboard/learning/courses/${course.id}/modules/${module.id}/lessons/${lesson.id}/edit`"
                                    class="text-muted-foreground transition hover:text-primary"
                                    title="Edit lesson"
                                >
                                    <Pencil class="size-4" />
                                </Link>
                                <button
                                    type="button"
                                    @click="deleteLesson(module, lesson)"
                                    class="text-muted-foreground transition hover:text-destructive"
                                    title="Delete lesson"
                                >
                                    <Trash2 class="size-4" />
                                </button>
                            </div>
                        </li>
                    </ul>

                    <Link
                        :href="`/dashboard/learning/courses/${course.id}/modules/${module.id}/lessons/create`"
                        class="mt-4 inline-flex items-center gap-2 rounded-lg border border-sidebar-border px-3 py-2 text-sm font-medium transition hover:bg-muted"
                    >
                        <Plus class="size-4" />
                        Add lesson
                    </Link>
                </div>
            </section>
        </div>
    </div>
</template>
