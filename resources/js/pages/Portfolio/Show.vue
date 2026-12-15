<script setup lang="ts">
import PublicNavigation from '@/components/PublicNavigation.vue';
import { Head, Link } from '@inertiajs/vue3';

interface Project {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    description: string | null;
    featured_image: string | null;
    featured_image_url: string | null;
    gallery: string[] | null;
    category: string | null;
    technologies: string[] | null;
    problem: string | null;
    objectives: string | null;
    approach: string | null;
    responsibilities: string | null;
    results: string | null;
    lessons_learned: string | null;
    live_url: string | null;
    github_url: string | null;
    external_url: string | null;
    is_featured: boolean;
    published_at: string | null;
}

const props = withDefaults(
    defineProps<{
        project: Project;
        preview?: boolean;
    }>(),
    {
        preview: false,
    },
);

const metaDescription = (
    props.project.excerpt ??
    props.project.description ??
    props.project.title
).slice(0, 160);

function imageUrl(path: string): string {
    return path.startsWith('http://') || path.startsWith('https://')
        ? path
        : `/storage/${path}`;
}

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
    <Head :title="`${project.title} | PlasyProject Hub`">
        <meta name="description" :content="metaDescription" />
    </Head>

    <div class="min-h-screen bg-[#FAF9F6] text-[#17233B]">
        <PublicNavigation />

        <div
            v-if="preview"
            class="bg-[#17233B] px-6 py-3 text-center text-sm font-semibold text-white lg:px-10"
        >
            Admin preview — this project is not published publicly yet.
            <Link
                href="/dashboard/portfolio"
                class="ml-2 text-[#D8B978] underline underline-offset-4 transition hover:text-white"
            >
                Back to project management
            </Link>
        </div>

        <main>
            <article>
                <!-- Project heading -->
                <header class="px-6 pt-12 pb-12 lg:px-10 lg:pt-20 lg:pb-16">
                    <div class="mx-auto max-w-4xl">
                        <Link
                            href="/portfolio"
                            class="mb-10 inline-flex items-center gap-2 text-sm font-semibold text-[#17233B]/60 transition hover:text-[#B18A45]"
                        >
                            <span aria-hidden="true">←</span>
                            Back to all projects
                        </Link>

                        <div
                            class="mb-6 flex flex-wrap items-center gap-3 text-xs"
                        >
                            <span
                                v-if="project.is_featured"
                                class="rounded-full bg-[#17233B] px-4 py-2 text-xs font-semibold text-white"
                            >
                                Featured
                            </span>
                            <span
                                v-if="project.category"
                                class="rounded-full bg-[#F4F0E7] px-4 py-2 text-xs font-semibold text-[#8B6B32]"
                            >
                                {{ project.category }}
                            </span>
                            <span class="text-[#17233B]/60">
                                {{ formatDate(project.published_at) }}
                            </span>
                        </div>

                        <div
                            class="mb-7 h-1 w-14 rounded-full bg-[#B18A45]"
                        ></div>

                        <h1
                            class="text-4xl leading-tight font-bold md:text-6xl"
                        >
                            {{ project.title }}
                        </h1>

                        <p
                            v-if="project.excerpt || project.description"
                            class="mt-7 max-w-3xl text-lg leading-8 whitespace-pre-line text-[#17233B]/70"
                        >
                            {{ project.excerpt ?? project.description }}
                        </p>
                    </div>
                </header>

                <!-- Featured image -->
                <div
                    v-if="project.featured_image_url"
                    class="px-6 pb-12 lg:px-10 lg:pb-16"
                >
                    <img
                        :src="project.featured_image_url"
                        :alt="project.title"
                        class="mx-auto max-h-[620px] w-full max-w-6xl rounded-2xl object-cover shadow-lg"
                    />
                </div>

                <!-- Case study body -->
                <section class="px-6 pb-20 lg:px-10 lg:pb-28">
                    <div class="mx-auto max-w-3xl">
                        <div class="mb-10 border-b border-[#17233B]/10 pb-6">
                            <p
                                class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                            >
                                PlasyProject Hub · Case Study
                            </p>
                        </div>

                        <div class="space-y-14">
                            <div v-if="project.excerpt && project.description">
                                <h2 class="text-2xl font-bold md:text-3xl">
                                    Project overview
                                </h2>
                                <p
                                    class="mt-4 leading-8 whitespace-pre-line text-[#17233B]/70"
                                >
                                    {{ project.description }}
                                </p>
                            </div>

                            <div v-if="project.problem">
                                <h2 class="text-2xl font-bold md:text-3xl">
                                    Problem or challenge
                                </h2>
                                <p
                                    class="mt-4 leading-8 whitespace-pre-line text-[#17233B]/70"
                                >
                                    {{ project.problem }}
                                </p>
                            </div>

                            <div v-if="project.objectives">
                                <h2 class="text-2xl font-bold md:text-3xl">
                                    Objectives
                                </h2>
                                <p
                                    class="mt-4 leading-8 whitespace-pre-line text-[#17233B]/70"
                                >
                                    {{ project.objectives }}
                                </p>
                            </div>

                            <div v-if="project.approach">
                                <h2 class="text-2xl font-bold md:text-3xl">
                                    Approach and implementation
                                </h2>
                                <p
                                    class="mt-4 leading-8 whitespace-pre-line text-[#17233B]/70"
                                >
                                    {{ project.approach }}
                                </p>
                            </div>

                            <div v-if="project.responsibilities">
                                <h2 class="text-2xl font-bold md:text-3xl">
                                    My role and responsibilities
                                </h2>
                                <p
                                    class="mt-4 leading-8 whitespace-pre-line text-[#17233B]/70"
                                >
                                    {{ project.responsibilities }}
                                </p>
                            </div>

                            <div
                                v-if="
                                    project.technologies &&
                                    project.technologies.length
                                "
                            >
                                <h2 class="text-2xl font-bold md:text-3xl">
                                    Technologies and tools
                                </h2>
                                <div class="mt-5 flex flex-wrap gap-2">
                                    <span
                                        v-for="technology in project.technologies"
                                        :key="technology"
                                        class="rounded-full border border-[#17233B]/10 bg-white px-4 py-2 text-sm font-medium text-[#17233B]/70"
                                    >
                                        {{ technology }}
                                    </span>
                                </div>
                            </div>

                            <div v-if="project.results">
                                <h2 class="text-2xl font-bold md:text-3xl">
                                    Results and outcomes
                                </h2>
                                <p
                                    class="mt-4 leading-8 whitespace-pre-line text-[#17233B]/70"
                                >
                                    {{ project.results }}
                                </p>
                            </div>

                            <div v-if="project.lessons_learned">
                                <h2 class="text-2xl font-bold md:text-3xl">
                                    Lessons learned
                                </h2>
                                <p
                                    class="mt-4 leading-8 whitespace-pre-line text-[#17233B]/70"
                                >
                                    {{ project.lessons_learned }}
                                </p>
                            </div>

                            <div
                                v-if="project.gallery && project.gallery.length"
                            >
                                <h2 class="text-2xl font-bold md:text-3xl">
                                    Project images
                                </h2>
                                <div class="mt-6 grid gap-6 sm:grid-cols-2">
                                    <img
                                        v-for="image in project.gallery"
                                        :key="image"
                                        :src="imageUrl(image)"
                                        :alt="project.title"
                                        class="aspect-[16/10] w-full rounded-2xl object-cover shadow-sm"
                                        loading="lazy"
                                    />
                                </div>
                            </div>

                            <div
                                v-if="
                                    project.live_url ||
                                    project.github_url ||
                                    project.external_url
                                "
                            >
                                <h2 class="text-2xl font-bold md:text-3xl">
                                    Project links
                                </h2>
                                <div class="mt-6 flex flex-wrap gap-4">
                                    <a
                                        v-if="project.live_url"
                                        :href="project.live_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex rounded-full bg-[#17233B] px-8 py-4 font-semibold text-white transition hover:bg-[#B18A45]"
                                    >
                                        Live project
                                    </a>
                                    <a
                                        v-if="project.github_url"
                                        :href="project.github_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex rounded-full border border-[#17233B]/20 bg-white px-8 py-4 font-semibold text-[#17233B] transition hover:border-[#B18A45] hover:text-[#B18A45]"
                                    >
                                        GitHub repository
                                    </a>
                                    <a
                                        v-if="project.external_url"
                                        :href="project.external_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex rounded-full border border-[#17233B]/20 bg-white px-8 py-4 font-semibold text-[#17233B] transition hover:border-[#B18A45] hover:text-[#B18A45]"
                                    >
                                        External link
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </article>

            <!-- More projects -->
            <section class="bg-[#F0EDE5] px-6 py-20 text-center lg:px-10">
                <div class="mx-auto max-w-4xl">
                    <p
                        class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                    >
                        Selected case studies
                    </p>

                    <h2 class="mt-4 text-3xl font-bold md:text-4xl">
                        View more projects & experience.
                    </h2>

                    <p
                        class="mx-auto mt-5 max-w-2xl leading-8 text-[#17233B]/70"
                    >
                        Practical work. Structured delivery.
                    </p>

                    <Link
                        href="/portfolio"
                        class="mt-8 inline-flex items-center gap-2 rounded-full bg-[#17233B] px-8 py-4 font-semibold text-white transition hover:bg-[#B18A45]"
                    >
                        Back to Portfolio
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
