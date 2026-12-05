<script setup>
import { ref, computed, onMounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { echo } from '../echo';
import {
    LayoutDashboard, Package, ShoppingCart, Wallet,
    Warehouse, Users, Settings, LogOut, Search,
    ChevronRight, Menu, X, Building2, FileText,
    TrendingUp, HelpCircle, User, BarChart2, Shield,
    Truck, Tags, Star
} from 'lucide-vue-next';
import ThemeToggle from '@/Components/Layout/ThemeToggle.vue';
import NotificationDropdown from '@/Components/Layout/NotificationDropdown.vue';

const page = usePage();
const user = computed(() => page.props.auth?.user ?? {});

const sidebarOpen = ref(false);
const activeSection = ref('dashboard');

const sections = [
    {
        id: 'dashboard',
        icon: LayoutDashboard,
        label: 'Dashboard',
        href: route('dashboard'),
        items: []
    },
    {
        id: 'products',
        icon: Package,
        label: 'Products',
        items: [
            { label: 'My Products',  href: route('products.index') },
            { label: 'Add Product',  href: route('products.create') },
            { label: 'Categories',   href: route('categories.index') },
        ]
    },
    {
        id: 'orders',
        icon: ShoppingCart,
        label: 'Orders',
        items: [
            { label: 'All Orders',   href: route('orders.index') },
            { label: 'Pending',      href: route('orders.index') },
            { label: 'Processing',   href: route('orders.index') },
            { label: 'Shipped',      href: route('orders.index') },
        ]
    },
    {
        id: 'wallet',
        icon: Wallet,
        label: 'Wallet',
        items: [
            { label: 'Balance',         href: route('wallet.index') },
            { label: 'Transactions',    href: route('wallet.index') },
            { label: 'Withdraw Funds',  href: route('wallet.index') },
        ]
    },
    {
        id: 'warehouse',
        icon: Warehouse,
        label: 'Warehouse',
        items: [
            { label: 'Book Space',   href: route('warehouse.index') },
            { label: 'My Bookings',  href: route('warehouse.index') },
        ]
    },
    {
        id: 'analytics',
        icon: BarChart2,
        label: 'Analytics',
        items: [
            { label: 'Sales Overview',  href: route('dashboard') },
            { label: 'Top Products',    href: route('products.index') },
            { label: 'Performance',     href: route('dashboard') },
        ]
    },
    {
        id: 'company',
        icon: Building2,
        label: 'Company',
        items: [
            { label: 'Profile',         href: route('company.index') },
            { label: 'Documents',       href: route('company.index') },
            { label: 'Bank Accounts',   href: route('company.index') },
            { label: 'Staff',           href: route('staff.index') },
        ]
    },
    {
        id: 'support',
        icon: HelpCircle,
        label: 'Support',
        items: [
            { label: 'Tickets',         href: route('support.index') },
            { label: 'Create Ticket',   href: route('support.index') },
        ]
    },
];

const activeItems = computed(() => {
    const s = sections.find(s => s.id === activeSection.value);
    return s?.items ?? [];
});

// Auto-detect active section from current URL
function detectSectionFromUrl() {
    const path = window.location.pathname;
    if (path.startsWith('/products') || path.startsWith('/categories')) return 'products';
    if (path.startsWith('/orders')) return 'orders';
    if (path.startsWith('/wallet')) return 'wallet';
    if (path.startsWith('/warehouse')) return 'warehouse';
    if (path.startsWith('/company') || path.startsWith('/staff')) return 'company';
    if (path.startsWith('/support') || path.startsWith('/notifications')) return 'support';
    return 'dashboard';
}

function setSection(id) {
    activeSection.value = id;
    const s = sections.find(s => s.id === id);
    if (s?.items?.length === 0 && s.href) {
        router.visit(s.href);
    }
}

function logout() {
    router.post(route('logout'));
}

onMounted(() => {
    activeSection.value = detectSectionFromUrl();
});
</script>

<template>
    <div class="flex h-screen overflow-hidden bg-surface-page dark:bg-surface-page">

        <!-- Mobile overlay -->
        <div v-if="sidebarOpen" class="fixed inset-0 z-20 bg-black/50 lg:hidden" @click="sidebarOpen = false" />

        <!-- Sidebar: Rail + Panel -->
        <aside
            class="fixed lg:static inset-y-0 left-0 z-30 flex h-full transition-transform lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <!-- Rail -->
            <div class="flex flex-col w-14 h-full bg-surface-base border-r border-border shrink-0">
                <!-- Logo -->
                <div class="flex items-center justify-center h-14 border-b border-border shrink-0">
                    <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center">
                        <span class="text-white text-xs font-bold">S</span>
                    </div>
                </div>

                <!-- Rail items -->
                <nav class="flex flex-col items-center gap-1 p-2 flex-1 overflow-y-auto">
                    <button
                        v-for="s in sections"
                        :key="s.id"
                        @click="setSection(s.id)"
                        class="nav-rail-item"
                        :class="{ 'active': activeSection === s.id }"
                        :title="s.label"
                    >
                        <component :is="s.icon" class="w-5 h-5" />
                    </button>
                </nav>

                <!-- Bottom -->
                <div class="flex flex-col items-center gap-1 p-2 border-t border-border">
                    <Link :href="route('profile.edit')" class="nav-rail-item" title="Profile">
                        <User class="w-5 h-5" />
                    </Link>
                    <button @click="logout" class="nav-rail-item text-status-danger hover:bg-status-danger/10" title="Sign out">
                        <LogOut class="w-4 h-4" />
                    </button>
                </div>
            </div>

            <!-- Panel -->
            <div
                v-if="activeItems.length > 0"
                class="flex flex-col w-52 h-full bg-surface-base border-r border-border overflow-y-auto"
            >
                <div class="flex items-center px-4 h-14 border-b border-border shrink-0">
                    <span class="text-sm font-semibold text-text-primary">
                        {{ sections.find(s => s.id === activeSection)?.label }}
                    </span>
                </div>
                <nav class="flex flex-col gap-0.5 p-2 flex-1">
                    <Link
                        v-for="item in activeItems"
                        :key="item.label"
                        :href="item.href"
                        class="nav-panel-item"
                    >
                        <ChevronRight class="w-3 h-3 text-text-tertiary" />
                        {{ item.label }}
                    </Link>
                </nav>
            </div>
        </aside>

        <!-- Main content area -->
        <div class="flex flex-col flex-1 min-w-0 overflow-hidden">

            <!-- Top bar -->
            <header class="flex items-center gap-3 h-14 px-4 bg-surface-base border-b border-border shrink-0">
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden btn-ghost p-2 rounded-lg">
                    <Menu v-if="!sidebarOpen" class="w-5 h-5" />
                    <X v-else class="w-5 h-5" />
                </button>

                <div class="flex items-center gap-2 flex-1 max-w-sm">
                    <div class="relative flex-1">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-tertiary" />
                        <input type="text" placeholder="Search orders, products..." class="input pl-9 py-1.5 text-sm h-8" />
                    </div>
                </div>

                <div class="flex items-center gap-2 ml-auto">
                    <!-- Theme toggle -->
                    <ThemeToggle />

                    <!-- Notifications -->
                    <NotificationDropdown />

                    <div class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-surface-overlay cursor-pointer transition-colors">
                        <div class="w-7 h-7 rounded-full bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                            <span class="text-emerald-600 dark:text-emerald-400 text-xs font-bold">
                                {{ (user.name ?? 'S').charAt(0).toUpperCase() }}
                            </span>
                        </div>
                        <div class="hidden sm:flex flex-col">
                            <span class="text-xs font-medium text-text-primary leading-none">{{ user.name }}</span>
                            <span class="text-[10px] text-text-tertiary leading-none mt-0.5">Supplier</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page content -->
            <main class="flex-1 overflow-y-auto bg-surface-page p-6">
                <slot />
            </main>
        </div>
    </div>
</template>
