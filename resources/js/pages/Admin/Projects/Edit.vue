<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save, Send, X, Image as ImageIcon } from '@lucide/vue';

interface Project {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    description: string | null;
    featured_image: string | null;
    featured_image_url: string | null;
    gallery: string[] | null;
    category: string | null;
    technologies: string[] | null;
    problem: string | null;
    objectives: string | null;
    approach: string | null;
    responsibilities: string | null;
    results: string | null;
    lessons_learned: string | null;
    live_url: string | null;
    github_url: string | null;
    external_url: string | null;
    status: 'draft' | 'published';
    is_featured: boolean;
    published_at: string | null;
}

const props = defineProps<{
    project: Project;
}>();

const technologiesInput = ref((props.project.technologies ?? []).join(', '));

function toDatetimeLocalValue(date: string | null): string {
    if (!date) return '';

    const parsed = new Date(date);
    const pad = (value: number) => String(value).padStart(2, '0');

    return `${parsed.getFullYear()}-${pad(parsed.getMonth() + 1)}-${pad(parsed.getDate())}T${pad(parsed.getHours())}:${pad(parsed.getMinutes())}`;
}

function imageUrl(path: string): string {
    return path.startsWith('http://') || path.startsWith('https://')
        ? path
        : `/storage/${path}`;
}

const form = useForm<{
    title: string;
    slug: string;
    excerpt: string;
    description: string;
    featured_image: File | null;
    remove_featured_image: boolean;
    images: File[];
    removed_images: string[];
    category: string;
    technologies: string[];
    problem: string;
    objectives: string;
    approach: string;
    responsibilities: string;
    results: string;
    lessons_learned: string;
    live_url: string;
    github_url: string;
    external_url: string;
    status: 'draft' | 'published';
    is_featured: boolean;
    published_at: string;
}>({
    title: props.project.title,
    slug: props.project.slug,
    excerpt: props.project.excerpt ?? '',
    description: props.project.description ?? '',
    featured_image: null,
    remove_featured_image: false,
    images: [],
    removed_images: [],
    category: props.project.category ?? '',
    technologies: props.project.technologies ?? [],
    problem: props.project.problem ?? '',
    objectives: props.project.objectives ?? '',
    approach: props.project.approach ?? '',
    responsibilities: props.project.responsibilities ?? '',
    results: props.project.results ?? '',
    lessons_learned: props.project.lessons_learned ?? '',
    live_url: props.project.live_url ?? '',
    github_url: props.project.github_url ?? '',
    external_url: props.project.external_url ?? '',
    status: props.project.status,
    is_featured: props.project.is_featured,
    published_at: toDatetimeLocalValue(props.project.published_at),
});

const featuredImagePreview = ref<string | null>(
    props.project.featured_image_url,
);
const galleryPreviews = ref<{ file: File; url: string }[]>([]);

function handleFeaturedImageChange(event: Event) {
    const input = event.target as HTMLInputElement;
    if (input.files && input.files[0]) {
        form.featured_image = input.files[0];
        form.remove_featured_image = false;
        featuredImagePreview.value = URL.createObjectURL(input.files[0]);
    }
}

function removeFeaturedImage() {
    form.featured_image = null;
    form.remove_featured_image = true;
    featuredImagePreview.value = null;
}

function handleGalleryChange(event: Event) {
    const input = event.target as HTMLInputElement;
    if (input.files) {
        for (const file of Array.from(input.files)) {
            galleryPreviews.value.push({
                file,
                url: URL.createObjectURL(file),
            });
        }
        form.images = galleryPreviews.value.map((preview) => preview.file);
    }
}

function removeGalleryImage(index: number) {
    galleryPreviews.value.splice(index, 1);
    form.images = galleryPreviews.value.map((preview) => preview.file);
}

function toggleExistingImage(path: string) {
    const index = form.removed_images.indexOf(path);

    if (index >= 0) {
        form.removed_images.splice(index, 1);
    } else {
        form.removed_images.push(path);
    }
}

