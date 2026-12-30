<script setup lang="ts">
import { Head, Link, router } from "@inertiajs/vue3";
import { toast } from "vue-sonner";
import { useConfirm } from "@/composables/useConfirm";
import {
    ArrowLeft,
    Eye,
    EyeOff,
    Pencil,
    Send,
    Star,
    Trash2,
} from "@lucide/vue";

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
    sort_order: number;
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
    status: "draft" | "published";
    is_featured: boolean;
    published_at: string | null;
    updated_at: string;
}

const props = defineProps<{
    service: Service;
}>();

function formatDate(date: string | null): string {
    if (!date) return "—";

    return new Date(date).toLocaleDateString(undefined, {
        day: "numeric",
        month: "short",
        year: "numeric",
    });
}

const { confirm, setLoading, state } = useConfirm();

async function deleteService(): Promise<void> {
    const ok = await confirm({
        title: `Delete ${props.service.title}?`,
        description: 'This action will permanently delete this service. This operation cannot be undone.',
        confirmLabel: 'Delete service',
        destructive: true,
    })

    if (!ok) {
        return
    }

    setLoading(true)
    router.delete(`/dashboard/services/${props.service.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            setLoading(false)
            state.open = false
            toast.success('Service deleted successfully.')
        },
        onError: () => {
            setLoading(false)
            state.open = false
            toast.error('Unable to delete this service. Please try again.')
        },
    })
}

function publishService() {
    router.post(
        `/dashboard/services/${props.service.id}/publish`,
        {},
        { preserveScroll: true },
    );
}

function unpublishService() {
    router.post(
        `/dashboard/services/${props.service.id}/unpublish`,
        {},
        { preserveScroll: true },
    );
}

function toggleFeatured() {
    router.patch(
        `/dashboard/services/${props.service.id}/featured`,
        {},
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head :title="`${service.title} | Service Management`" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <Link
                    href="/dashboard/services"
                    class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
                >
                    <ArrowLeft class="size-4" />
                    Back to services
                </Link>

                <h1 class="text-2xl font-bold tracking-tight text-foreground">
                    {{ service.title }}
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Service details and management actions.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <Link
                    :href="`/services/${service.slug}`"
                    class="inline-flex items-center gap-2 rounded-lg border border-sidebar-border px-3 py-2 text-sm font-medium transition hover:bg-muted"
                >
                    <Eye class="size-4" />
                    View public service
                </Link>
                <Link
                    :href="`/dashboard/services/${service.id}/edit`"
                    class="inline-flex items-center gap-2 rounded-lg border border-sidebar-border px-3 py-2 text-sm font-medium transition hover:bg-muted"
                >
                    <Pencil class="size-4" />
                    Edit service
                </Link>
                <button
                    v-if="service.status === 'draft'"
                    type="button"
                    @click="publishService"
                    class="inline-flex items-center gap-2 rounded-lg bg-primary px-3 py-2 text-sm font-medium text-primary-foreground transition hover:opacity-90"
                >
                    <Send class="size-4" />
                    Publish
                </button>
                <button
                    v-else
                    type="button"
                    @click="unpublishService"
                    class="inline-flex items-center gap-2 rounded-lg border border-sidebar-border px-3 py-2 text-sm font-medium transition hover:bg-muted"
                >
                    <EyeOff class="size-4" />
                    Unpublish
                </button>
                <button
                    type="button"
                    @click="toggleFeatured"
                    class="inline-flex items-center gap-2 rounded-lg border border-sidebar-border px-3 py-2 text-sm font-medium transition hover:bg-muted"
                    :class="
                        service.is_featured
                            ? 'text-amber-600'
                            : 'text-muted-foreground'
                    "
                >
                    <Star
                        class="size-4"
                        :fill="service.is_featured ? 'currentColor' : 'none'"
                    />
                    {{ service.is_featured ? "Featured" : "Feature" }}
                </button>
                <button
                    type="button"
                    @click="deleteService"
                    class="inline-flex items-center gap-2 rounded-lg border border-destructive/30 px-3 py-2 text-sm font-medium text-destructive transition hover:bg-destructive/10"
                >
                    <Trash2 class="size-4" />
                    Delete service
                </button>
            </div>
        </div>

        <div class="grid gap-8 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <div
                    class="rounded-2xl border border-sidebar-border bg-card p-7"
                >
                    <h2 class="text-lg font-bold text-foreground">
                        Service Information
                    </h2>

                    <dl class="mt-6 divide-y divide-sidebar-border">
                        <div
                            class="flex flex-wrap justify-between py-4 text-sm"
                        >
                            <dt class="text-muted-foreground">Category</dt>
                            <dd class="text-foreground">
                                {{ service.category?.name || "Uncategorized" }}
                            </dd>
                        </div>
                        <div
                            class="flex flex-wrap justify-between py-4 text-sm"
                        >
                            <dt class="text-muted-foreground">Status</dt>
                            <dd class="text-foreground">
                                <span
                                    class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="
                                        service.status === 'published'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-yellow-100 text-yellow-700'
                                    "
                                >
                                    {{
                                        service.status === "published"
                                            ? "Published"
                                            : "Draft"
                                    }}
                                </span>
                            </dd>
                        </div>
                        <div
                            class="flex flex-wrap justify-between py-4 text-sm"
                        >
                            <dt class="text-muted-foreground">Featured</dt>
                            <dd class="text-foreground">
                                {{ service.is_featured ? "Yes" : "No" }}
                            </dd>
                        </div>
                        <div
                            class="flex flex-wrap justify-between py-4 text-sm"
                        >
                            <dt class="text-muted-foreground">Sort order</dt>
                            <dd class="text-foreground">
                                {{ service.sort_order }}
                            </dd>
                        </div>
                        <div
                            class="flex flex-wrap justify-between py-4 text-sm"
                        >
                            <dt class="text-muted-foreground">Published at</dt>
                            <dd class="text-foreground">
                                {{ formatDate(service.published_at) }}
                            </dd>
                        </div>
                        <div
                            class="flex flex-wrap justify-between py-4 text-sm"
                        >
                            <dt class="text-muted-foreground">Updated at</dt>
                            <dd class="text-foreground">
                                {{ formatDate(service.updated_at) }}
                            </dd>
                        </div>
                    </dl>
                </div>

                <div
                    v-if="service.description"
                    class="rounded-2xl border border-sidebar-border bg-card p-7"
                >
                    <h2 class="mb-4 text-lg font-bold text-foreground">
                        Full Description
                    </h2>
                    <div
                        class="prose prose-sm max-w-none leading-7 whitespace-pre-line text-[#17233B]/70"
                    >
                        {{ service.description }}
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div
                    v-if="service.cover_image_url"
                    class="overflow-hidden rounded-2xl border border-sidebar-border"
                >
                    <img
                        :src="service.cover_image_url"
                        :alt="service.title"
                        class="h-64 w-full object-cover"
                    />
                </div>

                <div
                    v-if="
                        service.what_offers ||
                        service.problems_addressed ||
                        service.target_audience
                    "
                    class="rounded-2xl border border-sidebar-border bg-card p-7"
                >
                    <h2 class="mb-4 text-lg font-bold text-foreground">
                        Service Details
                    </h2>

                    <div v-if="service.what_offers" class="mb-6">
                        <p
                            class="mb-2 text-xs font-bold tracking-wider text-[#B18A45] uppercase"
                        >
                            What It Offers
                        </p>
                        <p
                            class="text-sm leading-7 whitespace-pre-line text-[#17233B]/70"
                        >
                            {{ service.what_offers }}
                        </p>
                    </div>

                    <div v-if="service.problems_addressed" class="mb-6">
                        <p
                            class="mb-2 text-xs font-bold tracking-wider text-[#B18A45] uppercase"
                        >
                            Problems Addressed
                        </p>
                        <p
                            class="text-sm leading-7 whitespace-pre-line text-[#17233B]/70"
                        >
                            {{ service.problems_addressed }}
                        </p>
                    </div>

                    <div v-if="service.target_audience">
                        <p
                            class="mb-2 text-xs font-bold tracking-wider text-[#B18A45] uppercase"
                        >
                            Target Audience
                        </p>
                        <p
                            class="text-sm leading-7 whitespace-pre-line text-[#17233B]/70"
                        >
                            {{ service.target_audience }}
                        </p>
                    </div>
                </div>

                <div
                    v-if="
                        service.included ||
                        service.deliverables ||
                        service.requirements
                    "
                    class="rounded-2xl border border-sidebar-border bg-card p-7"
                >
                    <h2 class="mb-4 text-lg font-bold text-foreground">
                        Included & Deliverables
                    </h2>

                    <div v-if="service.included" class="mb-6">
                        <p
                            class="mb-2 text-xs font-bold tracking-wider text-[#B18A45] uppercase"
                        >
                            What Is Included
                        </p>
                        <p
                            class="text-sm leading-7 whitespace-pre-line text-[#17233B]/70"
                        >
                            {{ service.included }}
                        </p>
                    </div>

                    <div v-if="service.deliverables" class="mb-6">
                        <p
                            class="mb-2 text-xs font-bold tracking-wider text-[#B18A45] uppercase"
                        >
                            Deliverables & Outcomes
                        </p>
                        <p
                            class="text-sm leading-7 whitespace-pre-line text-[#17233B]/70"
                        >
                            {{ service.deliverables }}
                        </p>
                    </div>

                    <div v-if="service.requirements">
                        <p
                            class="mb-2 text-xs font-bold tracking-wider text-[#B18A45] uppercase"
                        >
                            Client Requirements
                        </p>
                        <p
                            class="text-sm leading-7 whitespace-pre-line text-[#17233B]/70"
                        >
                            {{ service.requirements }}
                        </p>
                    </div>
                </div>

                <div
                    v-if="
                        service.estimated_duration ||
                        service.starting_price ||
                        service.external_url ||
                        service.technologies?.length
                    "
                    class="rounded-2xl border border-sidebar-border bg-card p-7"
                >
                    <h2 class="mb-4 text-lg font-bold text-foreground">
                        Pricing & Additional Info
                    </h2>

                    <div v-if="service.estimated_duration" class="mb-4">
                        <p
                            class="mb-1 text-xs font-bold tracking-wider text-[#B18A45] uppercase"
                        >
                            Duration
                        </p>
                        <p class="text-sm text-[#17233B]/70">
                            {{ service.estimated_duration }}
                        </p>
                    </div>

                    <div v-if="service.starting_price" class="mb-4">
                        <p
                            class="mb-1 text-xs font-bold tracking-wider text-[#B18A45] uppercase"
                        >
                            Starting Price
                        </p>
                        <p class="text-sm text-[#17233B]/70">
                            {{ service.starting_price }}
                        </p>
                    </div>

                    <div v-if="service.external_url" class="mb-4">
                        <p
                            class="mb-1 text-xs font-bold tracking-wider text-[#B18A45] uppercase"
                        >
                            External Link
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
            </div>
        </div>
    </div>
</template>
