
<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

const projects = [
    {
        number: '01',
        category: 'Planning & Performance Tracking',
        title: 'Weekly Master Task Tracker & Executive Dashboard System',
        context:
            'Coordinating the work of more than 10 staff members and interns requires a clear way to organize tasks and monitor progress.',
        action:
            'Developed a weekly master task-tracking and executive dashboard approach to make responsibilities and ongoing work easier to follow.',
        result:
            'A centralized view of assigned tasks and progress, supporting clearer coordination and visibility.',
        tags: ['Task Tracking', 'Coordination', 'Reporting'],
    },
    {
        number: '02',
        category: 'Operations & Process Management',
        title: 'SOPs, Center Handbook & Attendance Control Workflows',
        context:
            'Training-center operations need consistent procedures, clear guidance, and organized attendance processes.',
        action:
            'Worked on Standard Operating Procedures, a center handbook, and attendance-control workflows.',
        result:
            'Documented procedures and structured workflows to support more consistent day-to-day operations.',
        tags: ['SOPs', 'Documentation', 'Attendance'],
    },
    {
        number: '03',
        category: 'Event Planning & Coordination',
        title: 'Open Door Day & Hybrid Knowledge-Sharing Event',
        context:
            'An Open Door Day and knowledge-sharing event requires planning and coordination across activities and participants.',
        action:
            'Contributed to the planning and coordination of an Open Door Day and a hybrid knowledge-sharing event.',
        result:
            'Event planning and coordination activities organized around the knowledge-sharing objectives.',
        tags: ['Event Planning', 'Coordination', 'Communication'],
    },
    {
        number: '04',
        category: 'Telecom Operations',
        title: 'Telecom Operations, Secretariat & Client Follow-Up',
        context:
            'The work involved project management, secretariat, and sales responsibilities in a telecom business environment.',
        action:
            'Handled responsibilities across project management, secretariat activities, sales, and client follow-up at Stanlo Telecom.',
        result:
            'Supported the organization of operational and client-facing responsibilities.',
        tags: ['Operations', 'Secretariat', 'Client Follow-Up'],
    },
];
</script>

