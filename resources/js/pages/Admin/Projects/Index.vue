<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import { useConfirm } from '@/composables/useConfirm';
import {
    Plus,
    Pencil,
    Trash2,
    ExternalLink,
    Eye,
    EyeOff,
    Send,
    Star,
} from '@lucide/vue';

interface Project {
    id: number;
    title: string;
    slug: string;
    category: string | null;
    status: 'draft' | 'published';
    is_featured: boolean;
    published_at: string | null;
    updated_at: string;
    author: {
        id: number;
        name: string;
    } | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface ProjectPagination {
    data: Project[];
    current_page: number;
    last_page: number;
    total: number;
    links: PaginationLink[];
}

defineProps<{
    projects: ProjectPagination;
    flash?: {
        success?: string | null;
    };
}>();

function formatDate(date: string | null): string {
    if (!date) return '—';

    return new Date(date).toLocaleDateString(undefined, {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}

const { confirm, setLoading, state } = useConfirm();

async function deleteProject(project: Project): Promise<void> {
    const ok = await confirm({
        title: `Delete ${project.title}?`,
        description: 'This action will permanently delete this project. This operation cannot be undone.',
        confirmLabel: 'Delete project',
        destructive: true,
    })

    if (!ok) {
        return
    }

    setLoading(true)
    router.delete(`/dashboard/portfolio/${project.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            setLoading(false)
            state.open = false
            toast.success('Project deleted successfully.')
        },
        onError: () => {
            setLoading(false)
            state.open = false
            toast.error('Unable to delete this project. Please try again.')
        },
    })
}



function publishProject(project: Project) {
    router.post(
        `/dashboard/portfolio/${project.id}/publish`,
        {},
        {
            preserveScroll: true,
        },
    );
}

function unpublishProject(project: Project) {
    router.post(
        `/dashboard/portfolio/${project.id}/unpublish`,
        {},
        {
            preserveScroll: true,
        },
    );
}

function toggleFeatured(project: Project) {
    router.patch(
        `/dashboard/portfolio/${project.id}/featured`,
        {},
        {
            preserveScroll: true,
        },
    );
}
</script>

<template>
    <Head title="Portfolio" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-foreground">
                    Portfolio
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Create, edit, publish and manage portfolio projects.
                </p>
            </div>

            <Link
                href="/dashboard/portfolio/create"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90"
            >
                <Plus class="size-4" />
                Create project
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
                <h2 class="font-semibold text-foreground">All projects</h2>
                <p class="mt-1 text-sm text-muted-foreground">
                    {{ projects.total }} projects in total
                </p>
            </div>

            <div
                v-if="projects.data.length === 0"
                class="px-6 py-16 text-center"
            >
                <h3 class="font-semibold text-foreground">No projects yet</h3>
                <p class="mt-2 text-sm text-muted-foreground">
                    Create your first portfolio project to get started.
                </p>
                <Link
                    href="/dashboard/portfolio/create"
                    class="mt-5 inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground"
                >
                    <Plus class="size-4" />
                    Create your first project
                </Link>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted/50 text-muted-foreground">
                        <tr>
                            <th class="px-5 py-3 font-medium">Project</th>
                            <th class="px-5 py-3 font-medium">Category</th>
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
                            v-for="project in projects.data"
                            :key="project.id"
                            class="transition hover:bg-muted/30"
                        >
                            <td class="max-w-xs px-5 py-4">
                                <p class="truncate font-medium text-foreground">
                                    {{ project.title }}
                                </p>
                                <p
                                    class="mt-1 truncate text-xs text-muted-foreground"
                                >
                                    /portfolio/{{ project.slug }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-muted-foreground">
                                {{ project.category || 'Uncategorized' }}
                            </td>

                            <td class="px-5 py-4">
                                <span
                                    class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="
                                        project.status === 'published'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-yellow-100 text-yellow-700'
                                    "
                                >
                                    {{
                                        project.status === 'published'
                                            ? 'Published'
                                            : 'Draft'
                                    }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <button
                                    type="button"
                                    @click="toggleFeatured(project)"
                                    class="transition"
                                    :class="
                                        project.is_featured
                                            ? 'text-amber-500 hover:text-amber-600'
                                            : 'text-muted-foreground hover:text-amber-500'
                                    "
                                    :title="
                                        project.is_featured
                                            ? 'Unmark as featured'
                                            : 'Mark as featured'
                                    "
                                >
                                    <Star
                                        class="size-4"
                                        :fill="
                                            project.is_featured
                                                ? 'currentColor'
                                                : 'none'
                                        "
                                    />
                                </button>
                            </td>

                            <td
                                class="px-5 py-4 whitespace-nowrap text-muted-foreground"
                            >
                                {{ formatDate(project.updated_at) }}
                            </td>

                            <td class="px-5 py-4">
                                <div
                                    class="flex items-center justify-end gap-3"
                                >
                                    <Link
                                        :href="`/dashboard/portfolio/${project.id}/preview`"
                                        class="text-muted-foreground transition hover:text-foreground"
                                        title="Preview project"
                                    >
                                        <Eye class="size-4" />
                                    </Link>

                                    <a
                                        v-if="project.status === 'published'"
                                        :href="`/portfolio/${project.slug}`"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-muted-foreground transition hover:text-foreground"
                                        title="View project"
                                    >
                                        <ExternalLink class="size-4" />
                                    </a>

                                    <button
                                        v-if="project.status === 'draft'"
                                        type="button"
                                        @click="publishProject(project)"
                                        class="text-muted-foreground transition hover:text-primary"
                                        title="Publish project"
                                    >
                                        <Send class="size-4" />
                                    </button>
                                    <button
                                        v-else
                                        type="button"
                                        @click="unpublishProject(project)"
                                        class="text-muted-foreground transition hover:text-foreground"
                                        title="Unpublish project"
                                    >
                                        <EyeOff class="size-4" />
                                    </button>

                                    <Link
                                        :href="`/dashboard/portfolio/${project.id}/edit`"
                                        class="text-muted-foreground transition hover:text-primary"
                                        title="Edit project"
                                    >
                                        <Pencil class="size-4" />
                                    </Link>

                                    <button
                                        type="button"
                                        @click="deleteProject(project)"
                                        class="text-muted-foreground transition hover:text-destructive"
                                        title="Delete project"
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
                v-if="projects.last_page > 1"
                class="flex flex-wrap items-center justify-between gap-3 border-t border-sidebar-border p-4"
            >
                <p class="text-sm text-muted-foreground">
                    Page {{ projects.current_page }} of {{ projects.last_page }}
                </p>

                <div class="flex flex-wrap gap-1">
                    <template
                        v-for="(link, index) in projects.links"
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
