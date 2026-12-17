<script setup lang="ts">
import PublicNavigation from '@/components/PublicNavigation.vue';
import { Head, Link } from '@inertiajs/vue3';
import { login } from '@/routes';

interface HomepageSettings {
    hero_heading: string;
    hero_subtitle: string;
    hero_primary_cta_text: string;
    hero_primary_cta_url: string;
    hero_secondary_cta_text: string;
    hero_secondary_cta_url: string;
    hero_image: string | null;
    about_heading: string;
    about_description: string;
    about_button_text: string;
    about_button_url: string;
    promo_heading: string;
    promo_description: string;
    promo_button_text: string;
    promo_button_url: string;
}

interface HomepageSection {
    id: number;
    section_key: string;
    heading: string;
    description: string | null;
    is_visible: boolean;
    sort_order: number;
}

interface LatestArticle {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    cover_image: string | null;
    category: string | null;
    published_at: string;
}

interface PortfolioProject {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    description: string | null;
    category: string | null;
}

interface FeaturedCourse {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    description: string | null;
    difficulty: string;
    category: { id: number; name: string } | null;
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

interface PrimaryCv {
    id: number;
    title: string;
    slug: string;
    original_filename: string | null;
    file_type: string | null;
    file_size: number | null;
}

const props = defineProps<{
    homepageSettings: HomepageSettings;
    visibleSections: string[];
    sections: HomepageSection[];
    latestArticles: LatestArticle[];
    portfolioProjects: PortfolioProject[];
    featuredCourses: FeaturedCourse[];
    featuredServices: FeaturedService[];
    primaryCv: PrimaryCv | null;
}>();

const {
    hero_heading = 'Turning ideas into structured work',
    hero_subtitle = 'A professional portfolio and learning hub for practical project management, workplace productivity and professional development.',
    hero_primary_cta_text = 'Explore the Portfolio',
    hero_primary_cta_url = '#portfolio',
    hero_secondary_cta_text = 'Start Learning',
    hero_secondary_cta_url = '#learn',
    hero_image,
    about_heading = 'Bringing structure, knowledge and people together.',
    about_description = 'PlasyProject Hub is the professional portfolio and learning platform of Sirri Placidus, a Project Manager and Operations Coordinator based in Yaoundé, Cameroon.',
    about_button_text = 'Connect and learn more',
    about_button_url = '#contact',
    promo_heading = 'Have a project or learning goal?',
    promo_description = "Let's discuss how consulting, training or mentorship can support your next step.",
    promo_button_text = 'Get in Touch',
    promo_button_url = '#contact',
} = props.homepageSettings;

const isSectionVisible = (key: string): boolean =>
    props.visibleSections.includes(key);

const sectionByKey = (key: string): HomepageSection | undefined =>
    props.sections.find((s) => s.section_key === key);

const projectsSection = sectionByKey('projects');
const learningSection = sectionByKey('learning');
const servicesSection = sectionByKey('services');
const articlesSection = sectionByKey('articles');

const navigation = [
    { label: 'Home', href: '#home' },
    { label: 'About', href: '#about' },
    { label: 'Portfolio', href: '#portfolio' },
    { label: 'Learn', href: '#learn' },
    { label: 'Services', href: '#services' },
    { label: 'Contact', href: '#contact' },
];

const featuredServicesList = props.featuredServices;
</script>

<template>
    <Head title="PlasyProject Hub">
        <meta
            name="description"
            content="Explore project management, professional development, computer basics and workplace productivity with PlasyProject Hub."
        />
    </Head>

    <div class="min-h-screen bg-[#FAF9F6] text-[#17243A]">
        <!-- Navigation -->
        <PublicNavigation />

        <main>
            <!-- Hero -->
            <section
                v-if="isSectionVisible('hero')"
                id="home"
                class="relative overflow-hidden bg-[#17243A] text-white"
            >
                <div
                    class="absolute -top-32 -right-32 h-96 w-96 rounded-full border border-white/10"
                ></div>
                <div
                    class="absolute -top-16 -right-16 h-64 w-64 rounded-full border border-white/10"
                ></div>

                <div
                    class="relative mx-auto grid max-w-7xl items-center gap-14 px-5 py-24 lg:grid-cols-2 lg:px-8 lg:py-32"
                >
                    <div>
                        <span
                            class="mb-7 inline-flex items-center gap-2 rounded-full border border-[#D6B77A]/40 px-4 py-2 text-xs font-semibold tracking-[0.18em] text-[#E5C58B] uppercase"
                        >
                            <span
                                class="h-2 w-2 rounded-full bg-[#D6B77A]"
                            ></span>
                            Project Management · Digital Productivity
                        </span>

