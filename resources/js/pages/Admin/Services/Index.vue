<script setup lang="ts">
import { Head, Link, router } from "@inertiajs/vue3";
import { toast } from "vue-sonner";
import { useConfirm } from "@/composables/useConfirm";
import {
    Plus,
    Pencil,
    Trash2,
    ExternalLink,
    EyeOff,
    Send,
    Star,
} from "@lucide/vue";

interface Service {
    id: number;
    title: string;
    slug: string;
    short_description: string | null;
    category: { id: number; name: string } | null;
    status: "draft" | "published";
    is_featured: boolean;
    published_at: string | null;
    updated_at: string;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface ServicePagination {
    data: Service[];
    current_page: number;
    last_page: number;
    total: number;
    links: PaginationLink[];
}

defineProps<{
    services: ServicePagination;
    flash?: {
        success?: string | null;
    };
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

async function deleteService(service: Service): Promise<void> {
    const ok = await confirm({
        title: `Delete ${service.title}?`,
        description: 'This action will permanently delete this service. This operation cannot be undone.',
        confirmLabel: 'Delete service',
        destructive: true,
    })

    if (!ok) {
        return
    }

    setLoading(true)
    router.delete(`/dashboard/services/${service.id}`, {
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

function publishService(service: Service) {
    router.post(
        `/dashboard/services/${service.id}/publish`,
        {},
        { preserveScroll: true },
    );
}

function unpublishService(service: Service) {
    router.post(
        `/dashboard/services/${service.id}/unpublish`,
        {},
        { preserveScroll: true },
    );
}

function toggleFeatured(service: Service) {
    router.patch(
        `/dashboard/services/${service.id}/featured`,
        {},
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head title="Service Management" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-foreground">
                    Service Management
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Create, edit, publish and manage services.
                </p>
            </div>

            <Link
                href="/dashboard/services/create"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90"
            >
                <Plus class="size-4" />
                Create service
            </Link>
        </div>

        <div
            v-if="flash?.success"
            class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800"
        >
            {{ flash.success }}
        </div>

        <div class="rounded-xl border border-sidebar-border bg-card">
            <div
                class="flex items-center justify-between border-b border-sidebar-border p-5"
            >
                <div>
                    <h2 class="font-semibold text-foreground">All services</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        {{ services.total }} services in total
                    </p>
                </div>
            </div>

            <div
                v-if="services.data.length === 0"
                class="px-6 py-16 text-center"
            >
                <h3 class="font-semibold text-foreground">No services yet</h3>
                <p class="mt-2 text-sm text-muted-foreground">
                    Create your first service to get started.
                </p>
                <Link
                    href="/dashboard/services/create"
                    class="mt-5 inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground"
                >
                    <Plus class="size-4" />
                    Create your first service
                </Link>
            </div>

            <table class="w-full text-sm" v-else>
                <thead class="border-b border-sidebar-border bg-muted/40">
                    <tr>
                        <th class="px-5 py-3 font-medium">Title</th>
                        <th class="px-5 py-3 font-medium">Category</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium">Featured</th>
                        <th class="px-5 py-3 font-medium">Updated</th>
                        <th class="px-5 py-3 text-right font-medium">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border">
                    <tr
                        v-for="service in services.data"
                        :key="service.id"
                        class="group"
                    >
                        <td class="px-5 py-4">
                            <p class="font-medium text-foreground">
                                {{ service.title }}
                            </p>
                            <p class="mt-0.5 text-xs text-muted-foreground">
                                /services/{{ service.slug }}
                            </p>
                        </td>
                        <td class="px-5 py-4 text-muted-foreground">
                            {{ service.category?.name || "Uncategorized" }}
                        </td>
                        <td class="px-5 py-4">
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
                        </td>
                        <td class="px-5 py-4">
                            <span
                                class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-medium"
                                :class="
                                    service.is_featured
                                        ? 'bg-amber-100 text-amber-700'
                                        : 'bg-muted text-muted-foreground'
                                "
                            >
                                <Star
                                    class="size-3"
                                    :fill="
                                        service.is_featured
                                            ? 'currentColor'
                                            : 'none'
                                    "
                                />
                                {{ service.is_featured ? "Featured" : "" }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-muted-foreground">
                            {{ formatDate(service.updated_at) }}
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-end gap-3">
                                <a
                                    v-if="service.status === 'published'"
                                    :href="`/services/${service.slug}`"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-muted-foreground transition hover:text-foreground"
                                    title="View public service"
                                >
                                    <ExternalLink class="size-4" />
                                </a>
                                <button
                                    v-if="service.status === 'draft'"
                                    type="button"
                                    @click="publishService(service)"
                                    class="text-muted-foreground transition hover:text-primary"
                                    title="Publish service"
                                >
                                    <Send class="size-4" />
                                </button>
                                <button
                                    v-else
                                    type="button"
                                    @click="unpublishService(service)"
                                    class="text-muted-foreground transition hover:text-foreground"
                                    title="Unpublish service"
                                >
                                    <EyeOff class="size-4" />
                                </button>
                                <button
                                    type="button"
                                    @click="toggleFeatured(service)"
                                    class="text-muted-foreground transition hover:text-amber-600"
                                    title="Toggle featured"
                                >
                                    <Star
                                        class="size-4"
                                        :fill="
                                            service.is_featured
                                                ? 'currentColor'
                                                : 'none'
                                        "
                                    />
                                </button>
                                <Link
                                    :href="`/dashboard/services/${service.id}/edit`"
                                    class="text-muted-foreground transition hover:text-primary"
                                    title="Edit service"
                                >
                                    <Pencil class="size-4" />
                                </Link>
                                <button
                                    type="button"
                                    @click="deleteService(service)"
                                    class="text-muted-foreground transition hover:text-destructive"
                                    title="Delete service"
                                >
                                    <Trash2 class="size-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div
                v-if="services.last_page > 1"
                class="flex flex-wrap items-center gap-2 border-t border-sidebar-border px-5 py-4"
            >
                <template v-for="link in services.links" :key="link.label">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        class="rounded-lg px-3 py-1.5 text-sm transition"
                        :class="
                            link.active
                                ? 'bg-primary text-primary-foreground'
                                : 'text-muted-foreground hover:bg-muted hover:text-foreground'
                        "
                    >
                        {{ link.label }}
                    </Link>
                    <span
                        v-else
                        class="px-3 py-1.5 text-sm text-muted-foreground/50"
                    >
                        {{ link.label }}
                    </span>
                </template>
            </div>
        </div>
    </div>
</template>
