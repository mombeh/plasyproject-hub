<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save, Send } from '@lucide/vue';
import type { JSONContent } from '@tiptap/core';
import ArticleEditor from '@/components/ArticleEditor.vue';

const tagsInput = ref('');

const form = useForm<{
    title: string;
    slug: string;
    excerpt: string;
    cover_image: string;
    category: string;
    tags: string[];
    content: JSONContent;
    status: 'draft' | 'published';
}>({
    title: '',
    slug: '',
    excerpt: '',
    cover_image: '',
    category: '',
    tags: [],
    content: {
        type: 'doc',
        content: [{ type: 'paragraph' }],
    },
    status: 'draft',
});

function submit(status: 'draft' | 'published') {
    form.status = status;
    form.tags = tagsInput.value
        .split(',')
        .map((tag) => tag.trim())
        .filter(Boolean);

    form.post('/dashboard/blog');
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
                            Cover image URL
                        </label>
                        <input
                            id="cover_image"
                            v-model="form.cover_image"
                            type="url"
                            maxlength="2048"
                            placeholder="https://example.com/image.jpg"
                            class="w-full rounded-lg border border-input bg-background px-4 py-3 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                        />
                        <p class="mt-1 text-xs text-muted-foreground">
                            Provide a publicly accessible image URL.
                        </p>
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
