<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Save,
    Eye,
    EyeOff,
    Layout,
    Monitor,
    Save as SaveIcon,
} from '@lucide/vue';

interface HomepageSettings {
    id: number;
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

interface SectionUpdateData {
    heading: string;
    description: string;
    is_visible: boolean;
    sort_order: number;
}

const props = defineProps<{
    settings: HomepageSettings;
    sections: HomepageSection[];
}>();

const sectionByKey = (key: string): HomepageSection | undefined =>
    props.sections.find((s) => s.section_key === key);

const heroSection = sectionByKey('hero');
const aboutSection = sectionByKey('about');
const projectsSection = sectionByKey('projects');
const learningSection = sectionByKey('learning');
const servicesSection = sectionByKey('services');
const articlesSection = sectionByKey('articles');
const promoSection = sectionByKey('promo');

const form = useForm<{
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
}>({
    hero_heading: props.settings.hero_heading,
    hero_subtitle: props.settings.hero_subtitle,
    hero_primary_cta_text: props.settings.hero_primary_cta_text,
    hero_primary_cta_url: props.settings.hero_primary_cta_url,
    hero_secondary_cta_text: props.settings.hero_secondary_cta_text,
    hero_secondary_cta_url: props.settings.hero_secondary_cta_url,
    hero_image: props.settings.hero_image ?? '',
    about_heading: props.settings.about_heading,
    about_description: props.settings.about_description,
    about_button_text: props.settings.about_button_text,
    about_button_url: props.settings.about_button_url,
    promo_heading: props.settings.promo_heading,
    promo_description: props.settings.promo_description,
    promo_button_text: props.settings.promo_button_text,
    promo_button_url: props.settings.promo_button_url,
});

const updatedSectionIds = ref<Set<number>>(new Set());

function toggleSectionVisibility(section: HomepageSection): void {
    const id = section.id;
    if (updatedSectionIds.value.has(id)) {
        updatedSectionIds.value.delete(id);
    } else {
        updatedSectionIds.value.add(id);
    }

    const payload: SectionUpdateData = {
        heading: section.heading,
        description: section.description ?? '',
        is_visible: !section.is_visible,
        sort_order: section.sort_order,
    };

    void useForm<SectionUpdateData>(payload).patch(
        `/dashboard/homepage/sections/${section.id}`,
        {
            preserveScroll: true,
            onSuccess: () => {
                updatedSectionIds.value.delete(id);
            },
            onFinish: () => {
                // handled by Inertia
            },
        },
    );
}

function updateSectionOrder(section: HomepageSection, newOrder: number): void {
    const payload: SectionUpdateData = {
        heading: section.heading,
        description: section.description ?? '',
        is_visible: section.is_visible,
        sort_order: newOrder,
    };

    void useForm<SectionUpdateData>(payload).patch(
        `/dashboard/homepage/sections/${section.id}`,
        {
            preserveScroll: true,
        },
    );
}

function saveSettings(): void {
    form.put('/dashboard/homepage', {
        preserveScroll: true,
    });
}

const inputClass =
    'w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary';

const textareaClass =
    'w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary';
</script>

<template>
    <Head title="Homepage Content Management" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div>
            <Link
                href="/dashboard"
                class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Back to dashboard
            </Link>

            <h1 class="text-2xl font-bold tracking-tight text-foreground">
                Homepage Content
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Manage the content, headings, calls to action and section
                visibility of the public homepage.
            </p>
        </div>