                        <h1
                            class="max-w-2xl text-4xl leading-[1.15] font-semibold tracking-tight sm:text-5xl lg:text-6xl"
                        >
                            {{ hero_heading }}
                        </h1>

                        <p
                            class="mt-7 max-w-xl text-base leading-8 text-white/70"
                        >
                            {{ hero_subtitle }}
                        </p>

                        <div class="mt-10 flex flex-wrap gap-4">
                            <a
                                :href="hero_primary_cta_url"
                                class="rounded-full bg-[#D6B77A] px-7 py-3.5 text-sm font-semibold text-[#17243A] transition hover:bg-[#E8D2A8]"
                            >
                                {{ hero_primary_cta_text }} →
                            </a>
                            <a
                                :href="hero_secondary_cta_url"
                                class="rounded-full border border-white/30 px-7 py-3.5 text-sm font-semibold text-white transition hover:bg-white/10"
                            >
                                {{ hero_secondary_cta_text }}
                            </a>
                            <a
                                v-if="primaryCv"
                                :href="`/cv/download`"
                                class="flex items-center gap-2 rounded-full border border-white/30 px-7 py-3.5 text-sm font-semibold text-white transition hover:bg-white/10"
                            >
                                <svg
                                    class="size-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"
                                    />
                                </svg>
                                Download CV
                            </a>
                        </div>

                        <p class="mt-12 text-sm text-white/50">
                            Structured Operations. Clear Delivery. Measurable
                            Results.
                        </p>
                    </div>

                    <div class="relative">
                        <div
                            class="rounded-3xl border border-white/15 bg-white/6 p-7 shadow-2xl backdrop-blur-sm sm:p-10"
                        >
                            <span
                                class="text-xs font-semibold tracking-[0.2em] text-[#D6B77A] uppercase"
                            >
                                The Hub
                            </span>

                            <h2
                                class="mt-5 text-3xl leading-snug font-semibold"
                            >
                                Knowledge, experience and practical tools.
                            </h2>

                            <div class="mt-9 space-y-5">
                                <div
                                    class="flex items-start gap-4 border-t border-white/10 pt-5"
                                >
                                    <span class="text-xl text-[#D6B77A]"
                                        >01</span
                                    >
                                    <div>
                                        <h3 class="font-semibold">
                                            Professional Portfolio
                                        </h3>
                                        <p
                                            class="mt-1 text-sm leading-6 text-white/60"
                                        >
                                            Experience, credentials and selected
                                            project work.
                                        </p>
                                    </div>
                                </div>

                                <div
                                    class="flex items-start gap-4 border-t border-white/10 pt-5"
                                >
                                    <span class="text-xl text-[#D6B77A]"
                                        >02</span
                                    >
                                    <div>
                                        <h3 class="font-semibold">
                                            Learning Resources
                                        </h3>
                                        <p
                                            class="mt-1 text-sm leading-6 text-white/60"
                                        >
                                            Accessible educational content and
                                            practical tools.
                                        </p>
                                    </div>
                                </div>

                                <div
                                    class="flex items-start gap-4 border-t border-white/10 pt-5"
                                >
                                    <span class="text-xl text-[#D6B77A]"
                                        >03</span
                                    >
                                    <div>
                                        <h3 class="font-semibold">
                                            Consulting & Mentorship
                                        </h3>
                                        <p
                                            class="mt-1 text-sm leading-6 text-white/60"
                                        >
                                            Guidance, training and operational
                                            support.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            class="absolute -bottom-5 -left-5 z-0 h-24 w-24 rounded-2xl bg-[#B58A45]/30"
                        ></div>
                    </div>
                </div>
            </section>

            <!-- About -->
            <section
                v-if="isSectionVisible('about')"
                id="about"
                class="mx-auto max-w-7xl px-5 py-24 lg:px-8 lg:py-28"
            >
                <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
                    <div>
                        <span
                            class="text-xs font-bold tracking-[0.22em] text-[#B58A45] uppercase"
                        >
                            About PlasyProject Hub
                        </span>
                        <h2
                            class="mt-5 max-w-xl text-3xl leading-tight font-semibold tracking-tight sm:text-4xl"
                        >
                            {{ about_heading }}
                        </h2>
                    </div>

