
<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="About & Credentials">
        <meta
            name="description"
            content="Discover the professional experience, education and digital skills of Sirri Placidus."
        />
    </Head>

    <div class="min-h-screen bg-[#F8F7F3] text-[#17243A]">
        <!-- Navigation -->
        <header class="border-b border-[#E7E3DA] bg-white">
            <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
                <Link href="/" class="text-xl font-bold tracking-tight">
                    PLASY<span class="text-[#B38B45]">PROJECT</span>
                </Link>

                <div class="flex items-center gap-6 text-sm font-medium">
                    <Link href="/" class="hover:text-[#B38B45]">Home</Link>
                    <Link href="/about" class="text-[#B38B45]">About</Link>
                    <a href="/#portfolio" class="hover:text-[#B38B45]">Portfolio</a>
                    <a href="/#learning" class="hover:text-[#B38B45]">Learn</a>
                    <a href="/#services" class="hover:text-[#B38B45]">Services</a>
                    <a href="/#contact" class="hover:text-[#B38B45]">Contact</a>
                </div>
            </nav>
        </header>

        <main>
            <!-- Hero -->
            <section class="mx-auto max-w-7xl px-6 py-20">
                <p class="mb-4 text-sm font-bold uppercase tracking-[0.2em] text-[#B38B45]">
                    About & Credentials
                </p>

                <h1 class="max-w-4xl text-4xl font-bold leading-tight md:text-6xl">
                    Turning ideas into structured work and meaningful results.
                </h1>

                <p class="mt-7 max-w-2xl text-lg leading-8 text-[#657080]">
                    I am Sirri Placidus, a Project Manager and Operations
                    Coordinator focused on organizing people, improving
                    workflows and supporting successful project delivery.
                </p>
            </section>

            <!-- Professional Profile -->
            <section class="bg-white py-16">
                <div class="mx-auto grid max-w-7xl gap-12 px-6 md:grid-cols-2">
                    <div>
                        <p class="mb-3 text-sm font-bold uppercase tracking-widest text-[#B38B45]">
                            Professional Profile
                        </p>
                        <h2 class="text-3xl font-bold">Who I Am</h2>
                    </div>

                    <div class="space-y-5 leading-8 text-[#657080]">
                        <p>
                            My professional focus is project coordination,
                            operations management, administrative systems
                            and workplace productivity.
                        </p>

                        <p>
                            I am interested in making work more organized
                            through clear responsibilities, practical
                            documentation, effective communication and
                            structured task management.
                        </p>

                        <p>
                            Through my experience, I have worked across
                            vocational training and telecommunications
                            environments, contributing to project and
                            administrative activities.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Experience -->
            <section class="mx-auto max-w-7xl px-6 py-20">
                <p class="mb-3 text-sm font-bold uppercase tracking-widest text-[#B38B45]">
                    Career Journey
                </p>
                <h2 class="mb-12 text-3xl font-bold">Professional Experience</h2>

                <div class="space-y-6">
                    <article class="border-l-2 border-[#B38B45] bg-white p-7 shadow-sm">
                        <p class="text-sm font-semibold text-[#B38B45]">
                            September 2026 – Present
                        </p>
                        <h3 class="mt-2 text-xl font-bold">
                            Project Manager
                        </h3>
                        <p class="mt-1 font-medium text-[#657080]">
                            LEAD Vocational Training Center
                        </p>
                    </article>

                    <article class="border-l-2 border-[#B38B45] bg-white p-7 shadow-sm">
                        <p class="text-sm font-semibold text-[#B38B45]">
                            January 2026 – April 2026
                        </p>
                        <h3 class="mt-2 text-xl font-bold">
                            Project Management, Secretariat & Sales
                        </h3>
                        <p class="mt-1 font-medium text-[#657080]">
                            Stanlo Telecom
                        </p>
                    </article>

                    <article class="border-l-2 border-[#B38B45] bg-white p-7 shadow-sm">
                        <p class="text-sm font-semibold text-[#B38B45]">
                            July 2023 – August 2023
                        </p>
                        <h3 class="mt-2 text-xl font-bold">
                            Project Management & Secretariat Intern
                        </h3>
                        <p class="mt-1 font-medium text-[#657080]">
                            Horizon 7 Ltd, Douala
                        </p>
                    </article>
                </div>
            </section>

            <!-- Education -->
            <section class="bg-[#17243A] py-20 text-white">
                <div class="mx-auto max-w-7xl px-6">
                    <p class="mb-3 text-sm font-bold uppercase tracking-widest text-[#D5B477]">
                        Academic Background
                    </p>
                    <h2 class="mb-10 text-3xl font-bold">Education & Qualifications</h2>

                    <div class="grid gap-6 md:grid-cols-2">
                        <article class="rounded-lg border border-white/15 p-7">
                            <h3 class="text-xl font-bold">
                                Bachelor's Degree in Project Management
                            </h3>
                            <p class="mt-3 leading-7 text-white/70">
                                In progress — LEAD Higher Institute, Yaoundé.
                            </p>
                        </article>

                        <article class="rounded-lg border border-white/15 p-7">
                            <h3 class="text-xl font-bold">
                                Higher National Diploma (HND)
                            </h3>
                            <p class="mt-3 leading-7 text-white/70">
                                Academic qualification.
                            </p>
                        </article>

                        <article class="rounded-lg border border-white/15 p-7">
                            <h3 class="text-xl font-bold">
                                GCE Advanced Level
                            </h3>
                            <p class="mt-3 leading-7 text-white/70">
                                Secondary education qualification.
                            </p>
                        </article>

                        <article class="rounded-lg border border-white/15 p-7">
                            <h3 class="text-xl font-bold">
                                GCE Ordinary Level
                            </h3>
                            <p class="mt-3 leading-7 text-white/70">
                                Secondary education qualification.
                            </p>
                        </article>
                    </div>

                    <p class="mt-8 text-sm text-white/60">
                        Additional professional attestations.
                    </p>
                </div>
            </section>

            <!-- Tools and Languages -->
            <section class="mx-auto max-w-7xl px-6 py-20">
                <p class="mb-3 text-sm font-bold uppercase tracking-widest text-[#B38B45]">
                    Practical Capabilities
                </p>
                <h2 class="mb-10 text-3xl font-bold">
                    Tools & Languages
                </h2>

                <div class="grid gap-10 md:grid-cols-2">
                    <div>
                        <h3 class="mb-5 text-xl font-bold">Digital Tools</h3>
                        <div class="flex flex-wrap gap-3">
                            <span v-for="tool in [
                                'Microsoft Excel',
                                'Google Sheets',
                                'Trello',
                                'Google Workspace',
                                'Canva',
                                'Microsoft Word',
                                'Microsoft PowerPoint'
                            ]" :key="tool"
                                class="rounded-full border border-[#DDD8CC] bg-white px-5 py-3 text-sm font-medium">
                                {{ tool }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <h3 class="mb-5 text-xl font-bold">Languages</h3>
                        <div class="flex gap-3">
                            <span class="rounded-full border border-[#DDD8CC] bg-white px-5 py-3 text-sm font-medium">
                                English
                            </span>
                            <span class="rounded-full border border-[#DDD8CC] bg-white px-5 py-3 text-sm font-medium">
                                French
                            </span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA -->
            <section class="bg-[#EEEAE1] py-16">
                <div class="mx-auto max-w-7xl px-6 text-center">
                    <h2 class="text-3xl font-bold">
                        Let's work together.
                    </h2>
                    <p class="mx-auto mt-4 max-w-xl text-[#657080]">
                        Explore my projects or get in touch to discuss
                        opportunities, consulting and mentorship.
                    </p>

                    <div class="mt-8 flex flex-wrap justify-center gap-4">
                        <Link href="/#portfolio"
                            class="rounded-md bg-[#17243A] px-7 py-3 font-semibold text-white">
                            Explore Portfolio
                        </Link>
                        <Link href="/#contact"
                            class="rounded-md border border-[#17243A] px-7 py-3 font-semibold">
                            Contact Me
                        </Link>
                    </div>
                </div>
            </section>
        </main>

        <footer class="bg-[#101B2D] px-6 py-8 text-center text-sm text-white/60">
            © {{ new Date().getFullYear() }} PlasyProject Hub. All rights reserved.
        </footer>
    </div>
</template>
