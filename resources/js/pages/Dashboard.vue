<script setup lang="ts">
import { computed, ref } from "vue";
import { Head, Link, router } from "@inertiajs/vue3";
import { dashboard } from "@/routes";
import {
    BookOpen,
    Globe,
    Mail,
    ArrowUpRight,
    Newspaper,
    FolderKanban,
    Layout,
    FileText,
} from "@lucide/vue";

type EnquiryStatus = "new" | "read" | "replied" | "archived";

interface Enquiry {
    id: number;
    name: string;
    email: string;
    category: string;
    subject: string;
    message: string;
    status: EnquiryStatus;
    emailed_at: string | null;
    created_at: string;
}

interface DashboardStats {
    total: number;
    new: number;
    read: number;
    replied: number;
    archived: number;
}

const props = defineProps<{
    enquiries: Enquiry[];
    stats: DashboardStats;
    flash?: {
        success?: string | null;
    };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: "Dashboard",
                href: dashboard(),
            },
        ],
    },
});

const quickLinks = [
    {
        title: "Learning Management",
        description:
            "Manage courses, categories, lessons and learning resources.",
        href: "/dashboard/learning",
        action: "Manage learning",
        icon: BookOpen,
    },
    {
        title: "Services",
        description:
            "Review the services offered to individuals and organizations.",
        href: "/services",
        action: "View services",
        icon: Globe,
    },
    {
        title: "Service Management",
        description:
            "Create, edit, publish, and manage services and categories.",
        href: "/dashboard/services",
        action: "Manage services",
        icon: Globe,
    },
    {
        title: "Contact",
        description: "Preview the public contact page and enquiry form.",
        href: "/contact",
        action: "View contact page",
        icon: Mail,
    },
    {
        title: "Blog Management",
        description: "Create, edit, publish, and manage articles.",
        href: "/dashboard/blog",
        action: "Manage articles",
        icon: Newspaper,
    },
    {
        title: "Portfolio",
        description: "Create, edit, publish, and manage portfolio projects.",
        href: "/dashboard/portfolio",
        action: "Manage projects",
        icon: FolderKanban,
    },
    {
        title: "Homepage Content",
        description:
            "Manage homepage hero, about, sections and promotional content.",
        href: "/dashboard/homepage",
        action: "Manage homepage",
        icon: Layout,
    },
    {
        title: "Documents &amp; Resources",
        description:
            "Manage professional documents (CV, portfolio), resource library, and categories.",
        href: "/dashboard/documents",
        action: "Manage documents",
        icon: FileText,
    },
];

const search = ref("");
const selectedStatus = ref("all");
const selectedEnquiry = ref<Enquiry | null>(null);
const updatingId = ref<number | null>(null);
const deletingId = ref<number | null>(null);
const enquiryToDelete = ref<Enquiry | null>(null);

const statuses: { value: EnquiryStatus; label: string }[] = [
    { value: "new", label: "New" },
    { value: "read", label: "Read" },
    { value: "replied", label: "Replied" },
    { value: "archived", label: "Archived" },
];

const filteredEnquiries = computed(() => {
    const query = search.value.trim().toLowerCase();

    return props.enquiries.filter((enquiry) => {
        const matchesStatus =
            selectedStatus.value === "all" ||
            enquiry.status === selectedStatus.value;

        const matchesSearch =
            !query ||
            [
                enquiry.name,
                enquiry.email,
                enquiry.category,
                enquiry.subject,
                enquiry.message,
            ].some((value) => value.toLowerCase().includes(query));

        return matchesStatus && matchesSearch;
    });
});

const statisticCards = computed(() => [
    { label: "Total enquiries", value: props.stats.total },
    { label: "New", value: props.stats.new },
    { label: "Read", value: props.stats.read },
    { label: "Replied", value: props.stats.replied },
    { label: "Archived", value: props.stats.archived },
]);

function formatDate(date: string | null): string {
    if (!date) return "Not available";

    const parsed = new Date(date);

    if (Number.isNaN(parsed.getTime())) return "Not available";

    return new Intl.DateTimeFormat("en-GB", {
        dateStyle: "medium",
        timeStyle: "short",
    }).format(parsed);
}

