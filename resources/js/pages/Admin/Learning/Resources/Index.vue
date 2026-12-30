<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import { useConfirm } from '@/composables/useConfirm';
import {
    ArrowLeft,
    Download,
    EyeOff,
    Pencil,
    Plus,
    Send,
    Trash2,
} from '@lucide/vue';

interface LearningResource {
    id: number;
    title: string;
    description: string | null;
    file_path: string | null;
    external_url: string | null;
    original_filename: string | null;
    file_type: string | null;
    file_size: number | null;
    status: 'draft' | 'published';
    category: { id: number; name: string } | null;
    course: { id: number; title: string } | null;
    lesson: { id: number; title: string } | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface ResourcePagination {
    data: LearningResource[];
    current_page: number;
    last_page: number;
    total: number;
    links: PaginationLink[];
}

defineProps<{
    resources: ResourcePagination;
    flash?: {
        success?: string | null;
    };
}>();

function formatFileSize(bytes: number | null): string {
    if (!bytes) return '—';

    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;

    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
}

const { confirm, setLoading, state } = useConfirm();

async function deleteResource(resource: LearningResource): Promise<void> {
    const ok = await confirm({
        title: `Delete ${resource.title}?`,
        description: 'This action will permanently delete this resource. This operation cannot be undone.',
        confirmLabel: 'Delete resource',
        destructive: true,
    })

    if (!ok) {
        return
    }

    setLoading(true)
    router.delete(`/dashboard/learning/resources/${resource.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            setLoading(false)
            state.open = false
            toast.success('Resource deleted successfully.')
        },
        onError: () => {
            setLoading(false)
            state.open = false
            toast.error('Unable to delete this resource. Please try again.')
        },
    })
}

function publishResource(resource: LearningResource) {
    router.post(
        `/dashboard/learning/resources/${resource.id}/publish`,
        {},
        { preserveScroll: true },
    );
}

function unpublishResource(resource: LearningResource) {
    router.post(
        `/dashboard/learning/resources/${resource.id}/unpublish`,
        {},
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head title="Learning Resources" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div>
            <Link
                href="/dashboard/learning"
                class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Back to learning management
            </Link>

            <div
                class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
            >
                <div>
                    <h1
                        class="text-2xl font-bold tracking-tight text-foreground"
                    >
                        Learning Resources
                    </h1>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Upload files or link external materials to categories,
                        courses and lessons.
                    </p>
                </div>

                <Link
                    href="/dashboard/learning/resources/create"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90"
                >
                    <Plus class="size-4" />
                    Add resource
                </Link>
            </div>
        </div>

        <div
            v-if="flash?.success"
            class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800"
        >
            {{ flash.success }}
        </div>

        <div
            class="overflow-hidden rounded-xl border border-sidebar-border bg-card"
        >
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="border-b border-sidebar-border bg-muted/40">
                        <tr>
                            <th class="px-5 py-3 font-medium">Title</th>
                            <th class="px-5 py-3 font-medium">Attached to</th>
                            <th class="px-5 py-3 font-medium">File</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 text-right font-medium">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="resource in resources.data"
                            :key="resource.id"
                            class="border-b border-sidebar-border last:border-0"
                        >
                            <td class="px-5 py-4">
                                <p class="font-medium text-foreground">
                                    {{ resource.title }}
                                </p>
                                <p
                                    v-if="resource.description"
                                    class="mt-0.5 max-w-sm truncate text-xs text-muted-foreground"
                                >
                                    {{ resource.description }}
                                </p>
                            </td>
                            <td class="px-5 py-4 text-muted-foreground">
                                <span v-if="resource.lesson">
                                    Lesson: {{ resource.lesson.title }}
                                </span>
                                <span v-else-if="resource.course">
                                    Course: {{ resource.course.title }}
                                </span>
                                <span v-else-if="resource.category">
                                    Category: {{ resource.category.name }}
                                </span>
                                <span v-else>General</span>
                            </td>
                            <td class="px-5 py-4 text-muted-foreground">
                                <span v-if="resource.external_url">
                                    External link
                                </span>
                                <span v-else>
                                    {{ resource.original_filename || 'File' }}
                                    · {{ formatFileSize(resource.file_size) }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="
                                        resource.status === 'published'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-yellow-100 text-yellow-700'
                                    "
                                >
                                    {{
                                        resource.status === 'published'
                                            ? 'Published'
                                            : 'Draft'
                                    }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div
                                    class="flex items-center justify-end gap-3"
                                >
                                    <a
                                        v-if="resource.status === 'published'"
                                        :href="`/learn/resources/${resource.id}/download`"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-muted-foreground transition hover:text-foreground"
                                        title="Open/download resource"
                                    >
                                        <Download class="size-4" />
                                    </a>
                                    <button
                                        v-if="resource.status === 'draft'"
                                        type="button"
                                        @click="publishResource(resource)"
                                        class="text-muted-foreground transition hover:text-primary"
                                        title="Publish resource"
                                    >
                                        <Send class="size-4" />
                                    </button>
                                    <button
                                        v-else
                                        type="button"
                                        @click="unpublishResource(resource)"
                                        class="text-muted-foreground transition hover:text-foreground"
                                        title="Unpublish resource"
                                    >
                                        <EyeOff class="size-4" />
                                    </button>
                                    <Link
                                        :href="`/dashboard/learning/resources/${resource.id}/edit`"
                                        class="text-muted-foreground transition hover:text-primary"
                                        title="Edit resource"
                                    >
                                        <Pencil class="size-4" />
                                    </Link>
                                    <button
                                        type="button"
                                        @click="deleteResource(resource)"
                                        class="text-muted-foreground transition hover:text-destructive"
                                        title="Delete resource"
                                    >
                                        <Trash2 class="size-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="resources.data.length === 0">
                            <td
                                colspan="5"
                                class="px-5 py-12 text-center text-muted-foreground"
                            >
                                No learning resources yet. Add your first
                                resource to share files or external links.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                v-if="resources.last_page > 1"
                class="flex flex-wrap items-center gap-2 border-t border-sidebar-border px-5 py-4"
            >
                <template v-for="link in resources.links" :key="link.label">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        class="rounded-lg px-3 py-1.5 text-sm transition"
                        :class="
                            link.active
                                ? 'bg-primary text-primary-foreground'
                                : 'text-muted-foreground hover:bg-muted hover:text-foreground'
                        "
                    >
                        {{ link.label }}
                    </Link>
                    <span
                        v-else
                        class="px-3 py-1.5 text-sm text-muted-foreground/50"
                    >
                        {{ link.label }}
                    </span>
                </template>
            </div>
        </div>
    </div>
</template>
