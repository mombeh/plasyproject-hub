<script setup lang="ts">
import PublicNavigation from "@/components/PublicNavigation.vue";
import { Head, Link } from "@inertiajs/vue3";

interface Project {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    description: string | null;
    featured_image: string | null;
    featured_image_url: string | null;
    category: string | null;
    technologies: string[] | null;
    problem: string | null;
    approach: string | null;
    results: string | null;
    is_featured: boolean;
    published_at: string | null;
}

defineProps<{
    projects: Project[];
}>();
</script>

<template>
    <Head title="Projects & Portfolio | PlasyProject Hub" />

    <div class="min-h-screen bg-[#FAF9F6] text-[#17233B]">
        <!-- Navigation -->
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
                        Projects & Portfolio
                    </p>

                    <h1
                        class="max-w-4xl text-4xl leading-tight font-bold md:text-6xl"
                    >
                        Turning plans into
                        <span class="text-[#D8B978]">organized action.</span>
                    </h1>

                    <p class="mt-7 max-w-2xl text-lg leading-8 text-white/75">
                        A selection of project management, operational
                        coordination, documentation, and event-planning work.
                    </p>

                    <a
                        href="#projects"
                        class="mt-9 inline-flex rounded-full bg-[#D8B978] px-7 py-4 font-semibold text-[#17233B] transition hover:bg-white"
                    >
                        Explore Projects
                    </a>
                </div>
            </section>

            <!-- Introduction -->
            <section class="px-6 py-20 lg:px-10">
                <div
                    class="mx-auto grid max-w-7xl gap-10 md:grid-cols-2 md:items-center"
                >
                    <div>
                        <p
                            class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                        >
                            Proof of Work
                        </p>
                        <h2
                            class="mt-4 text-3xl leading-tight font-bold md:text-4xl"
                        >
                            Practical work. Structured delivery.
                        </h2>
                    </div>

                    <p class="text-base leading-8 text-[#17233B]/70">
                        These case studies highlight different areas of
                        professional experience, from task coordination and
                        operational documentation to event planning and client
                        follow-up. Each project is presented through its
                        context, the work undertaken, and its contribution.
                    </p>
                </div>
            </section>

            <!-- Projects -->
            <section id="projects" class="px-6 pb-24 lg:px-10">
                <div class="mx-auto max-w-7xl">
                    <div class="mb-12">
                        <p
                            class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                        >
                            Selected Case Studies
                        </p>
                        <h2 class="mt-3 text-3xl font-bold md:text-4xl">
                            Projects & Experience
                        </h2>
                    </div>

                    <div
                        v-if="projects.length === 0"
                        class="rounded-2xl border border-[#17233B]/10 bg-white px-6 py-20 text-center"
                    >
                        <div
                            class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#F4F0E7] text-2xl text-[#B18A45]"
                        >
                            ✦
                        </div>

                        <h3 class="mt-6 text-2xl font-bold">
                            Portfolio projects are coming soon.
                        </h3>

                        <p
                            class="mx-auto mt-4 max-w-md leading-7 text-[#17233B]/70"
                        >
                            There are no published projects yet. Please check
                            back soon for case studies from PlasyProject Hub.
                        </p>

                        <Link
                            href="/"
                            class="mt-8 inline-flex rounded-full bg-[#17233B] px-8 py-4 font-semibold text-white transition hover:bg-[#B18A45]"
                        >
                            Back to Home
                        </Link>
                    </div>

                    <div v-else class="grid gap-7 lg:grid-cols-2">
                        <article
                            v-for="(project, index) in projects"
                            :key="project.id"
                            class="flex flex-col rounded-2xl border border-[#17233B]/10 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg md:p-9"
                        >
                            <div
                                v-if="project.featured_image_url"
                                class="mb-7 aspect-[16/10] overflow-hidden rounded-xl bg-[#F0EDE5]"
                            >
                                <img
                                    :src="project.featured_image_url"
                                    :alt="project.title"
                                    class="h-full w-full object-cover"
                                    loading="lazy"
                                />
                            </div>

                            <div
                                class="flex items-center justify-between gap-3"
                            >
                                <span
                                    class="text-3xl font-bold text-[#B18A45]/60"
                                >
                                    {{ String(index + 1).padStart(2, "0") }}
                                </span>
                                <div class="flex flex-wrap items-center gap-2">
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
                                </div>
                            </div>

                            <Link :href="`/portfolio/${project.slug}`">
                                <h3
                                    class="mt-7 text-2xl leading-snug font-bold transition hover:text-[#B18A45]"
                                >
                                    {{ project.title }}
                                </h3>
                            </Link>

                            <div
                                v-if="
                                    project.problem ||
                                    project.approach ||
                                    project.results
                                "
                                class="mt-8 space-y-6"
                            >
                                <div v-if="project.problem">
                                    <h4
                                        class="text-xs font-bold tracking-[0.18em] text-[#B18A45] uppercase"
                                    >
                                        Context
                                    </h4>
                                    <p class="mt-2 leading-7 text-[#17233B]/70">
                                        {{ project.problem }}
                                    </p>
                                </div>

                                <div v-if="project.approach">
                                    <h4
                                        class="text-xs font-bold tracking-[0.18em] text-[#B18A45] uppercase"
                                    >
                                        Action
                                    </h4>
                                    <p class="mt-2 leading-7 text-[#17233B]/70">
                                        {{ project.approach }}
                                    </p>
                                </div>

                                <div v-if="project.results">
                                    <h4
                                        class="text-xs font-bold tracking-[0.18em] text-[#B18A45] uppercase"
                                    >
                                        Contribution
                                    </h4>
                                    <p class="mt-2 leading-7 text-[#17233B]/70">
                                        {{ project.results }}
                                    </p>
                                </div>
                            </div>

                            <p
                                v-else-if="
                                    project.excerpt || project.description
                                "
                                class="mt-8 line-clamp-4 leading-7 text-[#17233B]/70"
                            >
                                {{ project.excerpt ?? project.description }}
                            </p>

                            <div class="mt-auto">
                                <div
                                    class="mt-8 flex flex-wrap items-center gap-2 border-t border-[#17233B]/10 pt-7"
                                >
                                    <span
                                        v-for="technology in project.technologies ??
                                        []"
                                        :key="technology"
                                        class="rounded-full border border-[#17233B]/10 px-3 py-2 text-xs font-medium text-[#17233B]/70"
                                    >
                                        {{ technology }}
                                    </span>
                                    <Link
                                        :href="`/portfolio/${project.slug}`"
                                        class="ml-auto inline-flex items-center gap-2 text-sm font-bold text-[#B18A45] transition hover:gap-3"
                                    >
                                        View case study
                                        <span aria-hidden="true">→</span>
                                    </Link>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <!-- CTA -->
            <section class="bg-[#F0EDE5] px-6 py-20 lg:px-10">
                <div class="mx-auto max-w-4xl text-center">
                    <p
                        class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                    >
                        Let's Connect
                    </p>

                    <h2 class="mt-4 text-3xl font-bold md:text-4xl">
                        Have a project that needs structure and direction?
                    </h2>

                    <p
                        class="mx-auto mt-5 max-w-2xl leading-8 text-[#17233B]/70"
                    >
                        Let's discuss how organized planning, coordination, and
                        practical workflows can support your goals.
                    </p>

                    <a
                        href="/contact"
                        class="mt-8 inline-flex rounded-full bg-[#17233B] px-8 py-4 font-semibold text-white transition hover:bg-[#B18A45]"
                    >
                        Get in Touch
                    </a>
                </div>
            </section>
        </main>

        <!-- Footer -->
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
