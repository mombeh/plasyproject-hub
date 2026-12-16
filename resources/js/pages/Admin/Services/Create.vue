<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save, Send, X, Image as ImageIcon } from '@lucide/vue';

interface CategoryOption {
    id: number;
    name: string;
    slug: string;
}

const props = defineProps<{
    categories: CategoryOption[];
}>();

const technologiesInput = ref('');

const form = useForm<{
    title: string;
    slug: string;
    service_category_id: number | null;
    short_description: string;
    description: string;
    cover_image: File | null;
    remove_cover_image: boolean;
    sort_order: number | null;
    what_offers: string;
    problems_addressed: string;
    target_audience: string;
    included: string;
    deliverables: string;
    requirements: string;
    estimated_duration: string;
    technologies: string[];
    starting_price: string;
    external_url: string;
    status: 'draft' | 'published';
    is_featured: boolean;
    published_at: string;
}>({
    title: '',
    slug: '',
    service_category_id: null,
    short_description: '',
    description: '',
    cover_image: null,
    remove_cover_image: false,
    sort_order: null,
    what_offers: '',
    problems_addressed: '',
    target_audience: '',
    included: '',
    deliverables: '',
    requirements: '',
    estimated_duration: '',
    technologies: [],
    starting_price: '',
    external_url: '',
    status: 'draft',
    is_featured: false,
    published_at: '',
});

const coverImagePreview = ref<string | null>(null);

function toDatetimeLocalValue(date: string | null): string {
    if (!date) return '';

    const parsed = new Date(date);
    const pad = (value: number) => String(value).padStart(2, '0');

    return `${parsed.getFullYear()}-${pad(parsed.getMonth() + 1)}-${pad(parsed.getDate())}T${pad(parsed.getHours())}:${pad(parsed.getMinutes())}`;
}

function handleCoverImageChange(event: Event) {
    const input = event.target as HTMLInputElement;
    if (input.files && input.files[0]) {
        form.cover_image = input.files[0];
        form.remove_cover_image = false;
        coverImagePreview.value = URL.createObjectURL(input.files[0]);
    }
}

function removeCoverImage() {
    form.cover_image = null;
    form.remove_cover_image = true;
    coverImagePreview.value = null;
}

function submit(status: 'draft' | 'published') {
    form.status = status;
    form.technologies = technologiesInput.value
        .split(',')
        .map((technology) => technology.trim())
        .filter(Boolean);

    form.post('/dashboard/services', {
        forceFormData: true,
    });
}

const inputClass =
    'w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary';
</script>

