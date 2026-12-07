<script setup lang="ts">
import PublicNavigation from '@/components/PublicNavigation.vue';
import { Head, Link } from '@inertiajs/vue3';

const individualServices = [
    {
        number: '01',
        title: 'CV & Cover Letter Coaching',
        description:
            'Get practical guidance on presenting your qualifications, experience, and skills clearly when applying for opportunities.',
        items: [
            'CV improvement guidance',
            'Cover letter preparation',
            'Professional presentation',
        ],
    },
    {
        number: '02',
        title: 'Project Management Tool Training',
        description:
            'Develop practical skills in using tools that help organize tasks, track progress, and manage everyday project activities.',
        items: [
            'Task organization',
            'Project tracking',
            'Digital productivity tools',
        ],
    },
    {
        number: '03',
        title: 'Internship Readiness Mentorship',
        description:
            'Prepare for professional environments by developing workplace awareness, organization, and practical working habits.',
        items: [
            'Workplace readiness',
            'Professional communication',
            'Task management',
        ],
    },
];

const organizationalServices = [
    {
        number: '01',
        title: 'SOP Design & Documentation',
        description:
            'Structure organizational procedures into clear documentation that supports consistent operations.',
        items: [
            'Standard Operating Procedures',
            'Process documentation',
            'Operational guidelines',
        ],
    },
    {
        number: '02',
        title: 'Master Task Trackers',
        description:
            'Set up structured task-tracking systems that help teams organize responsibilities and monitor ongoing work.',
        items: [
            'Task tracking templates',
            'Responsibility organization',
            'Progress monitoring',
        ],
    },
    {
        number: '03',
        title: 'Training Center Coordination',
        description:
            'Support the organization of training activities, administrative workflows, and day-to-day coordination.',
        items: [
            'Activity coordination',
            'Administrative workflows',
            'Attendance organization',
        ],
    },
    {
        number: '04',
        title: 'Digital Workflow Setup',
        description:
            'Help vocational centers, schools, and SMEs organize basic digital processes using practical tools.',
        items: [
            'Digital record organization',
            'Google Workspace setup',
            'Workflow improvement',
        ],
    },
];

const process = [
    {
        number: '01',
        title: 'Discuss',
        description: 'Share your needs, challenges, and objectives.',
    },
    {
        number: '02',
        title: 'Understand',
        description:
            'Identify the support or service that fits your situation.',
    },
    {
        number: '03',
        title: 'Plan',
        description: 'Agree on the scope and practical next steps.',
    },
];
</script>