                    <div>
                        <p class="text-base leading-8 text-[#697386]">
                            {{ about_description }}
                        </p>
                        <div class="mt-7 flex flex-wrap gap-4">
                            <a
                                :href="about_button_url"
                                class="inline-flex font-semibold text-[#17243A] transition hover:text-[#B58A45]"
                            >
                                {{ about_button_text }} →
                            </a>
                            <a
                                v-if="primaryCv"
                                :href="`/cv/download`"
                                class="inline-flex items-center gap-2 rounded-full border border-[#B58A45] px-5 py-2.5 text-sm font-semibold text-[#B58A45] transition hover:bg-[#B58A45]/10"
                            >
                                <svg
                                    class="size-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"
                                    />
                                </svg>
                                Download CV
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Portfolio -->
            <section
                v-if="isSectionVisible('projects')"
                id="portfolio"
                class="bg-white py-24 lg:py-28"
            >
                <div class="mx-auto max-w-7xl px-5 lg:px-8">
                    <div
                        class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end"
                    >
                        <div>
                            <span
                                class="text-xs font-bold tracking-[0.22em] text-[#B58A45] uppercase"
                            >
                                Selected Experience
                            </span>
                            <h2
                                class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl"
                            >
                                {{
                                    projectsSection?.heading ??
                                    'Projects & Portfolio'
                                }}
                            </h2>
                            <p class="mt-4 max-w-xl leading-7 text-[#697386]">
                                {{
                                    projectsSection?.description ??
                                    'Examples of project coordination, process organization and operational support.'
                                }}
                            </p>
                        </div>
                        <span class="text-sm font-medium text-[#697386]">
                            {{
                                String(portfolioProjects.length).padStart(
                                    2,
                                    '0',
                                )
                            }}
                            Case Studies
                        </span>
                    </div>

                    <div
                        v-if="portfolioProjects.length"
                        class="mt-12 grid gap-5 md:grid-cols-2"
                    >
                        <article
                            v-for="(project, index) in portfolioProjects"
                            :key="project.id"
                            class="group rounded-2xl border border-[#17243A]/10 bg-[#FAF9F6] p-7 transition hover:-translate-y-1 hover:border-[#B58A45]/60 hover:shadow-lg sm:p-9"
                        >
                            <Link
                                :href="`/portfolio/${project.slug}`"
                                class="block"
                            >
                                <div class="flex items-center justify-between">
                                    <span
                                        class="text-sm font-semibold text-[#B58A45]"
                                    >
                                        {{ String(index + 1).padStart(2, '0') }}
                                    </span>
                                    <span
                                        v-if="project.category"
                                        class="rounded-full bg-[#17243A]/5 px-3 py-1.5 text-xs text-[#596579]"
                                    >
                                        {{ project.category }}
                                    </span>
                                </div>
                                <h3
                                    class="mt-8 text-xl leading-snug font-semibold"
                                >
                                    {{ project.title }}
                                </h3>
                                <p
                                    class="mt-4 line-clamp-3 text-sm leading-7 text-[#697386]"
                                >
                                    {{
                                        project.excerpt ??
                                        project.description ??
                                        ''
                                    }}
                                </p>
                                <span
                                    class="mt-7 inline-block text-sm font-semibold text-[#17243A] transition group-hover:text-[#B58A45]"
                                >
                                    Case study preview →
                                </span>
                            </Link>
                        </article>
                    </div>

                    <div
                        v-else
                        class="mt-12 rounded-2xl border border-dashed border-[#D8D3C8] py-12 text-center"
                    >
                        <p class="text-[#697386]">
                            Portfolio projects are coming soon. Check back
                            later.
                        </p>
                    </div>

                    <div
                        v-if="portfolioProjects.length"
                        class="mt-10 text-center"
                    >
                        <Link
                            href="/portfolio"
                            class="inline-flex font-semibold text-[#17243A] transition hover:text-[#B58A45]"
                        >
                            View the complete portfolio →
                        </Link>
                    </div>
                </div>
            </section>

            <!-- Learning -->
            <section
                v-if="isSectionVisible('learning')"
                id="learn"
                class="bg-[#F0EEE8] py-24 lg:py-28"
            >
                <div class="mx-auto max-w-7xl px-5 lg:px-8">
                    <div class="max-w-2xl">
                        <span
                            class="text-xs font-bold tracking-[0.22em] text-[#B58A45] uppercase"
                        >
                            Open Learning Hub
                        </span>
                        <h2
                            class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl"
                        >
                            {{
                                learningSection?.heading ??
                                'Build practical knowledge. Improve everyday work.'
                            }}
                        </h2>
                        <p class="mt-5 leading-7 text-[#697386]">
                            {{
                                learningSection?.description ??
                                'Explore accessible learning topics covering project management and the digital tools used in modern workplaces.'
                            }}
                        </p>
                    </div>

