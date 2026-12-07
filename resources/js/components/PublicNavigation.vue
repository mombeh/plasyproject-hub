<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();

const navigation = [
    { label: 'Home', href: '/' },
    { label: 'About', href: '/about' },
    { label: 'Portfolio', href: '/portfolio' },
    { label: 'Learn', href: '/learn' },
    { label: 'Services', href: '/services' },
    { label: 'Contact', href: '/contact' },
];

const currentPath = computed(() => page.url.split('?')[0]);
</script>

<template>
    <header
        class="sticky top-0 z-50 border-b border-[#17233B]/10 bg-[#FAF9F6]/95 backdrop-blur"
    >
        <div
            class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-5 py-4 lg:px-8"
        >
            <Link href="/" class="shrink-0">
                <span
                    class="block text-xl font-bold tracking-tight text-[#17233B]"
                >
                    Plasy<span class="text-[#B18A45]">Project</span>
                </span>
                <span
                    class="text-[10px] font-medium tracking-[0.25em] text-[#697386] uppercase"
                >
                    Hub
                </span>
            </Link>

            <nav class="hidden items-center gap-6 lg:flex">
                <Link
                    v-for="item in navigation"
                    :key="item.href"
                    :href="item.href"
                    :aria-current="
                        currentPath === item.href ? 'page' : undefined
                    "
                    :class="[
                        'text-sm font-medium transition',
                        currentPath === item.href
                            ? 'text-[#B18A45]'
                            : 'text-[#596579] hover:text-[#B18A45]',
                    ]"
                >
                    {{ item.label }}
                </Link>
            </nav>

            <Link
                href="/login"
                class="shrink-0 rounded-full bg-[#17233B] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#B18A45]"
            >
                Admin Login
            </Link>
        </div>

        <nav
            class="flex gap-5 overflow-x-auto border-t border-[#17233B]/5 px-5 py-3 lg:hidden"
        >
            <Link
                v-for="item in navigation"
                :key="item.href"
                :href="item.href"
                :aria-current="currentPath === item.href ? 'page' : undefined"
                :class="[
                    'shrink-0 text-xs font-medium transition',
                    currentPath === item.href
                        ? 'text-[#B18A45]'
                        : 'text-[#596579] hover:text-[#B18A45]',
                ]"
            >
                {{ item.label }}
            </Link>
        </nav>
    </header>
</template>
