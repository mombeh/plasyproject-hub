<script setup lang="ts">
import PublicNavigation from '@/components/PublicNavigation.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

interface Service {
    id: number;
    title: string;
    slug: string;
    short_description: string | null;
    description: string | null;
    cover_image: string | null;
    cover_image_url: string | null;
    service_category_id: number | null;
    category: { id: number; name: string } | null;
    what_offers: string | null;
    problems_addressed: string | null;
    target_audience: string | null;
    included: string | null;
    deliverables: string | null;
    requirements: string | null;
    estimated_duration: string | null;
    technologies: string[] | null;
    starting_price: string | null;
    external_url: string | null;
    is_featured: boolean;
    published_at: string | null;
}

interface CategoryOption {
    id: number;
    name: string;
}

const props = defineProps<{
    service: Service;
    categories: CategoryOption[];
}>();

const form = useForm<{
    service_id: number;
    name: string;
    email: string;
    phone: string;
    organization: string;
    subject: string;
    message: string;
    preferred_contact_method: string;
}>({
    service_id: props.service.id,
    name: '',
    email: '',
    phone: '',
    organization: '',
    subject: `Service enquiry: ${props.service.title}`,
    message: '',
    preferred_contact_method: '',
});

const submit = () => {
    form.post(`/services/${props.service.id}/enquiries`, {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head :title="`${service.title} | PlasyProject Hub`">
        <meta
            name="description"
            :content="service.short_description ?? service.title"
        />
    </Head>

    <div class="min-h-screen bg-[#FAF9F6] text-[#17233B]">
        <PublicNavigation />

        <main>
            <article class="px-6 pt-12 pb-16 lg:px-10 lg:pt-16">
                <div class="mx-auto max-w-4xl">
                    <Link
                        href="/services"
                        class="mb-10 inline-flex items-center gap-2 text-sm font-semibold text-[#17233B]/60 transition hover:text-[#B18A45]"
                    >
                        <span aria-hidden="true">←</span>
                        Back to all services
                    </Link>

                    <div class="mb-6 flex flex-wrap items-center gap-3 text-xs">
                        <span
                            v-if="service.category"
                            class="rounded-full bg-[#F4F0E7] px-4 py-2 text-xs font-semibold text-[#8B6B32]"
                        >
                            {{ service.category.name }}
                        </span>
                        <span
                            v-if="service.is_featured"
                            class="rounded-full bg-amber-100 px-4 py-2 text-xs font-semibold text-amber-700"
                        >
                            Featured
                        </span>
                    </div>

                    <div class="mb-7 h-1 w-14 rounded-full bg-[#B18A45]"></div>

                    <h1 class="text-4xl leading-tight font-bold md:text-5xl">
                        {{ service.title }}
                    </h1>

                    <p
                        v-if="service.short_description"
                        class="mt-6 text-lg leading-8 text-[#17233B]/70"
                    >
                        {{ service.short_description }}
                    </p>

                    <div
                        v-if="service.cover_image_url"
                        class="mt-10 overflow-hidden rounded-2xl border border-[#17233B]/10"
                    >
                        <img
                            :src="service.cover_image_url"
                            :alt="service.title"
                            class="h-80 w-full object-cover"
                            loading="lazy"
                        />
                    </div>

                    <section v-if="service.description" class="mt-12">
                        <h2 class="mb-4 text-2xl font-bold">
                            About This Service
                        </h2>
                        <div
                            class="prose prose-lg max-w-none leading-7 whitespace-pre-line text-[#17233B]/70"
                        >
                            {{ service.description }}
                        </div>
                    </section>

                    <section
                        v-if="
                            service.what_offers ||
                            service.problems_addressed ||
                            service.target_audience
                        "
                        class="mt-12 grid gap-8 lg:grid-cols-3"
                    >
                        <div
                            v-if="service.what_offers"
                            class="rounded-2xl border border-[#17233B]/10 bg-white p-7"
                        >
                            <h3 class="mb-3 text-lg font-bold">
                                What It Offers
                            </h3>
                            <p
                                class="text-sm leading-7 whitespace-pre-line text-[#17233B]/70"
                            >
                                {{ service.what_offers }}
                            </p>
                        </div>

                        <div
                            v-if="service.problems_addressed"
                            class="rounded-2xl border border-[#17233B]/10 bg-white p-7"
                        >
                            <h3 class="mb-3 text-lg font-bold">
                                Problems Addressed
                            </h3>
                            <p
                                class="text-sm leading-7 whitespace-pre-line text-[#17233B]/70"
                            >
                                {{ service.problems_addressed }}
                            </p>
                        </div>

                        <div
                            v-if="service.target_audience"
                            class="rounded-2xl border border-[#17233B]/10 bg-white p-7"
                        >
                            <h3 class="mb-3 text-lg font-bold">Who It's For</h3>
                            <p
                                class="text-sm leading-7 whitespace-pre-line text-[#17233B]/70"
                            >
                                {{ service.target_audience }}
                            </p>
                        </div>
                    </section>

                    <section
                        v-if="
                            service.included ||
                            service.deliverables ||
                            service.requirements
                        "
                        class="mt-12 grid gap-8 lg:grid-cols-3"
                    >
                        <div
                            v-if="service.included"
                            class="rounded-2xl border border-[#17233B]/10 bg-white p-7"
                        >
                            <h3 class="mb-3 text-lg font-bold">
                                What Is Included
                            </h3>
                            <p
                                class="text-sm leading-7 whitespace-pre-line text-[#17233B]/70"
                            >
                                {{ service.included }}
                            </p>
                        </div>

                        <div
                            v-if="service.deliverables"
                            class="rounded-2xl border border-[#17233B]/10 bg-white p-7"
                        >
                            <h3 class="mb-3 text-lg font-bold">
                                Deliverables & Outcomes
                            </h3>
                            <p
                                class="text-sm leading-7 whitespace-pre-line text-[#17233B]/70"
                            >
                                {{ service.deliverables }}
                            </p>
                        </div>

                        <div
                            v-if="service.requirements"
                            class="rounded-2xl border border-[#17233B]/10 bg-white p-7"
                        >
                            <h3 class="mb-3 text-lg font-bold">
                                Client Requirements
                            </h3>
                            <p
                                class="text-sm leading-7 whitespace-pre-line text-[#17233B]/70"
                            >
                                {{ service.requirements }}
                            </p>
                        </div>
                    </section>

                    <section
                        v-if="
                            service.estimated_duration ||
                            service.starting_price ||
                            service.external_url ||
                            service.technologies?.length
                        "
                        class="mt-12 rounded-2xl border border-[#17233B]/10 bg-white p-7"
                    >
                        <h2 class="mb-4 text-xl font-bold">
                            Pricing & Additional Information
                        </h2>

                        <div class="grid gap-6 md:grid-cols-2">
                            <div v-if="service.estimated_duration">
                                <p
                                    class="mb-1 text-xs font-bold tracking-wider text-[#B18A45] uppercase"
                                >
                                    Duration
                                </p>
                                <p class="text-sm text-[#17233B]/70">
                                    {{ service.estimated_duration }}
                                </p>
                            </div>

                            <div v-if="service.starting_price">
                                <p
                                    class="mb-1 text-xs font-bold tracking-wider text-[#B18A45] uppercase"
                                >
                                    Starting Price
                                </p>
                                <p class="text-sm text-[#17233B]/70">
                                    {{ service.starting_price }}
                                </p>
                            </div>

                            <div v-if="service.external_url">
                                <p
                                    class="mb-1 text-xs font-bold tracking-wider text-[#B18A45] uppercase"
                                >
                                    External Information
                                </p>
                                <a
                                    :href="service.external_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-sm text-primary underline"
                                >
                                    {{ service.external_url }}
                                </a>
                            </div>

                            <div v-if="service.technologies?.length">
                                <p
                                    class="mb-2 text-xs font-bold tracking-wider text-[#B18A45] uppercase"
                                >
                                    Technologies & Tools
                                </p>
                                <div class="flex flex-wrap gap-2">
                                    <span
                                        v-for="tech in service.technologies"
                                        :key="tech"
                                        class="rounded-full bg-[#F4F0E7] px-3 py-1 text-xs font-semibold text-[#8B6B32]"
                                    >
                                        {{ tech }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section
                        id="enquiry"
                        class="mt-12 rounded-2xl border border-[#17233B]/10 bg-white p-7 sm:p-10"
                    >
                        <h2 class="mb-6 text-xl font-bold">
                            Request This Service
                        </h2>
                        <p class="mb-6 text-sm leading-7 text-[#17233B]/70">
                            Tell us about your needs for
                            <strong>{{ service.title }}</strong>, and we'll get
                            back to you.
                        </p>

                        <div
                            v-if="$page.props.flash?.success"
                            class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800"
                            role="status"
                        >
                            {{ $page.props.flash.success }}
                        </div>

                        <div
                            v-if="(form.errors as any)['service_enquiry']"
                            class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800"
                            role="alert"
                        >
                            {{ (form.errors as any)['service_enquiry'] }}
                        </div>

                        <form @submit.prevent="submit" class="space-y-6">
                            <div class="grid gap-6 md:grid-cols-2">
                                <div>
                                    <label
                                        for="enquiry-name"
                                        class="mb-2 block text-sm font-semibold"
                                    >
                                        Full name
                                    </label>
                                    <input
                                        id="enquiry-name"
                                        v-model="form.name"
                                        type="text"
                                        autocomplete="name"
                                        required
                                        maxlength="120"
                                        class="w-full rounded-xl border border-[#17233B]/15 px-4 py-3 transition outline-none focus:border-[#B18A45] focus:ring-2 focus:ring-[#B18A45]/15"
                                        placeholder="Your name"
                                    />
                                    <p
                                        v-if="form.errors.name"
                                        class="mt-2 text-sm text-red-600"
                                    >
                                        {{ form.errors.name }}
                                    </p>
                                </div>

                                <div>
                                    <label
                                        for="enquiry-email"
                                        class="mb-2 block text-sm font-semibold"
                                    >
                                        Email address
                                    </label>
                                    <input
                                        id="enquiry-email"
                                        v-model="form.email"
                                        type="email"
                                        autocomplete="email"
                                        required
                                        maxlength="255"
                                        class="w-full rounded-xl border border-[#17233B]/15 px-4 py-3 transition outline-none focus:border-[#B18A45] focus:ring-2 focus:ring-[#B18A45]/15"
                                        placeholder="you@example.com"
                                    />
                                    <p
                                        v-if="form.errors.email"
                                        class="mt-2 text-sm text-red-600"
                                    >
                                        {{ form.errors.email }}
                                    </p>
                                </div>

                                <div>
                                    <label
                                        for="enquiry-phone"
                                        class="mb-2 block text-sm font-semibold"
                                    >
                                        Phone number (optional)
                                    </label>
                                    <input
                                        id="enquiry-phone"
                                        v-model="form.phone"
                                        type="tel"
                                        maxlength="50"
                                        class="w-full rounded-xl border border-[#17233B]/15 px-4 py-3 transition outline-none focus:border-[#B18A45] focus:ring-2 focus:ring-[#B18A45]/15"
                                        placeholder="+237 6xx xxx xxx"
                                    />
                                </div>

                                <div>
                                    <label
                                        for="enquiry-organization"
                                        class="mb-2 block text-sm font-semibold"
                                    >
                                        Organization (optional)
                                    </label>
                                    <input
                                        id="enquiry-organization"
                                        v-model="form.organization"
                                        type="text"
                                        maxlength="120"
                                        class="w-full rounded-xl border border-[#17233B]/15 px-4 py-3 transition outline-none focus:border-[#B18A45] focus:ring-2 focus:ring-[#B18A45]/15"
                                        placeholder="Your organization"
                                    />
                                </div>
                            </div>

                            <div>
                                <label
                                    for="enquiry-subject"
                                    class="mb-2 block text-sm font-semibold"
                                >
                                    Subject
                                </label>
                                <input
                                    id="enquiry-subject"
                                    v-model="form.subject"
                                    type="text"
                                    required
                                    maxlength="180"
                                    class="w-full rounded-xl border border-[#17233B]/15 px-4 py-3 transition outline-none focus:border-[#B18A45] focus:ring-2 focus:ring-[#B18A45]/15"
                                    placeholder="What is your enquiry about?"
                                />
                                <p
                                    v-if="form.errors.subject"
                                    class="mt-2 text-sm text-red-600"
                                >
                                    {{ form.errors.subject }}
                                </p>
                            </div>

                            <div>
                                <label
                                    for="enquiry-preferred-contact"
                                    class="mb-2 block text-sm font-semibold"
                                >
                                    Preferred contact method (optional)
                                </label>
                                <select
                                    id="enquiry-preferred-contact"
                                    v-model="form.preferred_contact_method"
                                    class="w-full rounded-xl border border-[#17233B]/15 bg-white px-4 py-3 transition outline-none focus:border-[#B18A45] focus:ring-2 focus:ring-[#B18A45]/15"
                                >
                                    <option value="">No preference</option>
                                    <option value="email">Email</option>
                                    <option value="phone">
                                        Phone / WhatsApp
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label
                                    for="enquiry-message"
                                    class="mb-2 block text-sm font-semibold"
                                >
                                    Message
                                </label>
                                <textarea
                                    id="enquiry-message"
                                    v-model="form.message"
                                    required
                                    minlength="10"
                                    maxlength="5000"
                                    rows="6"
                                    class="w-full resize-y rounded-xl border border-[#17233B]/15 px-4 py-3 transition outline-none focus:border-[#B18A45] focus:ring-2 focus:ring-[#B18A45]/15"
                                    placeholder="Tell us about your needs for this service..."
                                ></textarea>
                                <p
                                    v-if="form.errors.message"
                                    class="mt-2 text-sm text-red-600"
                                >
                                    {{ form.errors.message }}
                                </p>
                            </div>

                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex w-full items-center justify-center rounded-full bg-[#17233B] px-8 py-4 font-semibold text-white transition hover:bg-[#B18A45] disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto"
                            >
                                {{
                                    form.processing
                                        ? 'Submitting...'
                                        : 'Submit Enquiry'
                                }}
                            </button>

                            <p class="text-xs leading-6 text-[#17233B]/50">
                                Your details will only be used to respond to
                                your enquiry.
                            </p>
                        </form>
                    </section>
                </div>
            </article>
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
