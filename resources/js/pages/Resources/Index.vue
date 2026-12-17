<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import {
    Search,
    Download,
    FileText,
    FileSpreadsheet,
    FileCode,
    FileVideo,
    FileImage,
    ExternalLink,
    Filter,
} from '@lucide/vue';
import PublicNavigation from '@/components/PublicNavigation.vue';

interface ResourceCategory {
    id: number;
    name: string;
    slug: string;
    description: string | null;
}

interface LearningResource {
    id: number;
    title: string;
    description: string | null;
    file_path: string | null;
    external_url: string | null;
    original_filename: string | null;
    file_type: string | null;
    file_size: number | null;
    resource_category: { id: number; name: string; slug: string } | null;
    course: { id: number; title: string; slug: string } | null;
    lesson: { id: number; title: string } | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface ResourcePagination {
    data: LearningResource[];
    current_page: number;
    last_page: number;
    total: number;
    links: PaginationLink[];
}

const props = defineProps<{
    categories: ResourceCategory[];
    resources: ResourcePagination;
}>();

const searchForm = useForm<{
    search: string;
    category: string | null;
}>({
    search: '',
    category: null,
});

const selectedCategory = ref<string | null>(null);

function formatFileSize(bytes: number | null): string {
    if (!bytes) return '—';

    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;

    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
}

function getFileIcon(type: string | null): object {
    if (!type) return FileText;

    const t = type.toLowerCase();
    if (['pdf'].includes(t)) return FileText;
    if (['doc', 'docx', 'txt', 'rtf'].includes(t)) return FileText;
    if (['xls', 'xlsx', 'csv', 'ods'].includes(t)) return FileSpreadsheet;
    if (['ppt', 'pptx', 'odp'].includes(t)) return FileCode;
    if (['mp4', 'mov', 'avi', 'webm'].includes(t)) return FileVideo;
    if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'].includes(t))
        return FileImage;

    return FileText;
}

function downloadResource(resource: LearningResource): void {
    if (resource.external_url) {
        window.open(resource.external_url, '_blank', 'noopener,noreferrer');
    } else {
        window.location.href = `/resources/${resource.id}/download`;
    }
}

function clearFilters(): void {
    searchForm.search = '';
    searchForm.category = null;
    selectedCategory.value = null;
}

function submitSearch(): void {
    searchForm.get('/resources', {
        preserveScroll: true,
        replace: true,
    });
}

function formatType(type: string | null): string {
    if (!type) return 'File';
    return type.toUpperCase();
}
</script>

<template>
    <Head title="Downloadable Resources" />

    <PublicNavigation />

    <main class="min-h-screen bg-[#FAF9F6]">
        <!-- Hero Section -->
        <section class="bg-[#17243A] py-20 text-white lg:py-28">
            <div class="mx-auto max-w-7xl px-5 lg:px-8">
                <div class="max-w-3xl">
                    <span
                        class="mb-6 inline-flex items-center gap-2 rounded-full border border-[#D6B77A]/40 px-4 py-2 text-xs font-semibold tracking-[0.18em] text-[#E5C58B] uppercase"
                    >
                        <span class="h-2 w-2 rounded-full bg-[#D6B77A]"></span>
                        Resource Library
                    </span>
                    <h1
                        class="mb-6 text-4xl leading-[1.1] font-bold tracking-tight sm:text-5xl lg:text-6xl"
                    >
                        Downloadable Resources
                    </h1>
                    <p class="max-w-2xl text-lg text-white/70">
                        Access professional templates, learning materials,
                        project documentation, and practical guides to support
                        your projects and professional development.
                    </p>
                </div>
            </div>
        </section>

