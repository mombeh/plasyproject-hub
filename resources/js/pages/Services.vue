<script setup lang="ts">
import PublicNavigation from '@/components/PublicNavigation.vue';
import { Head, Link } from '@inertiajs/vue3';

interface ServiceCategory {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    services: Service[];
}

interface Service {
    id: number;
    title: string;
    slug: string;
    short_description: string | null;
    cover_image: string | null;
    cover_image_url: string | null;
    starting_price: string | null;
    estimated_duration: string | null;
    is_featured: boolean;
}

interface FeaturedService {
    id: number;
    title: string;
    slug: string;
    short_description: string | null;
    cover_image_url: string | null;
    starting_price: string | null;
    estimated_duration: string | null;
}

defineProps<{
    categories: ServiceCategory[];
    featuredServices: FeaturedService[];
}>();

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

function imageUrl(path: string): string {
    return path.startsWith('http://') || path.startsWith('https://')
        ? path
        : `/storage/${path}`;
}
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
                        href="#services"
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

            <!-- Featured Services -->
            <section
                v-if="featuredServices.length"
                id="featured"
                class="bg-white px-6 py-20 lg:px-10"
            >
                <div class="mx-auto max-w-7xl">
                    <div class="mb-12 text-center">
                        <p
                            class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                        >
                            Featured Services
                        </p>
                        <h2 class="mt-3 text-3xl font-bold md:text-4xl">
                            Recommended for you
                        </h2>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                        <article
                            v-for="service in featuredServices"
                            :key="service.id"
                            class="rounded-2xl border border-[#17233B]/10 bg-[#FAF9F6] p-7 transition hover:-translate-y-1 hover:shadow-lg"
                        >
                            <span
                                class="mb-4 block inline-flex items-center gap-1 rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700"
                            >
                                Featured
                            </span>

                            <img
                                v-if="service.cover_image_url"
                                :src="service.cover_image_url"
                                :alt="service.title"
                                class="mb-5 h-40 w-full rounded-xl object-cover"
                                loading="lazy"
                            />

                            <h3 class="mb-3 text-xl font-bold">
                                {{ service.title }}
                            </h3>

                            <p
                                v-if="service.short_description"
                                class="mb-4 line-clamp-3 text-sm leading-7 text-[#17233B]/70"
                            >
                                {{ service.short_description }}
                            </p>

                            <div
                                class="mt-auto border-t border-[#17233B]/10 pt-4"
                            >
                                <Link
                                    :href="`/services/${service.slug}`"
                                    class="inline-flex font-semibold text-[#B18A45] transition hover:text-[#17233B]"
                                >
                                    View service →
                                </Link>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <!-- Services by Category -->
            <section id="services" class="bg-[#FAF9F6] px-6 py-20 lg:px-10">
                <div class="mx-auto max-w-7xl">
                    <div
                        v-if="categories.length === 0"
                        class="py-16 text-center"
                    >
                        <h3 class="text-xl font-bold text-[#17233B]">
                            No services available yet
                        </h3>
                        <p class="mt-2 text-[#17233B]/60">
                            New services are being added. Please check back
                            soon.
                        </p>
                    </div>

                    <div v-else class="space-y-16">
                        <template
                            v-for="category in categories"
                            :key="category.id"
                        >
                            <div
                                v-if="category.services.length > 0"
                                class="space-y-6"
                            >
                                <div
                                    class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between"
                                >
                                    <div>
                                        <span
                                            class="text-xs font-bold tracking-[0.2em] text-[#B18A45] uppercase"
                                        >
                                            {{ category.name }}
                                        </span>
                                        <h2
                                            class="mt-1 text-3xl font-bold md:text-4xl"
                                        >
                                            {{
                                                category.name ===
                                                'Individual Services'
                                                    ? 'For Individuals'
                                                    : 'For Organizations'
                                            }}
                                        </h2>
                                        <p
                                            v-if="category.description"
                                            class="mt-3 max-w-2xl leading-7 text-[#17233B]/65"
                                        >
                                            {{ category.description }}
                                        </p>
                                    </div>
                                </div>

                                <div
                                    class="grid gap-6 md:grid-cols-2 xl:grid-cols-3"
                                >
                                    <article
                                        v-for="service in category.services"
                                        :key="service.id"
                                        class="rounded-2xl border border-[#17233B]/10 bg-white p-7 transition hover:-translate-y-1 hover:shadow-lg"
                                    >
                                        <img
                                            v-if="service.cover_image_url"
                                            :src="service.cover_image_url"
                                            :alt="service.title"
                                            class="mb-5 h-40 w-full rounded-xl object-cover"
                                            loading="lazy"
                                        />

                                        <h3 class="mb-3 text-xl font-bold">
                                            {{ service.title }}
                                        </h3>

                                        <p
                                            v-if="service.short_description"
                                            class="mb-4 line-clamp-3 text-sm leading-7 text-[#17233B]/70"
                                        >
                                            {{ service.short_description }}
                                        </p>

                                        <div
                                            class="mt-auto border-t border-[#17233B]/10 pt-4"
                                        >
                                            <Link
                                                :href="`/services/${service.slug}`"
                                                class="inline-flex font-semibold text-[#B18A45] transition hover:text-[#17233B]"
                                            >
                                                View service →
                                            </Link>
                                        </div>
                                    </article>
                                </div>
                            </div>
                        </template>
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
                            v-for="(step, index) in process"
                            :key="index"
                            class="border-t border-[#D8B978]/50 pt-6"
                        >
                            <span class="text-sm font-bold text-[#D8B978]">
                                STEP {{ index + 1 }}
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
                        href="/contact"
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
