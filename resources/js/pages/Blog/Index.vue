<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import PublicNavigation from '@/components/PublicNavigation.vue';

interface Article {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    cover_image: string | null;
    category: string | null;
    published_at: string | null;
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

defineProps<{
    articles: ArticlePagination;
}>();

function formatDate(date: string | null): string {
    if (!date) return '';

    return new Date(date).toLocaleDateString(undefined, {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
}
</script>

<template>
    <Head title="Blog" />

    <PublicNavigation />

    <main>
        <section
            class="border-b border-sidebar-border bg-muted/30 px-6 py-20 sm:py-28"
        >
            <div class="mx-auto max-w-5xl text-center">
                <p
                    class="mb-4 text-sm font-semibold tracking-[0.2em] text-primary uppercase"
                >
                    Insights & Perspectives
                </p>

                <h1
                    class="text-4xl font-bold tracking-tight text-foreground sm:text-5xl lg:text-6xl"
                >
                    The Blog
                </h1>

                <p
                    class="mx-auto mt-6 max-w-2xl text-base leading-8 text-muted-foreground sm:text-lg"
                >
                    Ideas, experiences, knowledge and perspectives on
                    technology, professional growth, innovation and more.
                </p>
            </div>
        </section>

        <section class="px-6 py-16 sm:py-20">
            <div class="mx-auto max-w-7xl">
                <div
                    v-if="articles.data.length === 0"
                    class="py-20 text-center"
                >
                    <h2 class="text-2xl font-semibold text-foreground">
                        No articles published yet
                    </h2>
                    <p class="mt-3 text-muted-foreground">
                        Check back soon for new articles and insights.
                    </p>
                </div>

                <div v-else class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-for="article in articles.data"
                        :key="article.id"
                        class="group flex flex-col overflow-hidden rounded-2xl border border-sidebar-border bg-card transition duration-300 hover:-translate-y-1 hover:shadow-lg"
                    >
                        <Link :href="`/blog/${article.slug}`">
                            <div
                                class="aspect-[16/10] overflow-hidden bg-muted"
                            >
                                <img
                                    v-if="article.cover_image"
                                    :src="article.cover_image"
                                    :alt="article.title"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    loading="lazy"
                                />
                                <div
                                    v-else
                                    class="flex h-full items-center justify-center text-muted-foreground"
                                >
                                    Article
                                </div>
                            </div>
                        </Link>

                        <div class="flex flex-1 flex-col p-6">
                            <div
                                class="mb-4 flex flex-wrap items-center gap-3 text-xs"
                            >
                                <span
                                    v-if="article.category"
                                    class="rounded-full bg-primary/10 px-3 py-1 font-medium text-primary"
                                >
                                    {{ article.category }}
                                </span>

                                <span class="text-muted-foreground">
                                    {{ formatDate(article.published_at) }}
                                </span>
                            </div>

                            <Link :href="`/blog/${article.slug}`">
                                <h2
                                    class="text-xl leading-snug font-semibold text-foreground transition group-hover:text-primary"
                                >
                                    {{ article.title }}
                                </h2>
                            </Link>

                            <p
                                v-if="article.excerpt"
                                class="mt-3 line-clamp-3 text-sm leading-7 text-muted-foreground"
                            >
                                {{ article.excerpt }}
                            </p>

                            <div
                                class="mt-auto flex items-center justify-between pt-6"
                            >
                                <span class="text-xs text-muted-foreground">
                                    {{ article.author?.name || 'Author' }}
                                </span>

                                <Link
                                    :href="`/blog/${article.slug}`"
                                    class="text-sm font-semibold text-primary transition hover:opacity-70"
                                >
                                    Read article →
                                </Link>
                            </div>
                        </div>
                    </article>
                </div>

                <div
                    v-if="articles.last_page > 1"
                    class="mt-12 flex flex-wrap justify-center gap-2"
                >
                    <template
                        v-for="(link, index) in articles.links"
                        :key="index"
                    >
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            preserve-scroll
                            class="rounded-lg border px-4 py-2 text-sm transition"
                            :class="
                                link.active
                                    ? 'border-primary bg-primary text-primary-foreground'
                                    : 'border-sidebar-border text-foreground hover:bg-muted'
                            "
                            v-html="link.label"
                        />
                        <span
                            v-else
                            class="rounded-lg border border-sidebar-border px-4 py-2 text-sm text-muted-foreground opacity-50"
                            v-html="link.label"
                        />
                    </template>
                </div>
            </div>
        </section>
    </main>
</template>
