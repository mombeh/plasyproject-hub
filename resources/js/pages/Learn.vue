<script setup lang="ts">
import PublicNavigation from '@/components/PublicNavigation.vue';
import { Head, Link } from '@inertiajs/vue3';

const learningAreas = [
    {
        number: '01',
        category: 'PROJECT MANAGEMENT',
        title: 'Project Management Fundamentals',
        description:
            'Understand what projects are, the project life cycle, the project manager’s role, and how to manage stakeholders.',
        topics: [
            'Project initiation',
            'Needs analysis',
            'Scope definition',
            'Stakeholder management',
        ],
    },
    {
        number: '02',
        category: 'PLANNING & CONTROL',
        title: 'Planning, Scheduling & Monitoring',
        description:
            'Learn how to turn project objectives into structured activities, timelines, budgets, and manageable work.',
        topics: [
            'Work Breakdown Structure',
            'Scheduling',
            'Resource allocation',
            'Budgeting and risk management',
        ],
    },
    {
        number: '03',
        category: 'COMPUTER BASICS',
        title: 'Computer Fundamentals & Networking',
        description:
            'Build a foundation in computer use, digital concepts, and the basics of how computer networks connect.',
        topics: [
            'Computer fundamentals',
            'Hardware and software',
            'PAN, LAN, MAN and WAN',
            'Internet basics',
        ],
    },
    {
        number: '04',
        category: 'WEB TECHNOLOGY',
        title: 'Webmaster Basics',
        description:
            'Explore the fundamentals of websites, website management, and the responsibilities involved in maintaining a web presence.',
        topics: [
            'How websites work',
            'Domains and hosting',
            'Website management',
            'Basic web concepts',
        ],
    },
    {
        number: '05',
        category: 'DIGITAL PRODUCTIVITY',
        title: 'Google Workspace',
        description:
            'Use everyday digital tools to organize information, collaborate, communicate, and manage documents.',
        topics: [
            'Google Docs',
            'Google Sheets',
            'Google Drive',
            'Google Calendar',
        ],
    },
    {
        number: '06',
        category: 'WORKFLOW TOOLS',
        title: 'Trello & Canva',
        description:
            'Discover practical tools for organizing tasks, tracking work, and creating clear visual communication materials.',
        topics: [
            'Trello boards and cards',
            'Task organization',
            'Canva fundamentals',
            'Visual communication',
        ],
    },
];

const learningApproach = [
    {
        number: '01',
        title: 'Understand',
        description: 'Start with the concepts and the reason they matter.',
    },
    {
        number: '02',
        title: 'Apply',
        description:
            'Connect what you learn to practical examples and activities.',
    },
    {
        number: '03',
        title: 'Improve',
        description:
            'Build confidence through practice and continuous learning.',
    },
];
</script>

