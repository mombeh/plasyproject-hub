<script setup lang="ts">
import ArticleContent from '@/components/ArticleContent.vue';
import PublicNavigation from '@/components/PublicNavigation.vue';
import { Head, Link } from '@inertiajs/vue3';
import type { JSONContent } from '@tiptap/core';

interface Article {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    cover_image: string | null;
    category: string | null;
    content: JSONContent;
    published_at: string | null;
    author: { id: number; name: string } | null;
}

defineProps<{ article: Article }>();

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
    <Head :title="article.title" />

    <PublicNavigation />

    <main>
        <article>
            <header class="px-6 pb-12 pt-16 sm:pt-24">
                <div class="mx-auto max-w-4xl">
                    <Link
                        href="/blog"
                        class="mb-8 inline-flex items-center gap-2 text-sm font-medium text-muted-foreground transition hover:text-primary"
                    >
                        ← Back to blog
                    </Link>

                    <div class="mb-5 flex flex-wrap items-center gap-3 text-sm">
                        <span
                            v-if="article.category"
                            class="rounded-full bg-primary/10 px-3 py-1 font-medium text-primary"
                        >
                            {{ article.category }}
                        </span>

                        <span class="text-muted-foreground">
                            {{ formatDate(article.published_at) }}
                        </span>

                        <span
                            v-if="article.author"
                            class="text-muted-foreground"
                        >
                            By {{ article.author.name }}
                        </span>
                    </div>

                    <h1
                        class="text-3xl font-bold leading-tight tracking-tight text-foreground sm:text-4xl lg:text-5xl"
                    >
                        {{ article.title }}
                    </h1>

                    <p
                        v-if="article.excerpt"
                        class="mt-6 text-lg leading-8 text-muted-foreground"
                    >
                        {{ article.excerpt }}
                    </p>
                </div>
            </header>

            <div
                v-if="article.cover_image"
                class="px-6 pb-12"
            >
                <img
                    :src="article.cover_image"
                    :alt="article.title"
                    class="mx-auto max-h-[560px] w-full max-w-6xl rounded-2xl object-cover"
                />
            </div>

            <section class="px-6 pb-20">
                <div class="mx-auto max-w-3xl">
                    <ArticleContent :content="article.content" />
                </div>
            </section>
        </article>

        <section class="border-t border-sidebar-border bg-muted/30 px-6 py-12">
            <div class="mx-auto max-w-4xl text-center">
                <h2 class="text-2xl font-semibold text-foreground">
                    Explore more articles
                </h2>

                <p class="mt-3 text-muted-foreground">
                    Discover more ideas, insights and perspectives.
                </p>

                <Link
                    href="/blog"
                    class="mt-6 inline-flex rounded-lg bg-primary px-6 py-3 text-sm font-semibold text-primary-foreground transition hover:opacity-90"
                >
                    Browse all articles
                </Link>
            </div>
        </section>
    </main>
</template>