        <!-- Filters and Search -->
        <section class="bg-white py-12 lg:py-16">
            <div class="mx-auto max-w-7xl px-5 lg:px-8">
                <form @submit.prevent="submitSearch" class="space-y-6">
                    <div
                        class="flex flex-col gap-4 sm:flex-row sm:items-center"
                    >
                        <div class="relative flex-1">
                            <Search
                                class="absolute top-1/2 left-4 size-5 -translate-y-1/2 text-muted-foreground"
                            />
                            <input
                                v-model="searchForm.search"
                                type="search"
                                placeholder="Search resources by title or description..."
                                class="w-full rounded-lg border border-input bg-background py-3 pr-4 pl-12 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                            />
                        </div>
                        <div class="relative w-full sm:w-64">
                            <Filter
                                class="absolute top-1/2 left-4 size-5 -translate-y-1/2 text-muted-foreground"
                            />
                            <select
                                v-model="searchForm.category"
                                class="w-full appearance-none rounded-lg border border-input bg-background py-3 pr-10 pl-12 text-sm outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                            >
                                <option value="">All Categories</option>
                                <option
                                    v-for="category in categories"
                                    :key="category.id"
                                    :value="category.slug"
                                >
                                    {{ category.name }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <div
                        v-if="searchForm.search || searchForm.category"
                        class="flex items-center gap-3"
                    >
                        <p class="text-sm text-muted-foreground">
                            Showing results for:
                            <strong>{{ searchForm.search || 'all' }}</strong>
                            <span v-if="searchForm.category">
                                in
                                <strong>{{
                                    categories.find(
                                        (c) => c.slug === searchForm.category,
                                    )?.name
                                }}</strong></span
                            >
                        </p>
                        <button
                            type="button"
                            @click="clearFilters"
                            class="text-sm text-muted-foreground underline hover:text-foreground"
                        >
                            Clear filters
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Resources Grid -->
        <section class="bg-[#FAF9F6] py-12 lg:py-16">
            <div class="mx-auto max-w-7xl px-5 lg:px-8">
                <div
                    v-if="resources.data.length > 0"
                    class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <article
                        v-for="resource in resources.data"
                        :key="resource.id"
                        class="rounded-xl border border-sidebar-border bg-card p-6 transition hover:border-primary/30 hover:shadow-lg"
                    >
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0">
                                <component
                                    :is="getFileIcon(resource.file_type)"
                                    class="size-12 text-[#B58A45]"
                                />
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="mb-2 flex items-center gap-2">
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-[#D6B77A]/15 px-2.5 py-1 text-xs font-medium text-[#B58A45]"
                                    >
                                        {{ formatType(resource.file_type) }}
                                    </span>
                                    <span
                                        v-if="resource.resource_category"
                                        class="inline-flex items-center gap-1 rounded-full bg-muted px-2.5 py-1 text-xs font-medium text-muted-foreground"
                                    >
                                        {{ resource.resource_category.name }}
                                    </span>
                                </div>
                                <h3
                                    class="mb-2 line-clamp-2 text-lg font-semibold text-foreground"
                                >
                                    {{ resource.title }}
                                </h3>
                                <p
                                    v-if="resource.description"
                                    class="mb-3 line-clamp-3 text-sm text-muted-foreground"
                                >
                                    {{ resource.description }}
                                </p>
                                <div
                                    class="mb-4 flex flex-wrap items-center gap-3 text-xs text-muted-foreground"
                                >
                                    <span
                                        v-if="resource.original_filename"
                                        class="flex items-center gap-1"
                                    >
                                        <FileText class="size-3.5" />
                                        {{ resource.original_filename }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <Download class="size-3.5" />
                                        {{ formatFileSize(resource.file_size) }}
                                    </span>
                                    <span
                                        v-if="resource.course"
                                        class="flex items-center gap-1"
                                    >
                                        <ExternalLink class="size-3.5" />
                                        Course: {{ resource.course.title }}
                                    </span>
                                </div>
                                <button
                                    @click="downloadResource(resource)"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:opacity-90"
                                >
                                    <Download class="size-4" />
                                    {{
                                        resource.external_url
                                            ? 'Open Link'
                                            : 'Download'
                                    }}
                                </button>
                            </div>
                        </div>
                    </article>
                </div>

                <div v-else class="py-16 text-center">
                    <FileText
                        class="mx-auto mb-6 size-16 text-muted-foreground/50"
                    />
                    <h3 class="mb-2 text-xl font-semibold text-foreground">
                        No resources found
                    </h3>
                    <p class="mx-auto max-w-md text-muted-foreground">
                        {{
                            searchForm.search || searchForm.category
                                ? 'Try adjusting your search or filter criteria.'
                                : 'No downloadable resources are currently available. Check back soon!'
                        }}
                    </p>
                    <button
                        v-if="searchForm.search || searchForm.category"
                        type="button"
                        @click="clearFilters"
                        class="mt-6 inline-flex items-center gap-2 rounded-lg border border-sidebar-border px-4 py-2.5 text-sm font-medium transition hover:bg-muted"
                    >
                        <Filter class="size-4" />
                        Clear filters
                    </button>
                </div>

                <!-- Pagination -->
                <div
                    v-if="resources.last_page > 1"
                    class="mt-12 flex flex-wrap items-center justify-center gap-2"
                >
                    <template v-for="link in resources.links" :key="link.label">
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
        </section>

        <!-- Categories Overview -->
        <section class="border-t border-sidebar-border bg-white py-12 lg:py-16">
            <div class="mx-auto max-w-7xl px-5 lg:px-8">
                <h2 class="mb-8 text-center text-2xl font-bold text-foreground">
                    Browse by Category
                </h2>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <Link
                        v-for="category in categories"
                        :key="category.id"
                        :href="`/resources?category=${category.slug}`"
                        class="rounded-xl border border-sidebar-border bg-card p-6 transition hover:border-primary/50 hover:shadow-md"
                    >
                        <div class="flex items-center gap-4">
                            <div class="rounded-lg bg-[#D6B77A]/15 p-3">
                                <FileText class="size-6 text-[#B58A45]" />
                            </div>
                            <div>
                                <h3 class="font-semibold text-foreground">
                                    {{ category.name }}
                                </h3>
                                <p
                                    v-if="category.description"
                                    class="mt-1 line-clamp-2 text-sm text-muted-foreground"
                                >
                                    {{ category.description }}
                                </p>
                            </div>
                        </div>
                    </Link>
                </div>
            </div>
        </section>
    </main>
</template>