<template>
    <Head title="Projects & Portfolio | PlasyProject Hub" />

    <div class="min-h-screen bg-[#FAF9F6] text-[#17233B]">
        <!-- Navigation -->
        <header class="border-b border-[#17233B]/10 bg-[#FAF9F6]">
            <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 lg:px-10">
                <Link href="/" class="text-xl font-bold tracking-tight">
                    PlasyProject<span class="text-[#B18A45]">.</span>
                </Link>

                <div class="hidden items-center gap-8 text-sm font-medium md:flex">
                    <Link href="/" class="hover:text-[#B18A45]">Home</Link>
                    <Link href="/about" class="hover:text-[#B18A45]">About</Link>
                    <Link href="/portfolio" class="text-[#B18A45]">Portfolio</Link>
                    <a href="/#contact" class="hover:text-[#B18A45]">Contact</a>
                </div>

                <a
                    href="/#contact"
                    class="rounded-full bg-[#17233B] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#B18A45]"
                >
                    Work With Me
                </a>
            </nav>
        </header>

        <main>
            <!-- Hero -->
            <section class="bg-[#17233B] px-6 py-24 text-white lg:px-10 lg:py-32">
                <div class="mx-auto max-w-7xl">
                    <p class="mb-5 text-sm font-semibold uppercase tracking-[0.25em] text-[#D8B978]">
                        Projects & Portfolio
                    </p>

                    <h1 class="max-w-4xl text-4xl font-bold leading-tight md:text-6xl">
                        Turning plans into
                        <span class="text-[#D8B978]">organized action.</span>
                    </h1>

                    <p class="mt-7 max-w-2xl text-lg leading-8 text-white/75">
                        A selection of project management, operational coordination,
                        documentation, and event-planning work.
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
                <div class="mx-auto grid max-w-7xl gap-10 md:grid-cols-2 md:items-center">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#B18A45]">
                            Proof of Work
                        </p>
                        <h2 class="mt-4 text-3xl font-bold leading-tight md:text-4xl">
                            Practical work. Structured delivery.
                        </h2>
                    </div>

                    <p class="text-base leading-8 text-[#17233B]/70">
                        These case studies highlight different areas of professional
                        experience, from task coordination and operational documentation
                        to event planning and client follow-up. Each project is presented
                        through its context, the work undertaken, and its contribution.
                    </p>
                </div>
            </section>

            <!-- Projects -->
            <section id="projects" class="px-6 pb-24 lg:px-10">
                <div class="mx-auto max-w-7xl">
                    <div class="mb-12">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#B18A45]">
                            Selected Case Studies
                        </p>
                        <h2 class="mt-3 text-3xl font-bold md:text-4xl">
                            Projects & Experience
                        </h2>
                    </div>

                    <div class="grid gap-7 lg:grid-cols-2">
                        <article
                            v-for="project in projects"
                            :key="project.number"
                            class="flex flex-col rounded-2xl border border-[#17233B]/10 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg md:p-9"
                        >
                            <div class="flex items-center justify-between">
                                <span class="text-3xl font-bold text-[#B18A45]/60">
                                    {{ project.number }}
                                </span>
                                <span class="rounded-full bg-[#F4F0E7] px-4 py-2 text-xs font-semibold text-[#8B6B32]">
                                    {{ project.category }}
                                </span>
                            </div>

                            <h3 class="mt-7 text-2xl font-bold leading-snug">
                                {{ project.title }}
                            </h3>

                            <div class="mt-8 space-y-6">
                                <div>
                                    <h4 class="text-xs font-bold uppercase tracking-[0.18em] text-[#B18A45]">
                                        Context
                                    </h4>
                                    <p class="mt-2 leading-7 text-[#17233B]/70">
                                        {{ project.context }}
                                    </p>
                                </div>

                                <div>
                                    <h4 class="text-xs font-bold uppercase tracking-[0.18em] text-[#B18A45]">
                                        Action
                                    </h4>
                                    <p class="mt-2 leading-7 text-[#17233B]/70">
                                        {{ project.action }}
                                    </p>
                                </div>

                                <div>
                                    <h4 class="text-xs font-bold uppercase tracking-[0.18em] text-[#B18A45]">
                                        Contribution
                                    </h4>
                                    <p class="mt-2 leading-7 text-[#17233B]/70">
                                        {{ project.result }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-auto flex flex-wrap gap-2 border-t border-[#17233B]/10 pt-7">
                                <span
                                    v-for="tag in project.tags"
                                    :key="tag"
                                    class="rounded-full border border-[#17233B]/10 px-3 py-2 text-xs font-medium text-[#17233B]/70"
                                >
                                    {{ tag }}
                                </span>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <!-- CTA -->
            <section class="bg-[#F0EDE5] px-6 py-20 lg:px-10">
                <div class="mx-auto max-w-4xl text-center">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#B18A45]">
                        Let's Connect
                    </p>

                    <h2 class="mt-4 text-3xl font-bold md:text-4xl">
                        Have a project that needs structure and direction?
                    </h2>

                    <p class="mx-auto mt-5 max-w-2xl leading-8 text-[#17233B]/70">
                        Let's discuss how organized planning, coordination, and
                        practical workflows can support your goals.
                    </p>

                    <a
                        href="/#contact"
                        class="mt-8 inline-flex rounded-full bg-[#17233B] px-8 py-4 font-semibold text-white transition hover:bg-[#B18A45]"
                    >
                        Get in Touch
                    </a>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="bg-[#17233B] px-6 py-8 text-white/70 lg:px-10">
            <div class="mx-auto flex max-w-7xl flex-col justify-between gap-4 text-sm md:flex-row">
                <p>
                    © {{ new Date().getFullYear() }} PlasyProject Hub.
                    All rights reserved.
                </p>
                <p>Structured Operations. Clear Delivery. Measurable Results.</p>
            </div>
        </footer>
    </div>
</template>