        <form @submit.prevent="saveSettings" class="space-y-8">
            <!-- Hero Section -->
            <div
                class="rounded-xl border border-sidebar-border bg-card p-6 sm:p-8"
            >
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-foreground">
                            Hero Section
                        </h2>
                        <p class="mt-1 text-sm text-muted-foreground">
                            The main banner at the top of the homepage.
                        </p>
                    </div>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold transition"
                        :class="
                            heroSection?.is_visible
                                ? 'border-green-200 bg-green-50 text-green-700'
                                : 'border-red-200 bg-red-50 text-red-700'
                        "
                    >
                        <EyeOff v-if="heroSection?.is_visible" class="size-3" />
                        <Eye v-else class="size-3" />
                        {{ heroSection?.is_visible ? 'Visible' : 'Hidden' }}
                    </span>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label
                            for="hero_heading"
                            class="mb-2 block text-sm font-medium"
                        >
                            Hero Heading *
                        </label>
                        <input
                            id="hero_heading"
                            v-model="form.hero_heading"
                            type="text"
                            required
                            maxlength="200"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.hero_heading"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.hero_heading }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="hero_subtitle"
                            class="mb-2 block text-sm font-medium"
                        >
                            Hero Subtitle *
                        </label>
                        <textarea
                            id="hero_subtitle"
                            v-model="form.hero_subtitle"
                            rows="4"
                            required
                            maxlength="1000"
                            :class="textareaClass"
                        />
                        <p
                            v-if="form.errors.hero_subtitle"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.hero_subtitle }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <label
                            for="hero_image"
                            class="mb-2 block text-sm font-medium"
                        >
                            Hero Image URL (optional)
                        </label>
                        <input
                            id="hero_image"
                            v-model="form.hero_image"
                            type="url"
                            placeholder="https://example.com/hero-image.jpg"
                            maxlength="2048"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.hero_image"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.hero_image }}
                        </p>
                        <p class="mt-1 text-xs text-muted-foreground">
                            Leave empty to use the default hero graphic.
                        </p>
                    </div>

                    <div>
                        <label
                            for="hero_primary_cta_text"
                            class="mb-2 block text-sm font-medium"
                        >
                            Primary CTA Text *
                        </label>
                        <input
                            id="hero_primary_cta_text"
                            v-model="form.hero_primary_cta_text"
                            type="text"
                            required
                            maxlength="100"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.hero_primary_cta_text"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.hero_primary_cta_text }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="hero_primary_cta_url"
                            class="mb-2 block text-sm font-medium"
                        >
                            Primary CTA URL *
                        </label>
                        <input
                            id="hero_primary_cta_url"
                            v-model="form.hero_primary_cta_url"
                            type="url"
                            required
                            maxlength="200"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.hero_primary_cta_url"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.hero_primary_cta_url }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="hero_secondary_cta_text"
                            class="mb-2 block text-sm font-medium"
                        >
                            Secondary CTA Text *
                        </label>
                        <input
                            id="hero_secondary_cta_text"
                            v-model="form.hero_secondary_cta_text"
                            type="text"
                            required
                            maxlength="100"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.hero_secondary_cta_text"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.hero_secondary_cta_text }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="hero_secondary_cta_url"
                            class="mb-2 block text-sm font-medium"
                        >
                            Secondary CTA URL *
                        </label>
                        <input
                            id="hero_secondary_cta_url"
                            v-model="form.hero_secondary_cta_url"
                            type="url"
                            required
                            maxlength="200"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.hero_secondary_cta_url"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.hero_secondary_cta_url }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- About Preview -->
            <div
                class="rounded-xl border border-sidebar-border bg-card p-6 sm:p-8"
            >
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-foreground">
                            About Preview
                        </h2>
                        <p class="mt-1 text-sm text-muted-foreground">
                            Short about section shown below the hero.
                        </p>
                    </div>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold transition"
                        :class="
                            aboutSection?.is_visible
                                ? 'border-green-200 bg-green-50 text-green-700'
                                : 'border-red-200 bg-red-50 text-red-700'
                        "
                    >
                        <EyeOff
                            v-if="aboutSection?.is_visible"
                            class="size-3"
                        />
                        <Eye v-else class="size-3" />
                        {{ aboutSection?.is_visible ? 'Visible' : 'Hidden' }}
                    </span>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label
                            for="about_heading"
                            class="mb-2 block text-sm font-medium"
                        >
                            About Heading *
                        </label>
                        <input
                            id="about_heading"
                            v-model="form.about_heading"
                            type="text"
                            required
                            maxlength="200"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.about_heading"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.about_heading }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <label
                            for="about_description"
                            class="mb-2 block text-sm font-medium"
                        >
                            About Description *
                        </label>
                        <textarea
                            id="about_description"
                            v-model="form.about_description"
                            rows="5"
                            required
                            maxlength="2000"
                            :class="textareaClass"
                        />
                        <p
                            v-if="form.errors.about_description"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.about_description }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="about_button_text"
                            class="mb-2 block text-sm font-medium"
                        >
                            About Button Text *
                        </label>
                        <input
                            id="about_button_text"
                            v-model="form.about_button_text"
                            type="text"
                            required
                            maxlength="100"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.about_button_text"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.about_button_text }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="about_button_url"
                            class="mb-2 block text-sm font-medium"
                        >
                            About Button URL *
                        </label>
                        <input
                            id="about_button_url"
                            v-model="form.about_button_url"
                            type="url"
                            required
                            maxlength="200"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.about_button_url"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.about_button_url }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Promotional Section -->
            <div
                class="rounded-xl border border-sidebar-border bg-card p-6 sm:p-8"
            >
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-foreground">
                            Promotional Section
                        </h2>
                        <p class="mt-1 text-sm text-muted-foreground">
                            The closing call-to-action band near the bottom of
                            the homepage.
                        </p>
                    </div>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold transition"
                        :class="
                            promoSection?.is_visible
                                ? 'border-green-200 bg-green-50 text-green-700'
                                : 'border-red-200 bg-red-50 text-red-700'
                        "
                    >
                        <EyeOff
                            v-if="promoSection?.is_visible"
                            class="size-3"
                        />
                        <Eye v-else class="size-3" />
                        {{ promoSection?.is_visible ? 'Visible' : 'Hidden' }}
                    </span>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label
                            for="promo_heading"
                            class="mb-2 block text-sm font-medium"
                        >
                            Promo Heading *
                        </label>
                        <input
                            id="promo_heading"
                            v-model="form.promo_heading"
                            type="text"
                            required
                            maxlength="200"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.promo_heading"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.promo_heading }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <label
                            for="promo_description"
                            class="mb-2 block text-sm font-medium"
                        >
                            Promo Description *
                        </label>
                        <textarea
                            id="promo_description"
                            v-model="form.promo_description"
                            rows="4"
                            required
                            maxlength="1000"
                            :class="textareaClass"
                        />
                        <p
                            v-if="form.errors.promo_description"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.promo_description }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="promo_button_text"
                            class="mb-2 block text-sm font-medium"
                        >
                            Promo Button Text *
                        </label>
                        <input
                            id="promo_button_text"
                            v-model="form.promo_button_text"
                            type="text"
                            required
                            maxlength="100"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.promo_button_text"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.promo_button_text }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="promo_button_url"
                            class="mb-2 block text-sm font-medium"
                        >
                            Promo Button URL *
                        </label>
                        <input
                            id="promo_button_url"
                            v-model="form.promo_button_url"
                            type="url"
                            required
                            maxlength="200"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.promo_button_url"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.promo_button_url }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Section Visibility & Order -->
            <div
                class="rounded-xl border border-sidebar-border bg-card p-6 sm:p-8"
            >
                <h2 class="mb-6 text-lg font-bold text-foreground">
                    Section Visibility &amp; Order
                </h2>
                <p class="mb-6 text-sm text-muted-foreground">
                    Control which homepage sections are visible publicly and
                    their display order. Sections without published content will
                    be hidden automatically.
                </p>

                <div class="space-y-4">
                    <div
                        v-for="section in props.sections"
                        :key="section.id"
                        class="flex items-center justify-between gap-4 rounded-lg border border-sidebar-border bg-muted/30 p-4"
                    >
                        <div class="flex flex-1 items-center gap-4">
                            <div class="text-sm font-medium text-foreground">
                                {{ section.heading }}
                            </div>
                            <p class="text-xs text-muted-foreground">
                                {{ section.description }}
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <label
                                class="flex cursor-pointer items-center gap-2"
                            >
                                <input
                                    type="checkbox"
                                    :checked="section.is_visible"
                                    @change="toggleSectionVisibility(section)"
                                    class="size-4 rounded border-input accent-primary"
                                />
                                <span class="text-sm font-medium">
                                    {{
                                        section.is_visible
                                            ? 'Visible'
                                            : 'Hidden'
                                    }}
                                </span>
                            </label>

                            <div class="flex items-center gap-1">
                                <span class="text-xs text-muted-foreground">
                                    Order
                                </span>
                                <input
                                    type="number"
                                    :value="section.sort_order"
                                    @input="
                                        (event: Event) => {
                                            const target =
                                                event.target as HTMLInputElement;
                                            updateSectionOrder(
                                                section,
                                                Number(target.value),
                                            );
                                        }
                                    "
                                    min="0"
                                    max="1000"
                                    class="w-16 rounded border border-input bg-background px-2 py-1.5 text-right text-sm outline-none focus:border-primary"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="flex flex-col-reverse justify-between gap-3 sm:flex-row sm:items-center"
            >
                <Link
                    href="/"
                    class="inline-flex items-center justify-center rounded-lg border border-sidebar-border px-4 py-2.5 text-sm font-medium transition hover:bg-muted"
                >
                    <Monitor class="size-4" />
                    Preview homepage
                </Link>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:opacity-50"
                >
                    <SaveIcon class="size-4" />
                    {{ form.processing ? 'Saving...' : 'Save Changes' }}
                </button>
            </div>
        </form>
    </div>
</template>
