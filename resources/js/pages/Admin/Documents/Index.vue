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
    Award,
    FileText,
} from '@lucide/vue';

interface ProfessionalDocument {
    id: number;
    title: string;
    slug: string;
    description: string | null;
    document_type: string;
    file_path: string | null;
    original_filename: string | null;
    file_type: string | null;
    file_size: number | null;
    is_primary_cv: boolean;
    is_featured: boolean;
    sort_order: number;
    status: 'draft' | 'published';
    published_at: string | null;
    author: { id: number; name: string } | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface DocumentPagination {
    data: ProfessionalDocument[];
    current_page: number;
    last_page: number;
    total: number;
    links: PaginationLink[];
}

const props = defineProps<{
    documents: DocumentPagination;
    flash?: {
        success?: string | null;
    };
}>();

const documentTypes = {
    cv: 'Professional CV',
    profile: 'Professional Profile',
    portfolio_overview: 'Portfolio Overview',
    project_documentation: 'Project Documentation',
    case_study: 'Case Study Document',
    other: 'Other Professional Document',
};

const { confirm, setLoading, state } = useConfirm();

function formatFileSize(bytes: number | null): string {
    if (!bytes) return '—';

    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;

    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
}

function getTypeIcon(type: string): object {
    const icons: Record<string, object> = {
        cv: Award,
        profile: FileText,
        portfolio_overview: FileText,
        project_documentation: FileText,
        case_study: FileText,
        other: FileText,
    };
    return icons[type] || FileText;
}

async function deleteDocument(document: ProfessionalDocument): Promise<void> {
    const ok = await confirm({
        title: `Delete ${document.title}?`,
        description: `This action will permanently delete this document. This operation cannot be undone.`,
        confirmLabel: 'Delete document',
        destructive: true,
    })

    if (!ok) {
        return
    }

    setLoading(true)
    router.delete(`/dashboard/documents/${document.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            setLoading(false)
            state.open = false
            toast.success('Document deleted successfully.')
        },
        onError: () => {
            setLoading(false)
            state.open = false
            toast.error('Unable to delete this document. Please try again.')
        },
    })
}

function publishDocument(document: ProfessionalDocument): void {
    router.post(
        `/dashboard/documents/${document.id}/publish`,
        {},
        { preserveScroll: true },
    );
}

function unpublishDocument(document: ProfessionalDocument): void {
    router.post(
        `/dashboard/documents/${document.id}/unpublish`,
        {},
        { preserveScroll: true },
    );
}

async function setPrimaryCv(document: ProfessionalDocument): Promise<void> {
    const ok = await confirm({
        title: `Set "${document.title}" as the primary CV?`,
        description: `This will remove primary status from any other CV.`,
        confirmLabel: 'Set as primary',
        destructive: false,
    })

    if (!ok) {
        return
    }

    setLoading(true)
    router.post(
        `/dashboard/documents/${document.id}/primary-cv`,
        {},
        {
            preserveScroll: true,
            onSuccess: () => {
                setLoading(false)
                state.open = false
                toast.success('Primary CV updated successfully.')
            },
            onError: () => {
                setLoading(false)
                state.open = false
                toast.error('Unable to update the primary CV. Please try again.')
            },
        },
    )
}
</script>

<template>
    <Head title="Professional Documents" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div>
            <Link
                href="/dashboard"
                class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Back to dashboard
            </Link>

            <div
                class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
            >
                <div>
                    <h1
                        class="text-2xl font-bold tracking-tight text-foreground"
                    >
                        Professional Documents
                    </h1>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Manage CVs, portfolio documents, case studies, and other
                        professional documents.
                    </p>
                </div>

                <Link
                    href="/dashboard/documents/create"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90"
                >
                    <Plus class="size-4" />
                    Add document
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
                <table class="w-full min-w-[800px] text-left text-sm">
                    <thead class="border-b border-sidebar-border bg-muted/40">
                        <tr>
                            <th class="px-5 py-3 font-medium">Title</th>
                            <th class="px-5 py-3 font-medium">Type</th>
                            <th class="px-5 py-3 font-medium">File</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 font-medium">CV</th>
                            <th class="px-5 py-3 text-right font-medium">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="document in documents.data"
                            :key="document.id"
                            class="border-b border-sidebar-border last:border-0"
                        >
                            <td class="px-5 py-4">
                                <p class="font-medium text-foreground">
                                    {{ document.title }}
                                </p>
                                <p
                                    v-if="document.description"
                                    class="mt-0.5 max-w-sm truncate text-xs text-muted-foreground"
                                >
                                    {{ document.description }}
                                </p>
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full bg-muted px-2.5 py-1 text-xs font-medium text-muted-foreground"
                                >
                                    <component
                                        :is="
                                            getTypeIcon(document.document_type)
                                        "
                                        class="size-3"
                                    />
                                    {{
                                        documentTypes[
                                            document.document_type as keyof typeof documentTypes
                                        ] || document.document_type
                                    }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-muted-foreground">
                                {{ document.original_filename || 'File' }}
                                · {{ formatFileSize(document.file_size) }}
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="
                                        document.status === 'published'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-yellow-100 text-yellow-700'
                                    "
                                >
                                    {{
                                        document.status === 'published'
                                            ? 'Published'
                                            : 'Draft'
                                    }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span
                                    v-if="document.is_primary_cv"
                                    class="inline-flex items-center justify-center gap-1.5 rounded-full bg-[#D6B77A]/20 px-2.5 py-1 text-xs font-medium text-[#B58A45]"
                                >
                                    <Award class="size-3" />
                                    Primary CV
                                </span>
                                <span
                                    v-else
                                    class="text-xs text-muted-foreground"
                                    >—</span
                                >
                            </td>
                            <td class="px-5 py-4">
                                <div
                                    class="flex items-center justify-end gap-3"
                                >
                                    <a
                                        v-if="document.status === 'published'"
                                        :href="`/documents/${document.id}/download`"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-muted-foreground transition hover:text-foreground"
                                        title="Open/download document"
                                    >
                                        <Download class="size-4" />
                                    </a>
                                    <button
                                        v-if="document.document_type === 'cv'"
                                        type="button"
                                        @click="setPrimaryCv(document)"
                                        class="text-muted-foreground transition hover:text-[#B58A45]"
                                        title="Set as primary CV"
                                    >
                                        <Award class="size-4" />
                                    </button>
                                    <button
                                        v-if="document.status === 'draft'"
                                        type="button"
                                        @click="publishDocument(document)"
                                        class="text-muted-foreground transition hover:text-primary"
                                        title="Publish document"
                                    >
                                        <Send class="size-4" />
                                    </button>
                                    <button
                                        v-else
                                        type="button"
                                        @click="unpublishDocument(document)"
                                        class="text-muted-foreground transition hover:text-foreground"
                                        title="Unpublish document"
                                    >
                                        <EyeOff class="size-4" />
                                    </button>
                                    <Link
                                        :href="`/dashboard/documents/${document.id}/edit`"
                                        class="text-muted-foreground transition hover:text-primary"
                                        title="Edit document"
                                    >
                                        <Pencil class="size-4" />
                                    </Link>
                                    <button
                                        type="button"
                                        @click="deleteDocument(document)"
                                        class="text-muted-foreground transition hover:text-destructive"
                                        title="Delete document"
                                    >
                                        <Trash2 class="size-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="documents.data.length === 0">
                            <td
                                colspan="6"
                                class="px-5 py-12 text-center text-muted-foreground"
                            >
                                No professional documents yet. Add your first
                                document.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                v-if="documents.last_page > 1"
                class="flex flex-wrap items-center gap-2 border-t border-sidebar-border px-5 py-4"
            >
                <template v-for="link in documents.links" :key="link.label">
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
