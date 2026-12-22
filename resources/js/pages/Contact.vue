<script setup lang="ts">
import PublicNavigation from "@/components/PublicNavigation.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";

const form = useForm<{
    name: string;
    email: string;
    category: string;
    subject: string;
    message: string;
    contact?: string;
}>({
    name: "",
    email: "",
    category: "Job Opportunity",
    subject: "",
    message: "",
});

const submit = () => {
    form.post("/contact", {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};

const contactDetails = [
    {
        label: "Email",
        value: "plasidussirri@gmail.com",
        href: "mailto:plasidussirri@gmail.com",
    },
    {
        label: "Phone / WhatsApp",
        value: "651 302 697",
        href: "https://wa.me/237651302697",
    },
    {
        label: "Location",
        value: "Yaoundé, Cameroon",
        href: null,
    },
];
</script>

<template>
    <Head title="Contact | PlasyProject Hub" />

    <div class="min-h-screen bg-[#FAF9F6] text-[#17233B]">
        <PublicNavigation />

        <main>
            <!-- Hero -->
            <section
                class="bg-[#17233B] px-6 py-20 text-white lg:px-10 lg:py-28"
            >
                <div class="mx-auto max-w-7xl">
                    <p
                        class="text-sm font-semibold tracking-[0.25em] text-[#D8B978] uppercase"
                    >
                        Contact
                    </p>

                    <h1
                        class="mt-5 max-w-4xl text-4xl leading-tight font-bold md:text-6xl"
                    >
                        Let's start a
                        <span class="text-[#D8B978]">conversation.</span>
                    </h1>

                    <p class="mt-7 max-w-2xl text-lg leading-8 text-white/75">
                        Have a question, an opportunity, or a project that needs
                        structured support? Send an enquiry and let's discuss
                        it.
                    </p>
                </div>
            </section>

            <!-- Contact details and form -->
            <section class="px-6 py-20 lg:px-10">
                <div
                    class="mx-auto grid max-w-7xl gap-14 lg:grid-cols-[0.8fr_1.2fr]"
                >
                    <aside>
                        <p
                            class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                        >
                            Get in Touch
                        </p>

                        <h2 class="mt-4 text-3xl font-bold">
                            We'd like to hear from you.
                        </h2>

                        <p class="mt-5 leading-8 text-[#17233B]/70">
                            Use the contact form or reach out directly through
                            email or WhatsApp. Choose the enquiry category that
                            best describes what you need.
                        </p>

                        <div class="mt-10 space-y-7">
                            <div
                                v-for="detail in contactDetails"
                                :key="detail.label"
                            >
                                <p
                                    class="text-xs font-bold tracking-[0.15em] text-[#B18A45] uppercase"
                                >
                                    {{ detail.label }}
                                </p>

                                <a
                                    v-if="detail.href"
                                    :href="detail.href"
                                    class="mt-2 inline-block text-lg font-semibold hover:text-[#B18A45]"
                                    :target="
                                        detail.href.startsWith('https://')
                                            ? '_blank'
                                            : undefined
                                    "
                                    :rel="
                                        detail.href.startsWith('https://')
                                            ? 'noopener noreferrer'
                                            : undefined
                                    "
                                >
                                    {{ detail.value }}
                                </a>

                                <p v-else class="mt-2 text-lg font-semibold">
                                    {{ detail.value }}
                                </p>
                            </div>
                        </div>

                        <a
                            href="https://wa.me/237651302697"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-10 inline-flex rounded-full border border-[#17233B]/20 px-6 py-3 text-sm font-semibold transition hover:bg-[#17233B] hover:text-white"
                        >
                            Chat on WhatsApp
                        </a>
                    </aside>

                    <div
                        class="rounded-2xl border border-[#17233B]/10 bg-white p-7 shadow-sm md:p-10"
                    >
                        <div class="mb-8">
                            <p
                                class="text-sm font-semibold tracking-[0.2em] text-[#B18A45] uppercase"
                            >
                                Send an Enquiry
                            </p>
                            <h2 class="mt-3 text-2xl font-bold">
                                How can we help?
                            </h2>
                        </div>

                        <div
                            v-if="$page.props.flash?.success"
                            class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800"
                            role="status"
                        >
                            {{ $page.props.flash.success }}
                        </div>

                        <div
                            v-if="form.errors.contact"
                            class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800"
                            role="alert"
                        >
                            {{ form.errors.contact }}
                        </div>

                        <form @submit.prevent="submit" class="space-y-6">
                            <div class="grid gap-6 md:grid-cols-2">
                                <div>
                                    <label
                                        for="name"
                                        class="mb-2 block text-sm font-semibold"
                                    >
                                        Full name
                                    </label>
                                    <input
                                        id="name"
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
                                        for="email"
                                        class="mb-2 block text-sm font-semibold"
                                    >
                                        Email address
                                    </label>
                                    <input
                                        id="email"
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
                            </div>

                            <div>
                                <label
                                    for="category"
                                    class="mb-2 block text-sm font-semibold"
                                >
                                    Enquiry category
                                </label>
                                <select
                                    id="category"
                                    v-model="form.category"
                                    required
                                    class="w-full rounded-xl border border-[#17233B]/15 bg-white px-4 py-3 transition outline-none focus:border-[#B18A45] focus:ring-2 focus:ring-[#B18A45]/15"
                                >
                                    <option>Job Opportunity</option>
                                    <option>Consulting</option>
                                    <option>Training</option>
                                    <option>Mentorship</option>
                                </select>
                                <p
                                    v-if="form.errors.category"
                                    class="mt-2 text-sm text-red-600"
                                >
                                    {{ form.errors.category }}
                                </p>
                            </div>

                            <div>
                                <label
                                    for="subject"
                                    class="mb-2 block text-sm font-semibold"
                                >
                                    Subject
                                </label>
                                <input
                                    id="subject"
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
                                    for="message"
                                    class="mb-2 block text-sm font-semibold"
                                >
                                    Message
                                </label>
                                <textarea
                                    id="message"
                                    v-model="form.message"
                                    required
                                    minlength="10"
                                    maxlength="5000"
                                    rows="6"
                                    class="w-full resize-y rounded-xl border border-[#17233B]/15 px-4 py-3 transition outline-none focus:border-[#B18A45] focus:ring-2 focus:ring-[#B18A45]/15"
                                    placeholder="Tell us a little about what you need..."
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
                                        ? "Submitting..."
                                        : "Submit Enquiry"
                                }}
                            </button>

                            <p class="text-xs leading-6 text-[#17233B]/50">
                                Your details will only be used to respond to
                                your enquiry.
                            </p>
                        </form>
                    </div>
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
