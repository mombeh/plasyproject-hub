<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    Award,
    Download,
    FileText,
    Globe,
    LayoutGrid,
    Layers,
} from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import adminRoutes from '@/routes/admin';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
];

const documentsNavItems: NavItem[] = [
    {
        title: 'Professional Documents',
        href: adminRoutes.documents.index(),
        icon: FileText,
    },
    {
        title: 'CV Management',
        href: adminRoutes.documents.index(),
        icon: Award,
    },
    {
        title: 'Resource Library',
        href: adminRoutes.learning.resources.index(),
        icon: Download,
    },
    {
        title: 'Resource Categories',
        href: adminRoutes.resources.categories.index(),
        icon: Layers,
    },
];

const footerNavItems: NavItem[] = [
    {
        title: 'Visit Website',
        href: '/',
        icon: Globe,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
            <NavMain
                :items="documentsNavItems"
                groupLabel="Documents and Resources"
            />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>

    <slot />
</template>
