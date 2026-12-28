<script setup lang="ts">
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { resources } from '@/routes';

const page = usePage();
const isAdmin = computed(() => {
    const props = page.props as {
        auth?: {
            user?: {
                is_admin?: boolean;
            } | null;
        };
    };

    return Boolean(props.auth?.user?.is_admin);
});

const isMenuOpen = ref(false);

const navigation = [
    { label: 'Home', href: '/' },
    { label: 'About', href: '/about' },
    { label: 'Portfolio', href: '/portfolio' },
    { label: 'Learn', href: '/learn' },
    { label: 'Resources', href: resources() },
    { label: 'Blog', href: '/blog' },
    { label: 'Services', href: '/services' },
    { label: 'Contact', href: '/contact' },
];

const currentPath = computed(() => page.url.split('?')[0]);

const closeMenu = () => {
    isMenuOpen.value = false;
};
</script>

<template>
    <header
        class="sticky top-0 z-50 border-b border-[#17233B]/10 bg-[#FAF9F6]/95 backdrop-blur"
    >
        <div
            class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-5 py-4 lg:px-8"
        >
            <Link href="/" class="shrink-0" @click="closeMenu">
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

            <!-- Desktop navigation -->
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

            <!-- Desktop admin login -->
            <Link
                :href="isAdmin ? '/dashboard' : '/login'"
                class="hidden shrink-0 rounded-full bg-[#17233B] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#B18A45] lg:inline-flex"
            >
                {{ isAdmin ? 'Dashboard' : 'Admin Login' }}
            </Link>

            <!-- Mobile menu toggle -->
            <button
                type="button"
                class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#17233B]/15 text-[#17233B] transition hover:bg-[#17233B]/5 lg:hidden"
                :aria-expanded="isMenuOpen"
                aria-controls="mobile-navigation"
                :aria-label="
                    isMenuOpen
                        ? 'Close navigation menu'
                        : 'Open navigation menu'
                "
                @click="isMenuOpen = !isMenuOpen"
            >
                <svg
                    v-if="!isMenuOpen"
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-6 w-6"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4 6h16M4 12h16M4 18h16"
                    />
                </svg>

                <svg
                    v-else
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-6 w-6"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M6 18L18 6M6 6l12 12"
                    />
                </svg>
            </button>
        </div>

        <!-- Mobile navigation menu -->
        <nav
            v-if="isMenuOpen"
            id="mobile-navigation"
            class="border-t border-[#17233B]/10 bg-[#FAF9F6] px-5 py-4 lg:hidden"
        >
            <div class="mx-auto flex max-w-7xl flex-col gap-1">
                <Link
                    v-for="item in navigation"
                    :key="item.href"
                    :href="item.href"
                    :aria-current="
                        currentPath === item.href ? 'page' : undefined
                    "
                    :class="[
                        'rounded-lg px-4 py-3 text-sm font-medium transition',
                        currentPath === item.href
                            ? 'bg-[#B18A45]/10 text-[#B18A45]'
                            : 'text-[#596579] hover:bg-[#17233B]/5 hover:text-[#B18A45]',
                    ]"
                    @click="closeMenu"
                >
                    {{ item.label }}
                </Link>

                <div class="mt-3 border-t border-[#17233B]/10 pt-4">
                    <Link
                        :href="isAdmin ? '/dashboard' : '/login'"
                        class="flex items-center justify-center rounded-full bg-[#17233B] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#B18A45]"
                        @click="closeMenu"
                    >
                        {{ isAdmin ? 'Dashboard' : 'Admin Login' }}
                    </Link>
                </div>
            </div>
        </nav>
    </header>
</template>