function statusLabel(status: EnquiryStatus): string {
    return statuses.find((item) => item.value === status)?.label ?? status;
}

function updateStatus(enquiry: Enquiry, event: Event) {
    const target = event.target as HTMLSelectElement;
    const status = target.value as EnquiryStatus;

    if (!statuses.some((item) => item.value === status)) return;
    if (status === enquiry.status) return;

    updatingId.value = enquiry.id;

    router.patch(
        `/dashboard/enquiries/${enquiry.id}`,
        { status },
        {
            preserveScroll: true,
            onFinish: () => {
                updatingId.value = null;
            },
        },
    );
}

function deleteEnquiry(enquiry: Enquiry) {
    enquiryToDelete.value = enquiry;
}

function confirmDeleteEnquiry() {
    if (!enquiryToDelete.value) return;

    const enquiry = enquiryToDelete.value;
    deletingId.value = enquiry.id;

    router.delete(`/dashboard/enquiries/${enquiry.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            if (selectedEnquiry.value?.id === enquiry.id) {
                selectedEnquiry.value = null;
            }

            enquiryToDelete.value = null;
        },
        onFinish: () => {
            deletingId.value = null;
        },
    });
}
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-1 flex-col gap-8 p-4 md:p-8">
        <!-- Welcome -->
        <section>
            <p
                class="text-sm font-medium tracking-widest text-muted-foreground uppercase"
            >
                Administration
            </p>

            <h1 class="mt-2 text-2xl font-semibold tracking-tight md:text-3xl">
                Welcome to PlasyProject Hub
            </h1>

            <p
                class="mt-2 max-w-2xl text-sm text-muted-foreground md:text-base"
            >
                Manage and monitor the professional website, portfolio, learning
                resources, services and enquiries.
            </p>
        </section>

        <!-- Success message -->
        <div
            v-if="flash?.success"
            role="status"
            class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-900 dark:bg-green-950 dark:text-green-300"
        >
            {{ flash.success }}
        </div>

        <!-- Website preview -->
        <section class="rounded-xl border border-border bg-card p-5 md:p-6">
            <div
                class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
            >
                <div>
                    <h2 class="text-lg font-semibold">Your website</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Visit the public-facing PlasyProject Hub website.
                    </p>
                </div>

                <Link
                    href="/"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90"
                >
                    Visit website
                    <ArrowUpRight class="size-4" />
                </Link>
            </div>
        </section>

        <!-- Statistics -->
        <section>
            <div class="mb-4">
                <h2 class="text-lg font-semibold">Enquiry overview</h2>
                <p class="mt-1 text-sm text-muted-foreground">
                    A summary of messages submitted through your contact page.
                </p>
            </div>

            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                <div
                    v-for="item in statisticCards"
                    :key="item.label"
                    class="rounded-xl border border-border bg-card p-4"
                >
                    <p class="text-sm text-muted-foreground">
                        {{ item.label }}
                    </p>
                    <p class="mt-2 text-2xl font-semibold tabular-nums">
                        {{ item.value }}
                    </p>
                </div>
            </div>
        </section>

        <!-- Enquiries -->
        <section
            class="overflow-hidden rounded-xl border border-border bg-card"
        >
            <div
                class="flex flex-col gap-4 border-b border-border p-5 md:flex-row md:items-center md:justify-between"
            >
                <div>
                    <h2 class="text-lg font-semibold">Contact enquiries</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Review messages and update their status.
                    </p>
                </div>

                <div class="flex flex-col gap-2 sm:flex-row">
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Search enquiries..."
                        aria-label="Search enquiries"
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring sm:w-56"
                    />

                    <select
                        v-model="selectedStatus"
                        aria-label="Filter by status"
                        class="rounded-lg border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"
                    >
                        <option value="all">All statuses</option>
                        <option
                            v-for="status in statuses"
                            :key="status.value"
                            :value="status.value"
                        >
                            {{ status.label }}
                        </option>
                    </select>
                </div>
            </div>

            <!-- Enquiry detail -->
            <div
                v-if="selectedEnquiry"
                class="border-b border-border bg-muted/30 p-5"
            >
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p
                            class="text-xs font-medium tracking-wider text-muted-foreground uppercase"
                        >
                            Enquiry details
                        </p>
                        <h3 class="mt-1 text-lg font-semibold">
                            {{ selectedEnquiry.subject }}
                        </h3>
                    </div>

                    <button
                        type="button"
                        @click="selectedEnquiry = null"
                        class="rounded-lg border border-border px-3 py-1.5 text-sm hover:bg-muted"
                    >
                        Close
                    </button>
                </div>

                <div class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                    <div>
                        <p class="text-muted-foreground">Sender</p>
                        <p class="font-medium">{{ selectedEnquiry.name }}</p>
                    </div>

                    <div>
                        <p class="text-muted-foreground">Email</p>
                        <a
                            :href="`mailto:${selectedEnquiry.email}`"
                            class="font-medium text-primary hover:underline"
                        >
                            {{ selectedEnquiry.email }}
                        </a>
                    </div>

                    <div>
                        <p class="text-muted-foreground">Category</p>
                        <p class="font-medium">
                            {{ selectedEnquiry.category }}
                        </p>
                    </div>

                    <div>
                        <p class="text-muted-foreground">Submitted</p>
                        <p class="font-medium">
                            {{ formatDate(selectedEnquiry.created_at) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-muted-foreground">Email notification</p>
                        <p class="font-medium">
                            {{
                                selectedEnquiry.emailed_at
                                    ? `Sent ${formatDate(selectedEnquiry.emailed_at)}`
                                    : "Not confirmed as sent"
                            }}
                        </p>
                    </div>

                    <div>
                        <p class="text-muted-foreground">Status</p>
                        <p class="font-medium">
                            {{ statusLabel(selectedEnquiry.status) }}
                        </p>
                    </div>
                </div>

                <div class="mt-5">
                    <p class="text-sm font-medium">Message</p>
                    <p
                        class="mt-2 text-sm leading-7 whitespace-pre-wrap text-muted-foreground"
                    >
                        {{ selectedEnquiry.message }}
                    </p>
                </div>

                <a
                    :href="`mailto:${selectedEnquiry.email}?subject=${encodeURIComponent(`Re: ${selectedEnquiry.subject}`)}`"
                    class="mt-5 inline-flex items-center rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:opacity-90"
                >
                    Reply by email
                </a>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full min-w-212.5 text-left text-sm">
                    <thead class="bg-muted/50 text-muted-foreground">
                        <tr>
                            <th class="px-5 py-3 font-medium">Sender</th>
                            <th class="px-5 py-3 font-medium">Subject</th>
                            <th class="px-5 py-3 font-medium">Category</th>
                            <th class="px-5 py-3 font-medium">Date</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 text-right font-medium">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-border">
                        <tr
                            v-for="enquiry in filteredEnquiries"
                            :key="enquiry.id"
                            class="hover:bg-muted/30"
                        >
                            <td class="px-5 py-4">
                                <p class="font-medium">{{ enquiry.name }}</p>
                                <p class="mt-1 text-xs text-muted-foreground">
                                    {{ enquiry.email }}
                                </p>
                            </td>

                            <td class="max-w-64 px-5 py-4">
                                <p class="truncate font-medium">
                                    {{ enquiry.subject }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-muted-foreground">
                                {{ enquiry.category }}
                            </td>

                            <td
                                class="px-5 py-4 whitespace-nowrap text-muted-foreground"
                            >
                                {{ formatDate(enquiry.created_at) }}
                            </td>

                            <td class="px-5 py-4">
                                <select
                                    :value="enquiry.status"
                                    :disabled="updatingId === enquiry.id"
                                    @change="updateStatus(enquiry, $event)"
                                    :aria-label="`Update status for ${enquiry.subject}`"
                                    class="rounded-lg border border-input bg-background px-2 py-1.5 text-xs disabled:opacity-50"
                                >
                                    <option
                                        v-for="status in statuses"
                                        :key="status.value"
                                        :value="status.value"
                                    >
                                        {{ status.label }}
                                    </option>
                                </select>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <button
                                        type="button"
                                        @click="selectedEnquiry = enquiry"
                                        class="rounded-lg border border-border px-3 py-1.5 text-xs font-medium hover:bg-muted"
                                    >
                                        View
                                    </button>

                                    <button
                                        type="button"
                                        @click="deleteEnquiry(enquiry)"
                                        :disabled="deletingId === enquiry.id"
                                        class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 disabled:opacity-50 dark:border-red-900 dark:hover:bg-red-950"
                                    >
                                        {{
                                            deletingId === enquiry.id
                                                ? "Deleting..."
                                                : "Delete"
                                        }}
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr v-if="filteredEnquiries.length === 0">
                            <td
                                colspan="6"
                                class="px-5 py-12 text-center text-muted-foreground"
                            >
                                <p class="font-medium">No enquiries found</p>
                                <p class="mt-1 text-xs">
                                    Try changing your search or status filter.
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                class="border-t border-border px-5 py-3 text-xs text-muted-foreground"
            >
                Showing {{ filteredEnquiries.length }} of
                {{ props.enquiries.length }} recently loaded enquiries.
            </div>
        </section>

        <!-- Quick access -->
        <section>
            <div class="mb-4">
                <h2 class="text-lg font-semibold">Quick access</h2>
                <p class="mt-1 text-sm text-muted-foreground">
                    Preview the main sections of your website.
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <Link
                    v-for="item in quickLinks"
                    :key="item.title"
                    :href="item.href"
                    class="group rounded-xl border border-border bg-card p-5 transition hover:border-primary/50 hover:shadow-sm"
                >
                    <div class="flex items-center justify-between">
                        <div class="rounded-lg bg-muted p-3">
                            <component
                                :is="item.icon"
                                class="size-5 text-foreground"
                            />
                        </div>

                        <ArrowUpRight
                            class="size-4 text-muted-foreground transition group-hover:translate-x-1 group-hover:-translate-y-1"
                        />
                    </div>

                    <h3 class="mt-5 font-semibold">{{ item.title }}</h3>

                    <p
                        class="mt-2 min-h-12 text-sm leading-6 text-muted-foreground"
                    >
                        {{ item.description }}
                    </p>

                    <p class="mt-4 text-sm font-medium text-primary">
                        {{ item.action }}
                    </p>
                </Link>
            </div>
        </section>
        <!-- Delete confirmation modal -->
        <div
            v-if="enquiryToDelete"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @click.self="enquiryToDelete = null"
        >
            <div
                role="alertdialog"
                aria-modal="true"
                aria-labelledby="delete-dialog-title"
                aria-describedby="delete-dialog-description"
                class="w-full max-w-md rounded-xl border border-border bg-card p-6 shadow-xl"
            >
                <div class="flex items-start gap-4">
                    <div
                        class="flex size-11 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600 dark:bg-red-950"
                    >
                        <span class="text-xl font-semibold">!</span>
                    </div>

                    <div>
                        <h2
                            id="delete-dialog-title"
                            class="text-lg font-semibold"
                        >
                            Delete enquiry?
                        </h2>

                        <p
                            id="delete-dialog-description"
                            class="mt-2 text-sm leading-6 text-muted-foreground"
                        >
                            Are you sure you want to delete the enquiry from
                            <strong class="text-foreground">
                                {{ enquiryToDelete.name }} </strong
                            >? This action cannot be undone.
                        </p>
                    </div>
                </div>

                <div
                    class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end"
                >
                    <button
                        type="button"
                        @click="enquiryToDelete = null"
                        :disabled="deletingId !== null"
                        class="rounded-lg border border-border px-4 py-2.5 text-sm font-medium hover:bg-muted disabled:opacity-50"
                    >
                        Cancel
                    </button>

                    <button
                        type="button"
                        @click="confirmDeleteEnquiry"
                        :disabled="deletingId !== null"
                        class="rounded-lg bg-red-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        {{
                            deletingId !== null
                                ? "Deleting..."
                                : "Yes, delete enquiry"
                        }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