<template>
    <Head title="Services & Mentorship | PlasyProject Hub" />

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
                        Services & Mentorship
                    </p>

                    <h1
                        class="max-w-4xl text-4xl leading-tight font-bold md:text-6xl"
                    >
                        Practical support.
                        <span class="text-[#D8B978]">Structured progress.</span>
                    </h1>

                    <p class="mt-7 max-w-2xl text-lg leading-8 text-white/75">
                        From individual career guidance to organizational
                        workflow support, explore services designed to improve
                        how people prepare, organize, and work.
                    </p>

                    <a
                        href="#individual"
                        class="mt-9 inline-flex rounded-full bg-[#D8B978] px-7 py-4 font-semibold text-[#17233B] transition hover:bg-white"
                    >
                        Explore Services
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
                            How We Can Help
                        </p>
                        <h2
                            class="mt-4 text-3xl leading-tight font-bold md:text-4xl"
                        >
                            Support for people and organizations.
                        </h2>
                    </div>

                    <p class="leading-8 text-[#17233B]/70">
                        Every individual and organization has different needs.
                        These services focus on practical guidance, organized
                        processes, and useful tools that can support
                        professional development and everyday operations.
                    </p>
                </div>
            </section>

            <!-- Individual Services -->
            <section id="individual" class="bg-white px-6 py-20 lg:px-10">
                <div class="mx-auto max-w-7xl">
                    <div class="mb-12">
                        <p
                            class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                        >
                            For Individuals
                        </p>
                        <h2 class="mt-3 text-3xl font-bold md:text-4xl">
                            Mentorship & Career Support
                        </h2>
                        <p class="mt-4 max-w-2xl leading-7 text-[#17233B]/65">
                            Practical support for students, graduates, and
                            individuals preparing for professional
                            opportunities.
                        </p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                        <article
                            v-for="service in individualServices"
                            :key="service.number"
                            class="rounded-2xl border border-[#17233B]/10 bg-[#FAF9F6] p-7"
                        >
                            <span class="text-3xl font-bold text-[#B18A45]/60">
                                {{ service.number }}
                            </span>

                            <h3 class="mt-5 text-xl font-bold">
                                {{ service.title }}
                            </h3>

                            <p class="mt-4 text-sm leading-7 text-[#17233B]/70">
                                {{ service.description }}
                            </p>

                            <ul
                                class="mt-6 space-y-3 border-t border-[#17233B]/10 pt-5"
                            >
                                <li
                                    v-for="item in service.items"
                                    :key="item"
                                    class="flex gap-3 text-sm text-[#17233B]/70"
                                >
                                    <span class="text-[#B18A45]">●</span>
                                    {{ item }}
                                </li>
                            </ul>
                        </article>
                    </div>
                </div>
            </section>

            <!-- Organizational Services -->
            <section id="organizations" class="px-6 py-20 lg:px-10">
                <div class="mx-auto max-w-7xl">
                    <div class="mb-12">
                        <p
                            class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                        >
                            For Organizations
                        </p>
                        <h2 class="mt-3 text-3xl font-bold md:text-4xl">
                            Operations & Workflow Support
                        </h2>
                        <p class="mt-4 max-w-2xl leading-7 text-[#17233B]/65">
                            Practical organizational support for vocational
                            centers, schools, and small and medium-sized
                            enterprises.
                        </p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <article
                            v-for="service in organizationalServices"
                            :key="service.number"
                            class="rounded-2xl border border-[#17233B]/10 bg-white p-7 shadow-sm"
                        >
                            <span class="text-3xl font-bold text-[#B18A45]/60">
                                {{ service.number }}
                            </span>

                            <h3 class="mt-5 text-xl font-bold">
                                {{ service.title }}
                            </h3>

                            <p class="mt-4 text-sm leading-7 text-[#17233B]/70">
                                {{ service.description }}
                            </p>

                            <ul
                                class="mt-6 space-y-3 border-t border-[#17233B]/10 pt-5"
                            >
                                <li
                                    v-for="item in service.items"
                                    :key="item"
                                    class="flex gap-3 text-sm text-[#17233B]/70"
                                >
                                    <span class="text-[#B18A45]">●</span>
                                    {{ item }}
                                </li>
                            </ul>
                        </article>
                    </div>
                </div>
            </section>

            <!-- Process -->
            <section class="bg-[#17233B] px-6 py-20 text-white lg:px-10">
                <div class="mx-auto max-w-7xl">
                    <div class="mb-12">
                        <p
                            class="text-sm font-semibold tracking-[0.2em] text-[#D8B978] uppercase"
                        >
                            Getting Started
                        </p>
                        <h2 class="mt-3 text-3xl font-bold md:text-4xl">
                            A clear starting process.
                        </h2>
                    </div>

                    <div class="grid gap-8 md:grid-cols-3">
                        <article
                            v-for="step in process"
                            :key="step.number"
                            class="border-t border-[#D8B978]/50 pt-6"
                        >
                            <span class="text-sm font-bold text-[#D8B978]">
                                STEP {{ step.number }}
                            </span>
                            <h3 class="mt-4 text-2xl font-bold">
                                {{ step.title }}
                            </h3>
                            <p class="mt-3 leading-7 text-white/65">
                                {{ step.description }}
                            </p>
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
                        Start a Conversation
                    </p>

                    <h2 class="mt-4 text-3xl font-bold md:text-4xl">
                        Let's discuss what you need.
                    </h2>

                    <p
                        class="mx-auto mt-5 max-w-2xl leading-8 text-[#17233B]/70"
                    >
                        Share your objectives or challenges. Get in touch to
                        discuss the appropriate support for your needs.
                    </p>

                    <a
                        href="/#contact"
                        class="mt-8 inline-flex rounded-full bg-[#17233B] px-8 py-4 font-semibold text-white transition hover:bg-[#B18A45]"
                    >
                        Make an Enquiry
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
