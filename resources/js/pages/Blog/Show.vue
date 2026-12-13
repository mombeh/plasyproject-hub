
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

    <div class="min-h-screen bg-[#FAF9F6] text-[#17233B]">
        <PublicNavigation />

        <main>
            <article>
                <!-- Article heading -->
                <header class="px-5 pb-12 pt-12 sm:px-8 sm:pb-16 sm:pt-20">
                    <div class="mx-auto max-w-4xl">
                        <Link
                            href="/blog"
                            class="mb-10 inline-flex items-center gap-2 text-sm font-semibold text-[#697386] transition hover:text-[#B18A45]"
                        >
                            <span aria-hidden="true">←</span>
                            Back to all articles
                        </Link>

                        <div class="mb-6 flex flex-wrap items-center gap-3 text-xs">
                            <span
                                v-if="article.category"
                                class="rounded-full bg-[#B18A45]/10 px-4 py-2 font-bold uppercase tracking-wider text-[#9A7133]"
                            >
                                {{ article.category }}
                            </span>

                            <span class="text-[#697386]">
                                {{ formatDate(article.published_at) }}
                            </span>

                            <span
                                v-if="article.author"
                                class="text-[#697386]"
                            >
                                By {{ article.author.name }}
                            </span>
                        </div>

                        <div class="mb-7 h-1 w-14 rounded-full bg-[#B18A45]"></div>

                        <h1 class="text-3xl font-bold leading-tight tracking-tight text-[#17233B] sm:text-5xl lg:text-6xl">
                            {{ article.title }}
                        </h1>

                        <p
                            v-if="article.excerpt"
                            class="mt-7 max-w-3xl text-base leading-8 text-[#697386] sm:text-xl"
                        >
                            {{ article.excerpt }}
                        </p>
                    </div>
                </header>

                <!-- Cover image -->
                <div
                    v-if="article.cover_image"
                    class="px-5 pb-12 sm:px-8 sm:pb-16"
                >
                    <img
                        :src="article.cover_image"
                        :alt="article.title"
                        class="mx-auto max-h-[620px] w-full max-w-6xl rounded-2xl object-cover shadow-lg"
                    />
                </div>

                <!-- Article body -->
                <section class="px-5 pb-20 sm:px-8 sm:pb-28">
                    <div class="mx-auto max-w-3xl">
                        <div class="mb-10 border-b border-[#17233B]/10 pb-6">
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#B18A45]">
                                PlasyProject Hub · Insights
                            </p>
                        </div>

                        <ArticleContent :content="article.content" />
                    </div>
                </section>
            </article>

            <!-- More articles -->
            <section class="border-t border-white/10 bg-[#17233B] px-5 py-16 text-center sm:px-8 sm:py-20">
                <div class="mx-auto max-w-2xl">
                    <p class="mb-4 text-xs font-bold uppercase tracking-[0.25em] text-[#D6B875]">
                        Keep exploring
                    </p>

                    <h2 class="text-3xl font-bold text-white sm:text-4xl">
                        More ideas. More perspectives.
                    </h2>

                    <p class="mt-5 text-sm leading-7 text-white/70 sm:text-base">
                        Discover more articles, experiences and insights from PlasyProject Hub.
                    </p>

                    <Link
                        href="/blog"
                        class="mt-8 inline-flex items-center gap-2 rounded-full bg-[#B18A45] px-7 py-3.5 text-sm font-bold text-white transition hover:bg-[#C49A51]"
                    >
                        Explore all articles
                        <span aria-hidden="true">→</span>
                    </Link>
                </div>
            </section>
        </main>

        <footer class="bg-white px-6 py-8">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 text-center sm:flex-row sm:text-left">
                <p class="text-sm font-bold text-[#17233B]">
                    Plasy<span class="text-[#B18A45]">Project</span> Hub
                </p>

                <p class="text-xs text-[#697386]">
                    Ideas, learning and growth.
                </p>
            </div>
        </footer>
    </div>
</template>