                    <div
                        v-if="featuredCourses.length"
                        class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4"
                    >
                        <Link
                            v-for="(course, index) in featuredCourses"
                            :key="course.id"
                            :href="`/learn/courses/${course.slug}`"
                            class="block rounded-2xl bg-white p-7 transition duration-300 hover:-translate-y-1 hover:shadow-lg"
                        >
                            <span class="text-sm font-semibold text-[#B58A45]">
                                {{ String(index + 1).padStart(2, '0') }}
                            </span>
                            <p
                                class="mt-4 text-xs font-semibold tracking-wider text-[#697386] uppercase"
                            >
                                {{ course.category?.name || 'Course' }}
                                · {{ course.difficulty }}
                            </p>
                            <h3 class="mt-3 text-lg font-semibold">
                                {{ course.title }}
                            </h3>
                            <p
                                v-if="course.excerpt || course.description"
                                class="mt-3 line-clamp-3 text-sm leading-7 text-[#697386]"
                            >
                                {{ course.excerpt ?? course.description }}
                            </p>
                        </Link>
                    </div>

                    <p
                        v-else
                        class="mt-10 rounded-2xl bg-white p-7 text-sm leading-7 text-[#697386]"
                    >
                        New courses are being prepared. Browse the learning
                        areas in the Learning Hub in the meantime.
                    </p>

                    <div class="mt-10">
                        <Link
                            href="/learn"
                            class="inline-flex font-semibold text-[#17243A] transition hover:text-[#B58A45]"
                        >
                            Open the Learning Hub →
                        </Link>
                    </div>
                </div>
            </section>

            <!-- Latest Articles -->
            <section
                v-if="isSectionVisible('articles')"
                id="latest-articles"
                class="bg-[#FAF9F6] py-24 lg:py-28"
            >
                <div class="mx-auto max-w-7xl px-5 lg:px-8">
                    <div
                        class="mb-12 flex flex-col justify-between gap-5 sm:flex-row sm:items-end"
                    >
                        <div>
                            <p
                                class="mb-3 text-sm font-semibold tracking-[0.2em] text-[#B58A45] uppercase"
                            >
                                From the Blog
                            </p>
                            <h2
                                class="text-3xl font-bold text-[#17243A] sm:text-4xl"
                            >
                                {{
                                    articlesSection?.heading ??
                                    'Latest Articles'
                                }}
                            </h2>
                            <p class="mt-4 max-w-xl text-[#697386]">
                                {{
                                    articlesSection?.description ??
                                    'Insights, ideas, and practical knowledge to support your learning and growth.'
                                }}
                            </p>
                        </div>

                        <Link
                            href="/blog"
                            class="inline-flex items-center gap-2 font-semibold text-[#17243A] transition hover:text-[#B58A45]"
                        >
                            Explore all articles
                            <span aria-hidden="true">→</span>
                        </Link>
                    </div>

                    <div
                        v-if="latestArticles.length"
                        class="grid gap-8 md:grid-cols-2 lg:grid-cols-3"
                    >
                        <article
                            v-for="article in latestArticles"
                            :key="article.id"
                            class="overflow-hidden rounded-2xl border border-[#E8E5DE] bg-white transition duration-300 hover:-translate-y-1 hover:shadow-lg"
                        >
                            <Link :href="`/blog/${article.slug}`" class="block">
                                <img
                                    v-if="article.cover_image"
                                    :src="article.cover_image"
                                    :alt="article.title"
                                    class="h-52 w-full object-cover"
                                    loading="lazy"
                                />
                                <div
                                    v-else
                                    class="flex h-52 items-center justify-center bg-[#F0EEE8] text-[#B58A45]"
                                >
                                    <span class="text-4xl font-bold">PS</span>
                                </div>

                                <div class="p-6">
                                    <p
                                        class="mb-3 text-xs font-semibold tracking-wider text-[#B58A45] uppercase"
                                    >
                                        {{ article.category || 'Article' }}
                                    </p>

                                    <h3
                                        class="text-xl font-bold text-[#17243A] transition hover:text-[#B58A45]"
                                    >
                                        {{ article.title }}
                                    </h3>

                                    <p
                                        v-if="article.excerpt"
                                        class="mt-3 line-clamp-3 text-sm leading-7 text-[#697386]"
                                    >
                                        {{ article.excerpt }}
                                    </p>

                                    <time
                                        :datetime="article.published_at"
                                        class="mt-5 block text-xs text-[#697386]"
                                    >
                                        {{
                                            new Date(
                                                article.published_at,
                                            ).toLocaleDateString('en-US', {
                                                month: 'long',
                                                day: 'numeric',
                                                year: 'numeric',
                                            })
                                        }}
                                    </time>
                                </div>
                            </Link>
                        </article>
                    </div>

