
<script setup lang="ts">
import { Head, Link } from "@inertiajs/vue3";
import PublicNavigation from "@/components/PublicNavigation.vue";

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
    if (!date) return "";

    return new Date(date).toLocaleDateString(undefined, {
        day: "numeric",
        month: "long",
        year: "numeric",
    });
}
</script>

<template>
    <Head title="Blog" />

    <div class="min-h-screen bg-[#FAF9F6] text-[#17233B]">
        <PublicNavigation />

        <main>
            <!-- Hero -->
            <section class="relative overflow-hidden bg-[#17233B] px-6 py-24 sm:py-32">
                <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full border border-white/10"></div>
                <div class="absolute -bottom-40 -left-20 h-96 w-96 rounded-full border border-white/10"></div>

                <div class="relative mx-auto max-w-4xl text-center">
                    <p class="mb-5 text-xs font-bold uppercase tracking-[0.3em] text-[#D6B875]">
                        Insights · Ideas · Perspectives
                    </p>

                    <h1 class="text-4xl font-bold leading-tight tracking-tight text-white sm:text-6xl">
                        Thoughts that inspire.
                        <span class="block text-[#D6B875]">Ideas that move us forward.</span>
                    </h1>

                    <p class="mx-auto mt-7 max-w-2xl text-base leading-8 text-white/75 sm:text-lg">
                        Explore articles, experiences and practical insights
                        on technology, professional growth, innovation and more.
                    </p>

                    <div class="mx-auto mt-9 h-1 w-16 rounded-full bg-[#B18A45]"></div>
                </div>
            </section>

            <!-- Articles -->
            <section class="px-5 py-16 sm:px-8 sm:py-24">
                <div class="mx-auto max-w-7xl">
                    <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                        <div>
                            <p class="mb-2 text-xs font-bold uppercase tracking-[0.22em] text-[#B18A45]">
                                The Journal
                            </p>
                            <h2 class="text-3xl font-bold tracking-tight text-[#17233B] sm:text-4xl">
                                Latest Articles
                            </h2>
                            <p class="mt-3 text-sm leading-7 text-[#596579]">
                                Discover ideas, knowledge and stories worth sharing.
                            </p>
                        </div>

                        <p class="text-sm text-[#697386]">
                            {{ articles.total }} {{ articles.total === 1 ? "article" : "articles" }}
                        </p>
                    </div>

                    <div
                        v-if="articles.data.length === 0"
                        class="rounded-3xl border border-[#17233B]/10 bg-white px-6 py-20 text-center shadow-sm"
                    >
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#B18A45]/10 text-2xl text-[#B18A45]">
                            ✦
                        </div>

                        <h3 class="mt-6 text-2xl font-bold text-[#17233B]">
                            Something worth reading is coming.
                        </h3>

                        <p class="mx-auto mt-3 max-w-md text-sm leading-7 text-[#697386]">
                            There are no published articles just yet.
                            Please check back soon for new stories and insights.
                        </p>

                        <Link
                            href="/"
                            class="mt-7 inline-flex rounded-full bg-[#17233B] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#B18A45]"
                        >
                            Back to Home
                        </Link>
                    </div>

                    <div
                        v-else
                        class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3"
                    >
                        <article
                            v-for="article in articles.data"
                            :key="article.id"
                            class="group flex flex-col overflow-hidden rounded-2xl border border-[#17233B]/10 bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl"
                        >
                            <Link
                                :href="`/blog/${article.slug}`"
                                class="block overflow-hidden"
                            >
                                <div class="relative aspect-[16/10] overflow-hidden bg-[#F0EDE5]">
                                    <img
                                        v-if="article.cover_image"
                                        :src="article.cover_image"
                                        :alt="article.title"
                                        class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                                        loading="lazy"
                                    />

                                    <div
                                        v-else
                                        class="flex h-full flex-col items-center justify-center gap-3 bg-gradient-to-br from-[#17233B] to-[#34445F] text-white"
                                    >
                                        <span class="text-4xl text-[#D6B875]">✦</span>
                                        <span class="text-xs font-semibold uppercase tracking-[0.25em] text-white/70">
                                            PlasyProject Hub
                                        </span>
                                    </div>

                                    <span
                                        v-if="article.category"
                                        class="absolute left-5 top-5 rounded-full bg-[#FAF9F6] px-4 py-2 text-[11px] font-bold uppercase tracking-wider text-[#17233B] shadow-sm"
                                    >
                                        {{ article.category }}
                                    </span>
                                </div>
                            </Link>

                            <div class="flex flex-1 flex-col p-6 sm:p-7">
                                <div class="mb-4 flex items-center gap-2 text-xs text-[#697386]">
                                    <span>{{ formatDate(article.published_at) }}</span>
                                    <span class="h-1 w-1 rounded-full bg-[#B18A45]"></span>
                                    <span>{{ article.author?.name || "PlasyProject Hub" }}</span>
                                </div>

                                <Link :href="`/blog/${article.slug}`">
                                    <h3 class="text-xl font-bold leading-snug text-[#17233B] transition group-hover:text-[#B18A45]">
                                        {{ article.title }}
                                    </h3>
                                </Link>

                                <p
                                    v-if="article.excerpt"
                                    class="mt-4 line-clamp-3 text-sm leading-7 text-[#697386]"
                                >
                                    {{ article.excerpt }}
                                </p>

                                <div class="mt-auto border-t border-[#17233B]/10 pt-5 mt-6">
                                    <Link
                                        :href="`/blog/${article.slug}`"
                                        class="inline-flex items-center gap-2 text-sm font-bold text-[#B18A45] transition hover:gap-3"
                                    >
                                        Read Article
                                        <span aria-hidden="true">→</span>
                                    </Link>
                                </div>
                            </div>
                        </article>
                    </div>

                    <!-- Pagination -->
                    <div
                        v-if="articles.last_page > 1"
                        class="mt-14 flex flex-wrap justify-center gap-2"
                    >
                        <template
                            v-for="(link, index) in articles.links"
                            :key="index"
                        >
                            <Link
                                v-if="link.url"
                                :href="link.url"
                                preserve-scroll
                                class="rounded-lg border px-4 py-2.5 text-sm font-medium transition"
                                :class="
                                    link.active
                                        ? 'border-[#17233B] bg-[#17233B] text-white'
                                        : 'border-[#17233B]/15 bg-white text-[#596579] hover:border-[#B18A45] hover:text-[#B18A45]'
                                "
                                v-html="link.label"
                            />
                            <span
                                v-else
                                class="rounded-lg border border-[#17233B]/10 bg-white px-4 py-2.5 text-sm text-[#697386]/40"
                                v-html="link.label"
                            />
                        </template>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-[#17233B]/10 bg-white px-6 py-8">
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