function submit(status: 'draft' | 'published') {
    form.status = status;
    form.technologies = technologiesInput.value
        .split(',')
        .map((technology) => technology.trim())
        .filter(Boolean);

    form.transform((data) => ({
        ...data,
        _method: 'put',
    })).post(`/dashboard/portfolio/${props.project.id}`, {
        forceFormData: true,
    });
}

const inputClass =
    'w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary';
</script>

<template>
    <Head :title="`Edit ${project.title}`" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div>
            <Link
                href="/dashboard/portfolio"
                class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Back to projects
            </Link>

            <h1 class="text-2xl font-bold tracking-tight text-foreground">
                Edit Project
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Update "{{ project.title }}".
            </p>
        </div>

        <form @submit.prevent="submit('draft')" class="space-y-6">
            <!-- Basic information -->
            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">
                    Basic information
                </h2>

                <div class="space-y-5">
                    <div>
                        <label
                            for="title"
                            class="mb-2 block text-sm font-medium"
                        >
                            Project title *
                        </label>
                        <input
                            id="title"
                            v-model="form.title"
                            type="text"
                            required
                            maxlength="180"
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
                            for="excerpt"
                            class="mb-2 block text-sm font-medium"
                        >
                            Short description
                        </label>
                        <textarea
                            id="excerpt"
                            v-model="form.excerpt"
                            rows="3"
                            maxlength="1000"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.excerpt"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.excerpt }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="category"
                            class="mb-2 block text-sm font-medium"
                        >
                            Category
                        </label>
                        <input
                            id="category"
                            v-model="form.category"
                            type="text"
                            maxlength="100"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.category"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.category }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="description"
                            class="mb-2 block text-sm font-medium"
                        >
                            Full project description
                        </label>
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="6"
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

            <!-- Case study -->
            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">Case study</h2>

                <div class="space-y-5">
                    <div>
                        <label
                            for="problem"
                            class="mb-2 block text-sm font-medium"
                        >
                            Problem or challenge
                        </label>
                        <textarea
                            id="problem"
                            v-model="form.problem"
                            rows="4"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.problem"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.problem }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="objectives"
                            class="mb-2 block text-sm font-medium"
                        >
                            Project objectives
                        </label>
                        <textarea
                            id="objectives"
                            v-model="form.objectives"
                            rows="4"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.objectives"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.objectives }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="approach"
                            class="mb-2 block text-sm font-medium"
                        >
                            Approach and implementation
                        </label>
                        <textarea
                            id="approach"
                            v-model="form.approach"
                            rows="4"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.approach"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.approach }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="responsibilities"
                            class="mb-2 block text-sm font-medium"
                        >
                            My responsibilities
                        </label>
                        <textarea
                            id="responsibilities"
                            v-model="form.responsibilities"
                            rows="4"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.responsibilities"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.responsibilities }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="results"
                            class="mb-2 block text-sm font-medium"
                        >
                            Results and outcomes
                        </label>
                        <textarea
                            id="results"
                            v-model="form.results"
                            rows="4"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.results"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.results }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="lessons_learned"
                            class="mb-2 block text-sm font-medium"
                        >
                            Lessons learned
                            <span class="text-muted-foreground"
                                >(optional)</span
                            >
                        </label>
                        <textarea
                            id="lessons_learned"
                            v-model="form.lessons_learned"
                            rows="4"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.lessons_learned"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.lessons_learned }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Technologies and links -->
            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">
                    Technologies and tools
                </h2>

                <div>
                    <label
                        for="technologies"
                        class="mb-2 block text-sm font-medium"
                    >
                        Technologies and tools used
                    </label>
                    <input
                        id="technologies"
                        v-model="technologiesInput"
                        type="text"
                        placeholder="Trello, Google Workspace, Canva"
                        :class="inputClass"
                    />
                    <p class="mt-1 text-xs text-muted-foreground">
                        Separate technologies with commas. Maximum 20 items.
                    </p>
                    <p
                        v-if="form.errors.technologies"
                        class="mt-1 text-sm text-destructive"
                    >
                        {{ form.errors.technologies }}
                    </p>
                </div>

                <h2 class="mt-8 mb-5 font-semibold text-foreground">
                    Project links
                </h2>

                <div class="space-y-5">
                    <div>
                        <label
                            for="live_url"
                            class="mb-2 block text-sm font-medium"
                        >
                            Live project URL
                        </label>
                        <input
                            id="live_url"
                            v-model="form.live_url"
                            type="url"
                            maxlength="2048"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.live_url"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.live_url }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="github_url"
                            class="mb-2 block text-sm font-medium"
                        >
                            GitHub repository URL
                        </label>
                        <input
                            id="github_url"
                            v-model="form.github_url"
                            type="url"
                            maxlength="2048"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.github_url"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.github_url }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="external_url"
                            class="mb-2 block text-sm font-medium"
                        >
                            Other external URL
                        </label>
                        <input
                            id="external_url"
                            v-model="form.external_url"
                            type="url"
                            maxlength="2048"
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

            <!-- Images -->
            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">Images</h2>

                <div class="space-y-6">
                    <div>
                        <label
                            for="featured_image"
                            class="mb-2 block text-sm font-medium"
                        >
                            Featured image
                        </label>
                        <div class="space-y-3">
                            <div
                                v-if="featuredImagePreview"
                                class="relative aspect-video overflow-hidden rounded-lg bg-muted"
                            >
                                <img
                                    :src="featuredImagePreview"
                                    alt="Featured image preview"
                                    class="h-full w-full object-cover"
                                />
                                <button
                                    type="button"
                                    @click="removeFeaturedImage"
                                    class="absolute top-2 right-2 rounded-full bg-black/50 p-1 text-white transition hover:bg-black/70"
                                    aria-label="Remove featured image"
                                >
                                    <X class="size-4" />
                                </button>
                            </div>

                            <label
                                v-else
                                for="featured_image"
                                class="flex cursor-pointer flex-col items-center justify-center gap-3 rounded-lg border-2 border-dashed border-border bg-muted/50 px-6 py-8 text-center transition hover:border-primary hover:bg-primary/5"
                            >
                                <ImageIcon
                                    class="size-8 text-muted-foreground"
                                />
                                <div>
                                    <p
                                        class="text-sm font-medium text-foreground"
                                    >
                                        Click to upload the featured image
                                    </p>
                                    <p class="text-xs text-muted-foreground">
                                        PNG, JPG, GIF up to 2MB
                                    </p>
                                </div>
                                <input
                                    id="featured_image"
                                    type="file"
                                    accept="image/*"
                                    @change="handleFeaturedImageChange"
                                    class="sr-only"
                                    :disabled="form.processing"
                                />
                            </label>

                            <p class="text-xs text-muted-foreground">
                                Uploading a new image replaces the current one
                                when you save. Removing it deletes the stored
                                image when you save.
                            </p>
                            <p
                                v-if="form.errors.featured_image"
                                class="text-sm text-destructive"
                            >
                                {{ form.errors.featured_image }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <label
                            for="images"
                            class="mb-2 block text-sm font-medium"
                        >
                            Additional project images
                        </label>
                        <div class="space-y-3">
                            <div
                                v-if="project.gallery && project.gallery.length"
                                class="grid grid-cols-2 gap-3 sm:grid-cols-3"
                            >
                                <div
                                    v-for="path in project.gallery"
                                    :key="path"
                                    class="relative aspect-video overflow-hidden rounded-lg bg-muted transition"
                                    :class="
                                        form.removed_images.includes(path)
                                            ? 'opacity-40'
                                            : ''
                                    "
                                >
                                    <img
                                        :src="imageUrl(path)"
                                        alt="Project image"
                                        class="h-full w-full object-cover"
                                    />
                                    <button
                                        type="button"
                                        @click="toggleExistingImage(path)"
                                        class="absolute top-2 right-2 rounded-full bg-black/50 p-1 text-white transition hover:bg-black/70"
                                        :aria-label="
                                            form.removed_images.includes(path)
                                                ? 'Restore image'
                                                : 'Remove image'
                                        "
                                    >
                                        <X class="size-4" />
                                    </button>
                                    <span
                                        v-if="
                                            form.removed_images.includes(path)
                                        "
                                        class="absolute bottom-2 left-2 rounded-full bg-black/60 px-2 py-1 text-xs font-medium text-white"
                                    >
                                        Will be removed
                                    </span>
                                </div>
                            </div>
                            <p
                                v-if="project.gallery && project.gallery.length"
                                class="text-xs text-muted-foreground"
                            >
                                Click the × on an existing image to remove it
                                when you save.
                            </p>

                            <div
                                v-if="galleryPreviews.length"
                                class="grid grid-cols-2 gap-3 sm:grid-cols-3"
                            >
                                <div
                                    v-for="(preview, index) in galleryPreviews"
                                    :key="preview.url"
                                    class="relative aspect-video overflow-hidden rounded-lg bg-muted"
                                >
                                    <img
                                        :src="preview.url"
                                        alt="Project image preview"
                                        class="h-full w-full object-cover"
                                    />
                                    <button
                                        type="button"
                                        @click="removeGalleryImage(index)"
                                        class="absolute top-2 right-2 rounded-full bg-black/50 p-1 text-white transition hover:bg-black/70"
                                        aria-label="Remove image"
                                    >
                                        <X class="size-4" />
                                    </button>
                                </div>
                            </div>

                            <label
                                for="images"
                                class="flex cursor-pointer flex-col items-center justify-center gap-3 rounded-lg border-2 border-dashed border-border bg-muted/50 px-6 py-8 text-center transition hover:border-primary hover:bg-primary/5"
                            >
                                <ImageIcon
                                    class="size-8 text-muted-foreground"
                                />
                                <div>
                                    <p
                                        class="text-sm font-medium text-foreground"
                                    >
                                        Click to upload additional images
                                    </p>
                                    <p class="text-xs text-muted-foreground">
                                        PNG, JPG, GIF up to 2MB each, maximum 5
                                        new images
                                    </p>
                                </div>
                                <input
                                    id="images"
                                    type="file"
                                    accept="image/*"
                                    multiple
                                    @change="handleGalleryChange"
                                    class="sr-only"
                                    :disabled="form.processing"
                                />
                            </label>

                            <p
                                v-if="form.errors.images"
                                class="text-sm text-destructive"
                            >
                                {{ form.errors.images }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Publishing settings -->
            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">
                    Publishing settings
                </h2>

                <div class="space-y-5">
                    <div>
                        <label
                            for="status"
                            class="mb-2 block text-sm font-medium"
                        >
                            Status
                        </label>
                        <select
                            id="status"
                            v-model="form.status"
                            :class="inputClass"
                        >
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                        <p
                            v-if="form.errors.status"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.status }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="published_at"
                            class="mb-2 block text-sm font-medium"
                        >
                            Publication date
                        </label>
                        <input
                            id="published_at"
                            v-model="form.published_at"
                            type="datetime-local"
                            :class="inputClass"
                        />
                        <p
                            v-if="form.errors.published_at"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.published_at }}
                        </p>
                    </div>

                    <label class="flex items-center gap-3 text-sm font-medium">
                        <input
                            v-model="form.is_featured"
                            type="checkbox"
                            class="size-4 rounded border-input accent-primary"
                        />
                        Featured project
                        <span class="text-xs font-normal text-muted-foreground">
                            Featured projects are highlighted on the homepage.
                        </span>
                    </label>
                </div>
            </div>

            <div
                class="flex flex-col-reverse justify-between gap-3 sm:flex-row sm:items-center"
            >
                <Link
                    href="/dashboard/portfolio"
                    class="inline-flex items-center justify-center rounded-lg border border-sidebar-border px-4 py-2.5 text-sm font-medium transition hover:bg-muted"
                >
                    Cancel
                </Link>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-sidebar-border px-4 py-2.5 text-sm font-medium transition hover:bg-muted disabled:opacity-50"
                    >
                        <Save class="size-4" />
                        Save as draft
                    </button>

                    <button
                        type="button"
                        :disabled="form.processing"
                        @click="submit('published')"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90 disabled:opacity-50"
                    >
                        <Send class="size-4" />
                        Publish project
                    </button>
                </div>
            </div>
        </form>
    </div>
</template>