                    <div
                        v-else
                        class="rounded-2xl border border-dashed border-[#D8D3C8] py-12 text-center"
                    >
                        <p class="text-[#697386]">
                            New articles are coming soon. Check back later.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Services -->
            <section
                v-if="isSectionVisible('services')"
                id="services"
                class="mx-auto max-w-7xl px-5 py-24 lg:px-8 lg:py-28"
            >
                <div class="max-w-2xl">
                    <span
                        class="text-xs font-bold tracking-[0.22em] text-[#B58A45] uppercase"
                    >
                        Work Together
                    </span>
                    <h2
                        class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl"
                    >
                        {{
                            servicesSection?.heading ??
                            'Practical support for people and organizations.'
                        }}
                    </h2>
                </div>

                <div class="mt-12 grid gap-5 sm:grid-cols-2">
                    <article
                        v-for="(service, index) in featuredServicesList"
                        :key="service.id"
                        class="flex gap-5 border-t border-[#17243A]/15 py-7"
                    >
                        <span class="text-sm font-semibold text-[#B58A45]">
                            0{{ index + 1 }}
                        </span>
                        <div>
                            <h3 class="text-xl font-semibold">
                                {{ service.title }}
                            </h3>
                            <p
                                v-if="service.short_description"
                                class="mt-3 max-w-md text-sm leading-7 text-[#697386]"
                            >
                                {{ service.short_description }}
                            </p>
                        </div>
                    </article>
                </div>

                <div
                    v-if="isSectionVisible('promo')"
                    class="mt-10 rounded-3xl bg-[#17243A] px-7 py-12 text-white sm:px-12"
                >
                    <div
                        class="flex flex-col justify-between gap-7 md:flex-row md:items-center"
                    >
                        <div>
                            <h3 class="text-2xl font-semibold">
                                {{ promo_heading }}
                            </h3>
                            <p
                                class="mt-3 max-w-xl text-sm leading-7 text-white/65"
                            >
                                {{ promo_description }}
                            </p>
                        </div>
                        <a
                            :href="promo_button_url"
                            class="inline-flex w-fit shrink-0 rounded-full bg-[#D6B77A] px-7 py-3.5 text-sm font-semibold text-[#17243A] transition hover:bg-[#E8D2A8]"
                        >
                            {{ promo_button_text }} →
                        </a>
                    </div>
                </div>
            </section>

            <!-- Contact -->
            <section
                id="contact"
                class="border-t border-[#17243A]/10 bg-white py-24 lg:py-28"
            >
                <div
                    class="mx-auto grid max-w-7xl gap-12 px-5 lg:grid-cols-2 lg:px-8"
                >
                    <div>
                        <span
                            class="text-xs font-bold tracking-[0.22em] text-[#B58A45] uppercase"
                        >
                            Contact
                        </span>
                        <h2
                            class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl"
                        >
                            Let's start a conversation.
                        </h2>
                        <p class="mt-5 max-w-lg leading-8 text-[#697386]">
                            Whether you are interested in a professional
                            opportunity, consulting, training or mentorship, get
                            in touch to discuss how we can work together.
                        </p>
                    </div>

                    <div class="rounded-2xl bg-[#FAF9F6] p-8 sm:p-10">
                        <h3 class="text-xl font-semibold">
                            What would you like to discuss?
                        </h3>
                        <ul class="mt-7 space-y-4 text-sm text-[#596579]">
                            <li>— Job opportunity</li>
                            <li>— Consulting</li>
                            <li>— Training</li>
                            <li>— Mentorship</li>
                        </ul>
                        <p
                            class="mt-8 border-t border-[#17243A]/10 pt-6 text-sm leading-7 text-[#697386]"
                        >
                            Contact details and the enquiry form will be
                            available here. You can also use the admin area to
                            manage website enquiries.
                        </p>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="bg-[#111C2D] py-10 text-white">
            <div
                class="mx-auto flex max-w-7xl flex-col justify-between gap-6 px-5 sm:flex-row sm:items-center lg:px-8"
            >
                <div>
                    <span class="text-lg font-bold">
                        Plasy<span class="text-[#D6B77A]">Project</span> Hub
                    </span>
                    <p class="mt-2 text-xs text-white/50">
                        Structured Operations. Clear Delivery. Measurable
                        Results.
                    </p>
                </div>
                <p class="text-xs text-white/50">
                    © {{ new Date().getFullYear() }} PlasyProject Hub. All
                    rights reserved.
                </p>
            </div>
        </footer>
    </div>
</template>
