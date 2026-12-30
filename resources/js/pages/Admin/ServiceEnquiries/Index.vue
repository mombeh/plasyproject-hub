<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import { useConfirm } from '@/composables/useConfirm';
import { ArrowLeft, Mail, Trash2 } from '@lucide/vue';

interface ServiceEnquiry {
    id: number;
    name: string;
    email: string;
    phone: string | null;
    organization: string | null;
    subject: string;
    message: string;
    preferred_contact_method: string | null;
    status: string;
    service: { id: number; title: string; slug: string } | null;
    created_at: string;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface ServiceEnquiryPagination {
    data: ServiceEnquiry[];
    current_page: number;
    last_page: number;
    total: number;
    links: PaginationLink[];
}

defineProps<{
    enquiries: ServiceEnquiryPagination;
    flash?: {
        success?: string | null;
    };
}>();

function formatDate(date: string | null): string {
    if (!date) return '—';

    return new Date(date).toLocaleDateString(undefined, {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}

function statusBadgeClass(status: string): string {
    const classes: Record<string, string> = {
        new: 'bg-yellow-100 text-yellow-700',
        read: 'bg-blue-100 text-blue-700',
        in_progress: 'bg-indigo-100 text-indigo-700',
        replied: 'bg-green-100 text-green-700',
        closed: 'bg-gray-100 text-gray-700',
    };

    return classes[status] ?? 'bg-muted text-muted-foreground';
}

const { confirm, setLoading, state } = useConfirm();

async function deleteEnquiry(enquiry: ServiceEnquiry): Promise<void> {
    const ok = await confirm({
        title: `Delete enquiry "${enquiry.subject}"?`,
        description: 'This action will permanently delete this enquiry. This operation cannot be undone.',
        confirmLabel: 'Delete enquiry',
        destructive: true,
    })

    if (!ok) {
        return
    }

    setLoading(true)
    router.delete(`/dashboard/service-enquiries/${enquiry.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            setLoading(false)
            state.open = false
            toast.success('Enquiry deleted successfully.')
        },
        onError: () => {
            setLoading(false)
            state.open = false
            toast.error('Unable to delete this enquiry. Please try again.')
        },
    })
}

function updateStatus(enquiry: ServiceEnquiry, status: string) {
    router.patch(
        `/dashboard/service-enquiries/${enquiry.id}`,
        { status },
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head title="Service Enquiries" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div>
            <Link
                href="/dashboard/learning"
                class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Back to dashboard
            </Link>

            <h1 class="text-2xl font-bold tracking-tight text-foreground">
                Service Enquiries
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Manage enquiries submitted for specific services.
            </p>
        </div>

        <div
            v-if="flash?.success"
            class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800"
        >
            {{ flash.success }}
        </div>

        <div
            class="overflow-hidden rounded-xl border border-sidebar-border bg-card"
        >
            <table class="w-full text-sm">
                <thead class="border-b border-sidebar-border bg-muted/40">
                    <tr>
                        <th class="px-5 py-3 font-medium">Visitor</th>
                        <th class="px-5 py-3 font-medium">Service</th>
                        <th class="px-5 py-3 font-medium">Subject</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium">Date</th>
                        <th class="px-5 py-3 text-right font-medium">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border">
                    <tr v-for="enquiry in enquiries.data" :key="enquiry.id">
                        <td class="px-5 py-4">
                            <p class="font-medium text-foreground">
                                {{ enquiry.name }}
                            </p>
                            <p class="mt-0.5 text-sm text-muted-foreground">
                                {{ enquiry.email }}
                            </p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-medium text-foreground">
                                {{
                                    enquiry.service?.title ||
                                    'Service no longer available'
                                }}
                            </p>
                            <p class="mt-0.5 text-xs text-muted-foreground">
                                {{ enquiry.service?.slug || '—' }}
                            </p>
                        </td>
                        <td class="px-5 py-4 text-muted-foreground">
                            {{ enquiry.subject }}
                        </td>
                        <td class="px-5 py-4">
                            <span
                                class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium"
                                :class="statusBadgeClass(enquiry.status)"
                            >
                                {{
                                    enquiry.status.charAt(0).toUpperCase() +
                                    enquiry.status.slice(1)
                                }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-muted-foreground">
                            {{ formatDate(enquiry.created_at) }}
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-end gap-3">
                                <Link
                                    :href="`/dashboard/service-enquiries/${enquiry.id}`"
                                    class="text-muted-foreground transition hover:text-primary"
                                    title="View enquiry"
                                >
                                    <Mail class="size-4" />
                                </Link>
                                <select
                                    v-model="enquiry.status"
                                    @change="
                                        updateStatus(
                                            enquiry,
                                            ($event.target as HTMLSelectElement)
                                                .value,
                                        )
                                    "
                                    class="rounded border border-input bg-background px-2 py-1.5 text-xs outline-none focus:border-primary"
                                >
                                    <option value="new">New</option>
                                    <option value="read">Read</option>
                                    <option value="in_progress">
                                        In Progress
                                    </option>
                                    <option value="replied">Replied</option>
                                    <option value="closed">Closed</option>
                                </select>
                                <button
                                    type="button"
                                    @click="deleteEnquiry(enquiry)"
                                    class="text-muted-foreground transition hover:text-destructive"
                                    title="Delete enquiry"
                                >
                                    <Trash2 class="size-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="enquiries.data.length === 0">
                        <td
                            colspan="6"
                            class="px-5 py-12 text-center text-muted-foreground"
                        >
                            No service enquiries yet.
                        </td>
                    </tr>
                </tbody>
            </table>

            <div
                v-if="enquiries.last_page > 1"
                class="flex flex-wrap items-center gap-2 border-t border-sidebar-border px-5 py-4"
            >
                <template v-for="link in enquiries.links" :key="link.label">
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
