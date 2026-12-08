
<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes';
import {
    BookOpen,
    BriefcaseBusiness,
    Globe,
    Mail,
    ArrowUpRight,
} from '@lucide/vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

const quickLinks = [
    {
        title: 'Portfolio',
        description: 'Preview the professional projects and case studies.',
        href: '/portfolio',
        action: 'View portfolio',
        icon: BriefcaseBusiness,
    },
    {
        title: 'Learning Hub',
        description: 'Preview the educational content and learning resources.',
        href: '/learn',
        action: 'View learning hub',
        icon: BookOpen,
    },
    {
        title: 'Services',
        description: 'Review the services offered to individuals and organizations.',
        href: '/services',
        action: 'View services',
        icon: Globe,
    },
    {
        title: 'Contact',
        description: 'Preview the public contact page and enquiry form.',
        href: '/contact',
        action: 'View contact page',
        icon: Mail,
    },
];
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-1 flex-col gap-8 p-4 md:p-8">
        <!-- Welcome -->
        <section>
            <p class="text-sm font-medium uppercase tracking-widest text-muted-foreground">
                Administration
            </p>

            <h1 class="mt-2 text-2xl font-semibold tracking-tight md:text-3xl">
                Welcome to PlasyProject Hub
            </h1>

            <p class="mt-2 max-w-2xl text-sm text-muted-foreground md:text-base">
                Manage and monitor the professional website, portfolio,
                learning resources and services from one place.
            </p>
        </section>

        <!-- Website preview -->
        <section class="rounded-xl border border-border bg-card p-5 md:p-6">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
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
                            <component :is="item.icon" class="size-5 text-foreground" />
                        </div>

                        <ArrowUpRight
                            class="size-4 text-muted-foreground transition group-hover:-translate-y-1 group-hover:translate-x-1"
                        />
                    </div>

                    <h3 class="mt-5 font-semibold">{{ item.title }}</h3>

                    <p class="mt-2 min-h-12 text-sm leading-6 text-muted-foreground">
                        {{ item.description }}
                    </p>

                    <p class="mt-4 text-sm font-medium text-primary">
                        {{ item.action }}
                    </p>
                </Link>
            </div>
        </section>

        <!-- Development status -->
        <section class="rounded-xl border border-border bg-card p-5 md:p-6">
            <h2 class="font-semibold">Administration workspace</h2>

            <p class="mt-2 text-sm leading-6 text-muted-foreground">
                Portfolio management, learning content management and enquiry
                management are not yet connected to this dashboard. These
                features will be added as their backend functionality becomes
                available.
            </p>
        </section>
    </div>
</template>
