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
    updated_at: string;
}

const props = defineProps<{
    enquiry: ServiceEnquiry;
}>();

function formatDate(date: string | null): string {
    if (!date) return '—';

    return new Date(date).toLocaleDateString(undefined, {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}

const { confirm, setLoading, state } = useConfirm();

async function deleteEnquiry(): Promise<void> {
    const ok = await confirm({
        title: `Delete enquiry "${props.enquiry.subject}"?`,
        description: 'This action will permanently delete this enquiry. This operation cannot be undone.',
        confirmLabel: 'Delete enquiry',
        destructive: true,
    })

    if (!ok) {
        return
    }

    setLoading(true)
    router.delete(`/dashboard/service-enquiries/${props.enquiry.id}`, {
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

function updateStatus(status: string) {
    router.patch(
        `/dashboard/service-enquiries/${props.enquiry.id}`,
        { status },
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head :title="`Enquiry: ${enquiry.subject}`" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
        >
            <div>
                <Link
                    href="/dashboard/service-enquiries"
                    class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
                >
                    <ArrowLeft class="size-4" />
                    Back to enquiries
                </Link>

                <h1 class="text-2xl font-bold tracking-tight text-foreground">
                    Service Enquiry
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    View and manage enquiry details.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <select
                    v-model="enquiry.status"
                    @change="
                        updateStatus(($event.target as HTMLSelectElement).value)
                    "
                    class="rounded border border-input bg-background px-3 py-2 text-sm outline-none focus:border-primary"
                >
                    <option value="new">New</option>
                    <option value="read">Read</option>
                    <option value="in_progress">In Progress</option>
                    <option value="replied">Replied</option>
                    <option value="closed">Closed</option>
                </select>
                <button
                    type="button"
                    @click="deleteEnquiry"
                    class="inline-flex items-center gap-2 rounded-lg border border-destructive/30 px-3 py-2 text-sm font-medium text-destructive transition hover:bg-destructive/10"
                >
                    <Trash2 class="size-4" />
                    Delete enquiry
                </button>
            </div>
        </div>

        <div class="grid gap-8 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <div
                    class="rounded-2xl border border-sidebar-border bg-card p-7"
                >
                    <h2 class="mb-4 text-lg font-bold text-foreground">
                        Enquiry Details
                    </h2>

                    <dl class="divide-y divide-sidebar-border">
                        <div
                            class="flex flex-wrap justify-between py-4 text-sm"
                        >
                            <dt class="text-muted-foreground">Name</dt>
                            <dd class="text-foreground">{{ enquiry.name }}</dd>
                        </div>
                        <div
                            class="flex flex-wrap justify-between py-4 text-sm"
                        >
                            <dt class="text-muted-foreground">Email</dt>
                            <dd class="text-foreground">
                                <a
                                    :href="`mailto:${enquiry.email}`"
                                    class="text-primary underline"
                                >
                                    {{ enquiry.email }}
                                </a>
                            </dd>
                        </div>
                        <div
                            class="flex flex-wrap justify-between py-4 text-sm"
                        >
                            <dt class="text-muted-foreground">Phone</dt>
                            <dd class="text-foreground">
                                <span
                                    v-if="enquiry.phone"
                                    class="text-foreground"
                                    >{{ enquiry.phone }}</span
                                >
                                <span v-else class="text-muted-foreground"
                                    >Not provided</span
                                >
                            </dd>
                        </div>
                        <div
                            class="flex flex-wrap justify-between py-4 text-sm"
                        >
                            <dt class="text-muted-foreground">Organization</dt>
                            <dd class="text-foreground">
                                <span
                                    v-if="enquiry.organization"
                                    class="text-foreground"
                                    >{{ enquiry.organization }}</span
                                >
                                <span v-else class="text-muted-foreground"
                                    >Not provided</span
                                >
                            </dd>
                        </div>
                        <div
                            class="flex flex-wrap justify-between py-4 text-sm"
                        >
                            <dt class="text-muted-foreground">
                                Preferred contact
                            </dt>
                            <dd class="text-foreground">
                                <span
                                    v-if="enquiry.preferred_contact_method"
                                    class="text-foreground"
                                    >{{
                                        enquiry.preferred_contact_method
                                    }}</span
                                >
                                <span v-else class="text-muted-foreground"
                                    >Not specified</span
                                >
                            </dd>
                        </div>
                        <div
                            class="flex flex-wrap justify-between py-4 text-sm"
                        >
                            <dt class="text-muted-foreground">Service</dt>
                            <dd class="text-foreground">
                                <span
                                    v-if="enquiry.service"
                                    class="text-foreground"
                                    >{{ enquiry.service?.title }}</span
                                >
                                <span v-else class="text-muted-foreground"
                                    >Service no longer available</span
                                >
                                <span
                                    v-if="enquiry.service"
                                    class="ml-2 text-xs text-muted-foreground"
                                >
                                    (/services/{{ enquiry.service.slug }})
                                </span>
                            </dd>
                        </div>
                        <div
                            class="flex flex-wrap justify-between py-4 text-sm"
                        >
                            <dt class="text-muted-foreground">Subject</dt>
                            <dd class="font-medium text-foreground">
                                {{ enquiry.subject }}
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
                                        enquiry.status === 'new'
                                            ? 'bg-yellow-100 text-yellow-700'
                                            : enquiry.status === 'read'
                                              ? 'bg-blue-100 text-blue-700'
                                              : enquiry.status === 'in_progress'
                                                ? 'bg-indigo-100 text-indigo-700'
                                                : enquiry.status === 'replied'
                                                  ? 'bg-green-100 text-green-700'
                                                  : 'bg-gray-100 text-gray-700'
                                    "
                                >
                                    {{
                                        enquiry.status.charAt(0).toUpperCase() +
                                        enquiry.status.slice(1)
                                    }}
                                </span>
                            </dd>
                        </div>
                        <div
                            class="flex flex-wrap justify-between py-4 text-sm"
                        >
                            <dt class="text-muted-foreground">Received</dt>
                            <dd class="text-foreground">
                                {{ formatDate(enquiry.created_at) }}
                            </dd>
                        </div>
                    </dl>
                </div>

                <div
                    class="rounded-2xl border border-sidebar-border bg-card p-7"
                >
                    <h2 class="mb-4 text-lg font-bold text-foreground">
                        Message
                    </h2>
                    <div
                        class="prose prose-sm max-w-none leading-7 whitespace-pre-line text-[#17233B]/70"
                    >
                        {{ enquiry.message }}
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl bg-[#17233B] p-7 text-white">
                    <h2 class="mb-3 text-lg font-bold">Contact Visitor</h2>
                    <p class="mb-4 text-sm leading-7 text-white/70">
                        Use the contact details below to respond to this service
                        enquiry.
                    </p>

                    <a
                        :href="`mailto:${enquiry.email}`"
                        class="mb-3 inline-flex items-center gap-2 rounded-lg border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-semibold transition hover:bg-white/20"
                    >
                        <Mail class="size-4" />
                        Email {{ enquiry.name }}
                    </a>

                    <a
                        v-if="enquiry.phone"
                        :href="`https://wa.me/${enquiry.phone.replace(/\s/g, '')}`"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-lg border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-semibold transition hover:bg-white/20"
                    >
                        <span class="size-4">📱</span>
                        Call / WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</template>