<template>
    <Head title="Create Service" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div>
            <Link
                href="/dashboard/services"
                class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Back to services
            </Link>

            <h1 class="text-2xl font-bold tracking-tight text-foreground">
                Create Service
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Add a new service, then publish it when ready.
            </p>
        </div>

        <form @submit.prevent="submit('draft')" class="space-y-6">
            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">
                    Basic Information
                </h2>

                <div class="space-y-5">
                    <div>
                        <label
                            for="title"
                            class="mb-2 block text-sm font-medium"
                        >
                            Service title *
                        </label>
                        <input
                            id="title"
                            v-model="form.title"
                            type="text"
                            required
                            maxlength="180"
                            placeholder="e.g. CV & Cover Letter Coaching"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.title"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.title }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="slug"
                            class="mb-2 block text-sm font-medium"
                        >
                            URL slug
                        </label>
                        <input
                            id="slug"
                            v-model="form.slug"
                            type="text"
                            maxlength="200"
                            placeholder="Auto-generated from the title if left blank"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.slug"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.slug }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="service_category_id"
                            class="mb-2 block text-sm font-medium"
                        >
                            Category
                        </label>
                        <select
                            id="service_category_id"
                            v-model="form.service_category_id"
                            :class="inputClass"
                        >
                            <option :value="null">None</option>
                            <option
                                v-for="category in categories"
                                :key="category.id"
                                :value="category.id"
                            >
                                {{ category.name }}
                            </option>
                        </select>
                        <p
                            v-if="form.errors.service_category_id"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.service_category_id }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="short_description"
                            class="mb-2 block text-sm font-medium"
                        >
                            Short description
                        </label>
                        <textarea
                            id="short_description"
                            v-model="form.short_description"
                            rows="3"
                            maxlength="1000"
                            placeholder="A short summary shown in service listings"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.short_description"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.short_description }}
                        </p>
                    </div>
                </div>
            </div>

            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">
                    Service Description
                </h2>

                <div class="space-y-5">
                    <div>
                        <label
                            for="description"
                            class="mb-2 block text-sm font-medium"
                        >
                            Full description *
                        </label>
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="8"
                            maxlength="20000"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.description"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.description }}
                        </p>
                    </div>
                </div>
            </div>

            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">
                    Service Details
                </h2>

                <div class="space-y-5">
                    <div>
                        <label
                            for="what_offers"
                            class="mb-2 block text-sm font-medium"
                        >
                            What the service offers
                        </label>
                        <textarea
                            id="what_offers"
                            v-model="form.what_offers"
                            rows="4"
                            maxlength="10000"
                            placeholder="Describe what this service provides to the client."
                            :class="inputClass"
                        />
                    </div>

                    <div>
                        <label
                            for="problems_addressed"
                            class="mb-2 block text-sm font-medium"
                        >
                            Problems addressed
                        </label>
                        <textarea
                            id="problems_addressed"
                            v-model="form.problems_addressed"
                            rows="4"
                            maxlength="10000"
                            placeholder="What client challenges does this service solve?"
                            :class="inputClass"
                        />
                    </div>

                    <div>
                        <label
                            for="target_audience"
                            class="mb-2 block text-sm font-medium"
                        >
                            Target audience
                        </label>
                        <textarea
                            id="target_audience"
                            v-model="form.target_audience"
                            rows="4"
                            maxlength="10000"
                            placeholder="Who is this service intended for?"
                            :class="inputClass"
                        />
                    </div>
                </div>
            </div>

            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">
                    Included, Deliverables & Requirements
                </h2>

                <div class="space-y-5">
                    <div>
                        <label
                            for="included"
                            class="mb-2 block text-sm font-medium"
                        >
                            What is included
                        </label>
                        <textarea
                            id="included"
                            v-model="form.included"
                            rows="4"
                            maxlength="10000"
                            placeholder="What does the client receive?"
                            :class="inputClass"
                        />
                    </div>

                    <div>
                        <label
                            for="deliverables"
                            class="mb-2 block text-sm font-medium"
                        >
                            Deliverables and outcomes
                        </label>
                        <textarea
                            id="deliverables"
                            v-model="form.deliverables"
                            rows="4"
                            maxlength="10000"
                            placeholder="Expected results or deliverables."
                            :class="inputClass"
                        />
                    </div>

                    <div>
                        <label
                            for="requirements"
                            class="mb-2 block text-sm font-medium"
                        >
                            Requirements from the client
                        </label>
                        <textarea
                            id="requirements"
                            v-model="form.requirements"
                            rows="4"
                            maxlength="10000"
                            placeholder="Information or materials needed from the client before starting."
                            :class="inputClass"
                        />
                    </div>
                </div>
            </div>

            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">
                    Pricing & Duration
                </h2>

                <div class="space-y-5">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label
                                for="estimated_duration"
                                class="mb-2 block text-sm font-medium"
                            >
                                Estimated duration
                            </label>
                            <input
                                id="estimated_duration"
                                v-model="form.estimated_duration"
                                type="text"
                                maxlength="100"
                                placeholder="e.g. 2 hours, 1 week"
                                :class="inputClass"
                            />
                        </div>

                        <div>
                            <label
                                for="starting_price"
                                class="mb-2 block text-sm font-medium"
                            >
                                Starting price (optional)
                            </label>
                            <input
                                id="starting_price"
                                v-model="form.starting_price"
                                type="text"
                                maxlength="100"
                                placeholder="e.g. From $150 / Contact for quote"
                                :class="inputClass"
                            />
                            <p class="mt-1 text-xs text-muted-foreground">
                                Leave blank if pricing requires discussion.
                            </p>
                        </div>
                    </div>

                    <div>
                        <label
                            for="external_url"
                            class="mb-2 block text-sm font-medium"
                        >
                            External information link (optional)
                        </label>
                        <input
                            id="external_url"
                            v-model="form.external_url"
                            type="url"
                            maxlength="2048"
                            placeholder="https://example.com/service-details"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.external_url"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.external_url }}
                        </p>
                    </div>
                </div>
            </div>

            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">Cover Image</h2>

                <div class="space-y-5">
                    <div>
                        <label
                            for="cover_image"
                            class="mb-2 block text-sm font-medium"
                        >
                            Cover image (optional)
                        </label>
                        <div
                            class="rounded-lg border border-dashed border-input bg-muted/30 p-5 text-center"
                        >
                            <input
                                id="cover_image"
                                type="file"
                                accept="image/*"
                                class="mx-auto block text-sm"
                                @change="handleCoverImageChange"
                            />
                            <p class="mt-2 text-xs text-muted-foreground">
                                Max 2 MB. JPG, PNG, GIF, WebP.
                            </p>
                            <div
                                v-if="coverImagePreview"
                                class="mt-4 inline-flex items-center gap-2 rounded-full bg-background px-3 py-1.5 text-xs font-medium"
                            >
                                <img
                                    :src="coverImagePreview"
                                    alt="Preview"
                                    class="size-6 rounded-full"
                                />
                                <span>{{ form.cover_image?.name }}</span>
                                <button
                                    type="button"
                                    class="text-muted-foreground transition hover:text-destructive"
                                    title="Remove selected image"
                                    @click="removeCoverImage"
                                >
                                    <X class="size-3.5" />
                                </button>
                            </div>
                        </div>
                        <p
                            v-if="form.errors.cover_image"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.cover_image }}
                        </p>
                    </div>
                </div>
            </div>

            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">
                    Publishing Settings
                </h2>

                <div class="space-y-5">
                    <div class="flex items-center gap-3">
                        <input
                            id="status"
                            v-model="form.status"
                            type="radio"
                            value="draft"
                            class="rounded border-input bg-background text-primary focus:ring-primary"
                        />
                        <label for="status" class="text-sm font-medium">
                            Save as draft
                        </label>
                    </div>

                    <div class="flex items-center gap-3">
                        <input
                            id="status-published"
                            v-model="form.status"
                            type="radio"
                            value="published"
                            class="rounded border-input bg-background text-primary focus:ring-primary"
                        />
                        <label
                            for="status-published"
                            class="text-sm font-medium"
                        >
                            Publish now
                        </label>
                    </div>

                    <div class="flex items-center gap-3">
                        <input
                            id="is_featured"
                            v-model="form.is_featured"
                            type="checkbox"
                            class="rounded border-input bg-background text-primary focus:ring-primary"
                        />
                        <label for="is_featured" class="text-sm font-medium">
                            Mark as featured
                        </label>
                    </div>

                    <div>
                        <label
                            for="published_at"
                            class="mb-2 block text-sm font-medium"
                        >
                            Publication date/time
                        </label>
                        <input
                            id="published_at"
                            v-model="form.published_at"
                            type="datetime-local"
                            :class="inputClass"
                        />
                        <p class="mt-1 text-xs text-muted-foreground">
                            If publishing now and no date is set, the current
                            time will be used.
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:opacity-50"
                >
                    <Save class="size-4" />
                    Save as draft
                </button>
                <button
                    type="button"
                    :disabled="form.processing"
                    @click="submit('published')"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-sidebar-border bg-card px-4 py-2.5 text-sm font-medium transition hover:bg-muted disabled:opacity-50"
                >
                    <Send class="size-4" />
                    Publish service
                </button>
            </div>
        </form>
    </div>
</template>
