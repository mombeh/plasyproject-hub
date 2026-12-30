<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import { useConfirm } from '@/composables/useConfirm';
import { Plus, Pencil, Trash2, ExternalLink } from '@lucide/vue';

interface Article {
    id: number;
    title: string;
    slug: string;
    category: string | null;
    status: 'draft' | 'published';
    published_at: string | null;
    created_at: string;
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

interface ArticlePagination {
    data: Article[];
    current_page: number;
    last_page: number;
    total: number;
    links: PaginationLink[];
}

const props = defineProps<{
    articles: ArticlePagination;
    flash?: {
        success?: string | null;
    };
}>();

function formatDate(date: string | null): string {
    if (!date) return 'Not published';

    return new Date(date).toLocaleDateString(undefined, {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}

const { confirm, setLoading, state } = useConfirm();

async function deleteArticle(article: Article): Promise<void> {
    const ok = await confirm({
        title: `Delete ${article.title}?`,
        description: 'This action will permanently delete this article. This operation cannot be undone.',
        confirmLabel: 'Delete article',
        destructive: true,
    })

    if (!ok) {
        return
    }

    setLoading(true)
    router.delete(`/dashboard/blog/${article.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            setLoading(false)
            state.open = false
            toast.success('Article deleted successfully.')
        },
        onError: () => {
            setLoading(false)
            state.open = false
            toast.error('Unable to delete this article. Please try again.')
        },
    })
}
</script>

<template>
    <Head title="Blog Management" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-foreground">
                    Blog Management
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Create, edit, publish and manage articles.
                </p>
            </div>

            <Link
                href="/dashboard/blog/create"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90"
            >
                <Plus class="size-4" />
                Create article
            </Link>
        </div>

        <div
            v-if="flash?.success"
            class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800"
        >
            {{ flash.success }}
        </div>

        <div class="rounded-xl border border-sidebar-border bg-card">
            <div
                class="flex items-center justify-between border-b border-sidebar-border p-5"
            >
                <div>
                    <h2 class="font-semibold text-foreground">All articles</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        {{ articles.total }} articles in total
                    </p>
                </div>
            </div>

            <div
                v-if="articles.data.length === 0"
                class="px-6 py-16 text-center"
            >
                <h3 class="font-semibold text-foreground">No articles yet</h3>
                <p class="mt-2 text-sm text-muted-foreground">
                    Create your first article to get started.
                </p>
                <Link
                    href="/dashboard/blog/create"
                    class="mt-5 inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground"
                >
                    <Plus class="size-4" />
                    Create your first article
                </Link>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted/50 text-muted-foreground">
                        <tr>
                            <th class="px-5 py-3 font-medium">Article</th>
                            <th class="px-5 py-3 font-medium">Category</th>
                            <th class="px-5 py-3 font-medium">Author</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 font-medium">Date</th>
                            <th class="px-5 py-3 text-right font-medium">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-sidebar-border">
                        <tr
                            v-for="article in articles.data"
                            :key="article.id"
                            class="transition hover:bg-muted/30"
                        >
                            <td class="max-w-xs px-5 py-4">
                                <p class="truncate font-medium text-foreground">
                                    {{ article.title }}
                                </p>
                                <p
                                    class="mt-1 truncate text-xs text-muted-foreground"
                                >
                                    /blog/{{ article.slug }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-muted-foreground">
                                {{ article.category || 'Uncategorized' }}
                            </td>

                            <td class="px-5 py-4 text-muted-foreground">
                                {{ article.author?.name || 'Unknown' }}
                            </td>

                            <td class="px-5 py-4">
                                <span
                                    class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="
                                        article.status === 'published'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-yellow-100 text-yellow-700'
                                    "
                                >
                                    {{
                                        article.status === 'published'
                                            ? 'Published'
                                            : 'Draft'
                                    }}
                                </span>
                            </td>

                            <td
                                class="px-5 py-4 whitespace-nowrap text-muted-foreground"
                            >
                                {{
                                    formatDate(
                                        article.published_at ||
                                            article.created_at,
                                    )
                                }}
                            </td>

                            <td class="px-5 py-4">
                                <div
                                    class="flex items-center justify-end gap-3"
                                >
                                    <a
                                        v-if="article.status === 'published'"
                                        :href="`/blog/${article.slug}`"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-muted-foreground transition hover:text-foreground"
                                        title="View article"
                                    >
                                        <ExternalLink class="size-4" />
                                    </a>

                                    <Link
                                        :href="`/dashboard/blog/${article.id}/edit`"
                                        class="text-muted-foreground transition hover:text-primary"
                                        title="Edit article"
                                    >
                                        <Pencil class="size-4" />
                                    </Link>

                                    <button
                                        type="button"
                                        @click="deleteArticle(article)"
                                        class="text-muted-foreground transition hover:text-destructive"
                                        title="Delete article"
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
                v-if="articles.last_page > 1"
                class="flex flex-wrap items-center justify-between gap-3 border-t border-sidebar-border p-4"
            >
                <p class="text-sm text-muted-foreground">
                    Page {{ articles.current_page }} of {{ articles.last_page }}
                </p>

                <div class="flex flex-wrap gap-1">
                    <template
                        v-for="(link, index) in articles.links"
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
