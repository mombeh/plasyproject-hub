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
    <Head title="Blog | PlasyProject Hub" />

    <div class="min-h-screen bg-[#FAF9F6] text-[#17233B]">
        <PublicNavigation />

        <main>
            <!-- Hero -->
            <section
                class="bg-[#17233B] px-6 py-24 text-white lg:px-10 lg:py-32"
            >
                <div class="mx-auto max-w-7xl">
                    <p
                        class="mb-5 text-sm font-semibold tracking-[0.25em] text-[#D8B978] uppercase"
                    >
                        Insights · Ideas · Perspectives
                    </p>

                    <h1
                        class="max-w-4xl text-4xl leading-tight font-bold md:text-6xl"
                    >
                        Thoughts that inspire.
                        <span class="text-[#D8B978]"
                            >Ideas that move us forward.</span
                        >
                    </h1>

                    <p class="mt-7 max-w-2xl text-lg leading-8 text-white/75">
                        Explore articles, experiences and practical insights on
                        technology, professional growth, innovation and more.
                    </p>

                    <a
                        href="#articles"
                        class="mt-9 inline-flex rounded-full bg-[#D8B978] px-7 py-4 font-semibold text-[#17233B] transition hover:bg-white"
                    >
                        Explore Articles
                    </a>

                    <p class="mt-5 text-sm text-white/55">
                        {{ articles.total }}
                        {{ articles.total === 1 ? 'article' : 'articles' }}
                        published
                    </p>
                </div>
            </section>

            <!-- Articles -->
            <section id="articles" class="bg-white px-6 py-20 lg:px-10">
                <div class="mx-auto max-w-7xl">
                    <div class="mb-12 max-w-2xl">
                        <p
                            class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                        >
                            The Journal
                        </p>

                        <h2 class="mt-3 text-3xl font-bold md:text-4xl">
                            Latest Articles
                        </h2>

                        <p class="mt-4 leading-7 text-[#17233B]/65">
                            Discover ideas, knowledge and stories worth sharing.
                        </p>
                    </div>

                    <div
                        v-if="articles.data.length === 0"
                        class="rounded-2xl border border-[#17233B]/10 bg-[#FAF9F6] px-6 py-20 text-center"
                    >
                        <div
                            class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#F4F0E7] text-2xl text-[#B18A45]"
                        >
                            ✦
                        </div>

                        <h3 class="mt-6 text-2xl font-bold">
                            Something worth reading is coming.
                        </h3>

                        <p
                            class="mx-auto mt-4 max-w-md leading-7 text-[#17233B]/70"
                        >
                            There are no published articles just yet. Please
                            check back soon for new stories and insights.
                        </p>

                        <Link
                            href="/"
                            class="mt-8 inline-flex rounded-full bg-[#17233B] px-8 py-4 font-semibold text-white transition hover:bg-[#B18A45]"
                        >
                            Back to Home
                        </Link>
                    </div>

                    <div
                        v-else
                        class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3"
                    >
                        <article
                            v-for="article in articles.data"
                            :key="article.id"
                            class="group flex flex-col overflow-hidden rounded-2xl border border-[#17233B]/10 bg-[#FAF9F6] shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
                        >
                            <Link
                                :href="`/blog/${article.slug}`"
                                class="block overflow-hidden"
                            >
                                <div
                                    class="aspect-[16/10] overflow-hidden bg-[#F0EDE5]"
                                >
                                    <img
                                        v-if="article.cover_image"
                                        :src="article.cover_image"
                                        :alt="article.title"
                                        class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                                        loading="lazy"
                                    />

                                    <div
                                        v-else
                                        class="flex h-full items-center justify-center text-[#B18A45]"
                                    >
                                        <span class="text-4xl font-bold"
                                            >✦</span
                                        >
                                    </div>
                                </div>
                            </Link>

                            <div class="flex flex-1 flex-col p-7">
                                <div
                                    class="flex flex-wrap items-center justify-between gap-3"
                                >
                                    <span
                                        v-if="article.category"
                                        class="rounded-full bg-[#F4F0E7] px-4 py-2 text-xs font-semibold text-[#8B6B32]"
                                    >
                                        {{ article.category }}
                                    </span>

                                    <span class="text-xs text-[#17233B]/50">{{
                                        formatDate(article.published_at)
                                    }}</span>
                                </div>

                                <Link :href="`/blog/${article.slug}`">
                                    <h3
                                        class="mt-5 text-xl leading-snug font-bold transition group-hover:text-[#B18A45]"
                                    >
                                        {{ article.title }}
                                    </h3>
                                </Link>

                                <p
                                    v-if="article.excerpt"
                                    class="mt-4 line-clamp-3 text-sm leading-7 text-[#17233B]/70"
                                >
                                    {{ article.excerpt }}
                                </p>

                                <div class="mt-auto">
                                    <div
                                        class="mt-6 flex items-center justify-between gap-3 border-t border-[#17233B]/10 pt-5"
                                    >
                                        <Link
                                            :href="`/blog/${article.slug}`"
                                            class="inline-flex items-center gap-2 text-sm font-bold text-[#B18A45] transition hover:gap-3"
                                        >
                                            Read Article
                                            <span aria-hidden="true">→</span>
                                        </Link>

                                        <span
                                            class="truncate text-xs text-[#17233B]/50"
                                        >
                                            {{
                                                article.author?.name ||
                                                'PlasyProject Hub'
                                            }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>

                    <!-- Pagination -->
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
                                class="rounded-full border px-4 py-2.5 text-sm font-medium transition"
                                :class="
                                    link.active
                                        ? 'border-[#17233B] bg-[#17233B] text-white'
                                        : 'border-[#17233B]/10 bg-white text-[#17233B]/70 hover:border-[#B18A45] hover:text-[#B18A45]'
                                "
                                v-html="link.label"
                            />
                            <span
                                v-else
                                class="rounded-full border border-[#17233B]/10 bg-white px-4 py-2.5 text-sm text-[#17233B]/40"
                                v-html="link.label"
                            />
                        </template>
                    </div>
                </div>
            </section>

            <!-- CTA -->
            <section class="bg-[#F0EDE5] px-6 py-20 lg:px-10">
                <div class="mx-auto max-w-4xl text-center">
                    <p
                        class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                    >
                        Keep Exploring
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
                        href="/contact"
                        class="mt-8 inline-flex rounded-full bg-[#17233B] px-8 py-4 font-semibold text-white transition hover:bg-[#B18A45]"
                    >
                        Get in Touch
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