<template>
    <Head title="Learning Hub | PlasyProject Hub" />

    <div class="min-h-screen bg-[#FAF9F6] text-[#17233B]">
        <PublicNavigation />

        <main>
            <section
                class="bg-[#17233B] px-6 py-24 text-white lg:px-10 lg:py-32"
            >
                <div class="mx-auto max-w-7xl">
                    <p
                        class="mb-5 text-sm font-semibold tracking-[0.25em] text-[#D8B978] uppercase"
                    >
                        Public Learning Hub
                    </p>

                    <h1
                        class="max-w-4xl text-4xl leading-tight font-bold md:text-6xl"
                    >
                        Learn practical skills.
                        <span class="text-[#D8B978]"
                            >Build real confidence.</span
                        >
                    </h1>

                    <p class="mt-7 max-w-2xl text-lg leading-8 text-white/75">
                        Explore project management, computer fundamentals, and
                        digital productivity tools through accessible learning
                        topics designed to build practical knowledge.
                    </p>

                    <a
                        href="#learning-areas"
                        class="mt-9 inline-flex rounded-full bg-[#D8B978] px-7 py-4 font-semibold text-[#17233B] transition hover:bg-white"
                    >
                        Explore Learning Areas
                    </a>

                    <p class="mt-5 text-sm text-white/55">
                        Open learning access · No learner account required
                    </p>
                </div>
            </section>

            <section class="px-6 py-20 lg:px-10">
                <div
                    class="mx-auto grid max-w-7xl gap-10 md:grid-cols-2 md:items-center"
                >
                    <div>
                        <p
                            class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                        >
                            Learn at Your Pace
                        </p>
                        <h2
                            class="mt-4 text-3xl leading-tight font-bold md:text-4xl"
                        >
                            Knowledge that connects to practical work.
                        </h2>
                    </div>

                    <p class="leading-8 text-[#17233B]/70">
                        This learning hub brings together introductory topics
                        and practical digital skills. Whether you are developing
                        project management knowledge or improving your computer
                        skills, you can explore the subjects that matter to your
                        growth.
                    </p>
                </div>
            </section>

            <section id="learning-areas" class="bg-white px-6 py-20 lg:px-10">
                <div class="mx-auto max-w-7xl">
                    <div class="mb-12 max-w-2xl">
                        <p
                            class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                        >
                            Explore the Topics
                        </p>
                        <h2 class="mt-3 text-3xl font-bold md:text-4xl">
                            Learning Areas
                        </h2>
                        <p class="mt-4 leading-7 text-[#17233B]/65">
                            Choose a subject area and explore the topics it
                            covers.
                        </p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                        <article
                            v-for="area in learningAreas"
                            :key="area.number"
                            class="rounded-2xl border border-[#17233B]/10 bg-[#FAF9F6] p-7 transition hover:-translate-y-1 hover:shadow-lg"
                        >
                            <div class="flex items-center justify-between">
                                <span
                                    class="text-3xl font-bold text-[#B18A45]/60"
                                >
                                    {{ area.number }}
                                </span>
                                <span
                                    class="text-right text-[10px] font-bold tracking-[0.15em] text-[#9A773C]"
                                >
                                    {{ area.category }}
                                </span>
                            </div>

                            <h3 class="mt-6 text-xl leading-snug font-bold">
                                {{ area.title }}
                            </h3>

                            <p class="mt-4 text-sm leading-7 text-[#17233B]/70">
                                {{ area.description }}
                            </p>

                            <div class="mt-6 border-t border-[#17233B]/10 pt-5">
                                <p
                                    class="mb-3 text-xs font-bold tracking-wider text-[#17233B]/50 uppercase"
                                >
                                    Topics covered
                                </p>

                                <ul class="space-y-3">
                                    <li
                                        v-for="topic in area.topics"
                                        :key="topic"
                                        class="flex items-start gap-3 text-sm text-[#17233B]/75"
                                    >
                                        <span class="mt-1 text-[#B18A45]"
                                            >●</span
                                        >
                                        {{ topic }}
                                    </li>
                                </ul>
                            </div>

                            <p
                                class="mt-6 border-t border-[#17233B]/10 pt-4 text-xs font-medium text-[#17233B]/45"
                            >
                                Learning content coming soon
                            </p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="px-6 py-20 lg:px-10">
                <div class="mx-auto max-w-7xl">
                    <div class="mb-12 max-w-2xl">
                        <p
                            class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                        >
                            Our Learning Approach
                        </p>
                        <h2 class="mt-3 text-3xl font-bold md:text-4xl">
                            From understanding to application.
                        </h2>
                    </div>

                    <div class="grid gap-6 md:grid-cols-3">
                        <article
                            v-for="step in learningApproach"
                            :key="step.number"
                            class="border-l-2 border-[#B18A45] bg-white p-7 shadow-sm"
                        >
                            <span class="text-sm font-bold text-[#B18A45]">
                                STEP {{ step.number }}
                            </span>
                            <h3 class="mt-4 text-2xl font-bold">
                                {{ step.title }}
                            </h3>
                            <p class="mt-3 leading-7 text-[#17233B]/65">
                                {{ step.description }}
                            </p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="bg-[#F0EDE5] px-6 py-20 lg:px-10">
                <div class="mx-auto max-w-4xl text-center">
                    <p
                        class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                    >
                        Keep Growing
                    </p>

                    <h2 class="mt-4 text-3xl font-bold md:text-4xl">
                        Learning is the beginning of better opportunities.
                    </h2>

                    <p
                        class="mx-auto mt-5 max-w-2xl leading-8 text-[#17233B]/70"
                    >
                        Have questions about a topic or need guidance developing
                        practical skills? Get in touch to discuss learning and
                        mentorship.
                    </p>

                    <a
                        href="/#contact"
                        class="mt-8 inline-flex rounded-full bg-[#17233B] px-8 py-4 font-semibold text-white transition hover:bg-[#B18A45]"
                    >
                        Contact Us
                    </a>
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
