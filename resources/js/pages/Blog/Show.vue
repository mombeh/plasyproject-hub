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
                <header class="px-6 pt-12 pb-12 lg:px-10 lg:pt-20 lg:pb-16">
                    <div class="mx-auto max-w-4xl">
                        <Link
                            href="/blog"
                            class="mb-10 inline-flex items-center gap-2 text-sm font-semibold text-[#17233B]/60 transition hover:text-[#B18A45]"
                        >
                            <span aria-hidden="true">←</span>
                            Back to all articles
                        </Link>

                        <div
                            class="mb-6 flex flex-wrap items-center gap-3 text-xs"
                        >
                            <span
                                v-if="article.category"
                                class="rounded-full bg-[#F4F0E7] px-4 py-2 text-xs font-semibold text-[#8B6B32]"
                            >
                                {{ article.category }}
                            </span>

                            <span class="text-[#17233B]/60">
                                {{ formatDate(article.published_at) }}
                            </span>

                            <span
                                v-if="article.author"
                                class="text-[#17233B]/60"
                            >
                                By {{ article.author.name }}
                            </span>
                        </div>

                        <div
                            class="mb-7 h-1 w-14 rounded-full bg-[#B18A45]"
                        ></div>

                        <h1
                            class="text-4xl leading-tight font-bold md:text-6xl"
                        >
                            {{ article.title }}
                        </h1>

                        <p
                            v-if="article.excerpt"
                            class="mt-7 max-w-3xl text-lg leading-8 text-[#17233B]/70"
                        >
                            {{ article.excerpt }}
                        </p>
                    </div>
                </header>

                <!-- Cover image -->
                <div
                    v-if="article.cover_image"
                    class="px-6 pb-12 lg:px-10 lg:pb-16"
                >
                    <img
                        :src="article.cover_image"
                        :alt="article.title"
                        class="mx-auto max-h-[620px] w-full max-w-6xl rounded-2xl object-cover shadow-lg"
                    />
                </div>

                <!-- Article body -->
                <section class="px-6 pb-20 lg:px-10 lg:pb-28">
                    <div class="mx-auto max-w-3xl">
                        <div class="mb-10 border-b border-[#17233B]/10 pb-6">
                            <p
                                class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                            >
                                PlasyProject Hub · Insights
                            </p>
                        </div>

                        <ArticleContent :content="article.content" />
                    </div>
                </section>
            </article>

            <!-- More articles -->
            <section class="bg-[#F0EDE5] px-6 py-20 text-center lg:px-10">
                <div class="mx-auto max-w-4xl">
                    <p
                        class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                    >
                        Keep exploring
                    </p>

                    <h2 class="mt-4 text-3xl font-bold md:text-4xl">
                        More ideas. More perspectives.
                    </h2>

                    <p
                        class="mx-auto mt-5 max-w-2xl leading-8 text-[#17233B]/70"
                    >
                        Discover more articles, experiences and insights from
                        PlasyProject Hub.
                    </p>

                    <Link
                        href="/blog"
                        class="mt-8 inline-flex items-center gap-2 rounded-full bg-[#17233B] px-8 py-4 font-semibold text-white transition hover:bg-[#B18A45]"
                    >
                        Explore all articles
                        <span aria-hidden="true">→</span>
                    </Link>
                </div>
            </section>
        </main>

        <footer class="bg-[#17233B] px-6 py-8 text-white/70 lg:px-10">
            <div
                class="mx-auto flex max-w-7xl flex-col justify-between gap-4 text-sm md:flex-row"
            >
                <p>
                    © {{ new Date().getFullYear() }} PlasyProject Hub. All
                    rights reserved.
                </p>
                <p>
                    Structured Operations. Clear Delivery. Measurable Results.
                </p>
            </div>
        </footer>
    </div>
</template>
