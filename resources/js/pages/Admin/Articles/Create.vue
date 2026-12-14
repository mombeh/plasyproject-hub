<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save, Send, X, Image as ImageIcon } from '@lucide/vue';
import type { JSONContent } from '@tiptap/core';
import ArticleEditor from '@/components/ArticleEditor.vue';

const tagsInput = ref('');

const form = useForm<{
    title: string;
    slug: string;
    excerpt: string;
    cover_image: File | null;
    category: string;
    tags: string[];
    content: JSONContent;
    status: 'draft' | 'published';
}>({
    title: '',
    slug: '',
    excerpt: '',
    cover_image: null,
    category: '',
    tags: [],
    content: {
        type: 'doc',
        content: [{ type: 'paragraph' }],
    },
    status: 'draft',
});

const coverImagePreview = ref<string | null>(null);

function handleCoverImageChange(event: Event) {
    const input = event.target as HTMLInputElement;
    if (input.files && input.files[0]) {
        form.cover_image = input.files[0];
        coverImagePreview.value = URL.createObjectURL(input.files[0]);
    }
}

function removeCoverImage() {
    form.cover_image = null;
    coverImagePreview.value = null;
}

function submit(status: 'draft' | 'published') {
    form.status = status;
    form.tags = tagsInput.value
        .split(',')
        .map((tag) => tag.trim())
        .filter(Boolean);

    form.post('/dashboard/blog', {
        forceFormData: true,
    });
}
</script>

<template>
    <Head title="Create Article" />

    <div class="space-y-8 p-4 sm:p-6 lg:p-8">
        <div>
            <Link
                href="/dashboard/blog"
                class="mb-4 inline-flex items-center gap-2 text-sm text-muted-foreground transition hover:text-foreground"
            >
                <ArrowLeft class="size-4" />
                Back to articles
            </Link>

            <h1 class="text-2xl font-bold tracking-tight text-foreground">
                Create Article
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Write and prepare a new article for the blog.
            </p>
        </div>

        <form @submit.prevent="submit('draft')" class="space-y-6">
            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <h2 class="mb-5 font-semibold text-foreground">
                    Article information
                </h2>

                <div class="space-y-5">
                    <div>
                        <label
                            for="title"
                            class="mb-2 block text-sm font-medium"
                        >
                            Article title *
                        </label>
                        <input
                            id="title"
                            v-model="form.title"
                            type="text"
                            required
                            maxlength="180"
                            placeholder="Enter your article title"
                            class="w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary"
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
                            placeholder="Leave blank to generate automatically"
                            class="w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                        />
                        <p class="mt-1 text-xs text-muted-foreground">
                            Used in the article URL. Leave blank to generate it
                            from the title.
                        </p>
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
                            placeholder="Write a short introduction to the article..."
                            class="w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                        />
                        <p
                            v-if="form.errors.excerpt"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.excerpt }}
                        </p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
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
                                placeholder="e.g. Technology"
                                class="w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary"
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
                                for="tags"
                                class="mb-2 block text-sm font-medium"
                            >
                                Tags
                            </label>
                            <input
                                id="tags"
                                v-model="tagsInput"
                                type="text"
                                placeholder="Technology, Software, AI"
                                class="w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                            />
                            <p class="mt-1 text-xs text-muted-foreground">
                                Separate tags with commas. Maximum 10 tags.
                            </p>
                            <p
                                v-if="form.errors.tags"
                                class="mt-1 text-sm text-destructive"
                            >
                                {{ form.errors.tags }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <label
                            for="cover_image"
                            class="mb-2 block text-sm font-medium"
                        >
                            Cover image
                        </label>
                        <div class="space-y-3">
                            <div
                                v-if="coverImagePreview"
                                class="relative aspect-video overflow-hidden rounded-lg bg-muted"
                            >
                                <img
                                    :src="coverImagePreview"
                                    alt="Cover image preview"
                                    class="h-full w-full object-cover"
                                />
                                <button
                                    type="button"
                                    @click="removeCoverImage"
                                    class="absolute top-2 right-2 rounded-full bg-black/50 p-1 text-white transition hover:bg-black/70"
                                    aria-label="Remove cover image"
                                >
                                    <X class="size-4" />
                                </button>
                            </div>

                            <label
                                v-else
                                for="cover_image"
                                class="flex cursor-pointer flex-col items-center justify-center gap-3 rounded-lg border-2 border-dashed border-border bg-muted/50 px-6 py-8 text-center transition hover:border-primary hover:bg-primary/5"
                            >
                                <ImageIcon
                                    class="size-8 text-muted-foreground"
                                />
                                <div>
                                    <p
                                        class="text-sm font-medium text-foreground"
                                    >
                                        Click to upload or drag and drop
                                    </p>
                                    <p class="text-xs text-muted-foreground">
                                        PNG, JPG, GIF up to 2MB
                                    </p>
                                </div>
                                <input
                                    id="cover_image"
                                    type="file"
                                    accept="image/*"
                                    @change="handleCoverImageChange"
                                    class="sr-only"
                                    :disabled="form.processing"
                                />
                            </label>

                            <p
                                v-if="form.errors.cover_image"
                                class="text-sm text-destructive"
                            >
                                {{ form.errors.cover_image }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="rounded-xl border border-sidebar-border bg-card p-5 sm:p-6"
            >
                <div class="mb-5">
                    <h2 class="font-semibold text-foreground">
                        Article content *
                    </h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Write the main body of your article below.
                    </p>
                </div>

                <ArticleEditor v-model="form.content" />

                <p
                    v-if="form.errors.content"
                    class="mt-2 text-sm text-destructive"
                >
                    {{ form.errors.content }}
                </p>
            </div>

            <div
                class="flex flex-col-reverse justify-between gap-3 sm:flex-row sm:items-center"
            >
                <Link
                    href="/dashboard/blog"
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
                        Publish article
                    </button>
                </div>
            </div>

            <p v-if="form.errors.status" class="text-sm text-destructive">
                {{ form.errors.status }}
            </p>
        </form>
    </div>
</template>
