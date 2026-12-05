<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import {
    ShoppingCart, Package, Wallet, AlertTriangle, TrendingUp,
    Clock, Plus, ArrowRight, ArrowUpRight, CheckCircle, AlertCircle,
    XCircle, RefreshCw, DollarSign
} from 'lucide-vue-next';

const props = defineProps({
    supplier: Object,
    stats: Object,
    verificationStatus: String,
    recentOrders: Array,
});

const page = usePage();
const user = computed(() => page.props.auth?.user ?? {});

const formatCurrency = (v) =>
    new Intl.NumberFormat('en-SA', { style: 'currency', currency: 'SAR' }).format(v ?? 0);

const formatDate = (d) => d ? new Date(d).toLocaleDateString('en-SA', { day: 'numeric', month: 'short', year: 'numeric' }) : '—';

const verificationConfig = computed(() => {
    const map = {
        pending:        { cls: 'bg-status-warning/10 border-status-warning/20', icon: Clock,         iconCls: 'text-status-warning', title: 'Verification Pending',       body: 'Your account is awaiting admin review. We\'ll notify you once it\'s approved.' },
        under_review:   { cls: 'bg-status-info/10 border-status-info/20',       icon: RefreshCw,     iconCls: 'text-status-info',    title: 'Under Review',              body: 'Our team is reviewing your documents. This usually takes 1–2 business days.' },
        rejected:       { cls: 'bg-status-danger/10 border-status-danger/20',   icon: XCircle,       iconCls: 'text-status-danger',  title: 'Verification Rejected',     body: 'Your submission was rejected. Please update your documents and resubmit.' },
        incomplete:     { cls: 'bg-status-warning/10 border-status-warning/20', icon: AlertCircle,   iconCls: 'text-status-warning', title: 'Profile Incomplete',        body: 'Complete your company profile and upload required documents to get verified.' },
    };
    return map[props.verificationStatus] ?? null;
});

const orderStatusClass = (s) => ({
    pending:    'badge-warning',
    confirmed:  'badge-info',
    processing: 'badge-info',
    shipped:    'badge-neutral',
    delivered:  'badge-success',
    cancelled:  'badge-danger',
    rejected:   'badge-danger',
}[s] ?? 'badge-neutral');

const statCards = computed(() => [
    { label: 'Total Orders',     value: props.stats?.totalOrders    ?? 0,    display: String(props.stats?.totalOrders ?? 0),          icon: ShoppingCart, color: 'text-brand',          bg: 'bg-brand-soft' },
    { label: 'Revenue MTD',      value: props.stats?.revenueMtd     ?? 0,    display: formatCurrency(props.stats?.revenueMtd),         icon: TrendingUp,   color: 'text-status-success', bg: 'bg-status-success/10' },
    { label: 'Active Products',  value: props.stats?.activeProducts ?? 0,    display: String(props.stats?.activeProducts ?? 0),        icon: Package,      color: 'text-status-info',    bg: 'bg-status-info/10' },
    { label: 'Low Stock',        value: props.stats?.lowStockCount  ?? 0,    display: String(props.stats?.lowStockCount ?? 0),         icon: AlertTriangle,color: 'text-status-warning', bg: 'bg-status-warning/10' },
    { label: 'Wallet Balance',   value: props.stats?.walletBalance  ?? 0,    display: formatCurrency(props.stats?.walletBalance),      icon: Wallet,       color: 'text-status-success', bg: 'bg-status-success/10' },
    { label: 'Pending Orders',   value: props.stats?.pendingOrders  ?? 0,    display: String(props.stats?.pendingOrders ?? 0),         icon: Clock,        color: 'text-status-warning', bg: 'bg-status-warning/10' },
]);

const quickActions = [
    { label: 'Add Product',      icon: Plus,          href: '#', desc: 'List a new product' },
    { label: 'View Orders',      icon: ShoppingCart,  href: '#', desc: 'Manage your orders' },
    { label: 'View Wallet',      icon: Wallet,        href: '#', desc: 'Withdraw earnings' },
    { label: 'Book Warehouse',   icon: DollarSign,    href: '#', desc: 'Reserve storage space' },
];
</script>

<template>
    <Head title="Dashboard" />
    <AppLayout>
        <!-- Verification banner -->
        <div
            v-if="verificationConfig"
            :class="['card border mb-6 flex items-start gap-4', verificationConfig.cls]"
        >
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-white/60 dark:bg-black/20">
                <component :is="verificationConfig.icon" :class="['w-5 h-5', verificationConfig.iconCls]" />
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="text-sm font-semibold text-text-primary mb-0.5">{{ verificationConfig.title }}</h3>
                <p class="text-xs text-text-secondary">{{ verificationConfig.body }}</p>
            </div>
            <Link href="#" class="btn-secondary text-xs shrink-0">
                Complete Profile <ArrowRight class="w-3 h-3" />
            </Link>
        </div>

        <!-- Page header -->
        <div class="mb-6">
            <h1 class="text-xl font-bold text-text-primary">
                Welcome, {{ user.name?.split(' ')[0] ?? 'Supplier' }} 👋
            </h1>
            <p class="text-sm text-text-secondary mt-0.5">Here's what's happening with your store today.</p>
        </div>

        <!-- Stat cards grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-6 gap-4 mb-6">
            <div v-for="stat in statCards" :key="stat.label" class="stat-card">
                <div class="flex items-center justify-between mb-3">
                    <span class="stat-label">{{ stat.label }}</span>
                    <div :class="['w-8 h-8 rounded-lg flex items-center justify-center', stat.bg]">
                        <component :is="stat.icon" :class="['w-4 h-4', stat.color]" />
                    </div>
                </div>
                <div class="stat-value">{{ stat.display }}</div>
            </div>
        </div>

        <!-- Bottom grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

            <!-- Quick actions -->
            <div class="card">
                <div class="section-header">
                    <h2 class="section-title">Quick Actions</h2>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <Link
                        v-for="action in quickActions"
                        :key="action.label"
                        :href="action.href"
                        class="flex flex-col items-center gap-2 p-3 rounded-xl border border-border bg-surface-overlay hover:bg-surface-sunken transition-colors text-center group"
                    >
                        <div class="w-9 h-9 rounded-lg bg-brand-soft flex items-center justify-center group-hover:bg-brand-solid transition-colors">
                            <component :is="action.icon" class="w-4 h-4 text-brand group-hover:text-white transition-colors" />
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-text-primary">{{ action.label }}</p>
                            <p class="text-[10px] text-text-tertiary mt-0.5 leading-tight">{{ action.desc }}</p>
                        </div>
                    </Link>
                </div>
            </div>

            <!-- Recent orders table -->
            <div class="card lg:col-span-2">
                <div class="section-header">
                    <h2 class="section-title">Recent Orders</h2>
                    <Link href="#" class="btn-ghost text-xs px-2 py-1 rounded-md flex items-center gap-1">
                        View all <ArrowUpRight class="w-3 h-3" />
                    </Link>
                </div>

                <!-- Empty state -->
                <div v-if="!recentOrders?.length" class="flex flex-col items-center justify-center py-10 text-center">
                    <ShoppingCart class="w-8 h-8 text-text-tertiary mb-2" />
                    <p class="text-sm font-medium text-text-secondary">No orders yet</p>
                    <p class="text-xs text-text-tertiary mt-1">Publish products to start receiving orders</p>
                </div>

                <div v-else class="table-wrapper -mx-1">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>PO Code</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="order in recentOrders" :key="order.id">
                                <td class="font-mono text-xs text-text-primary font-medium">{{ order.po_code ?? order.id }}</td>
                                <td><span :class="orderStatusClass(order.status)">{{ order.status }}</span></td>
                                <td class="font-medium">{{ formatCurrency(order.total_cost ?? order.total) }}</td>
                                <td class="text-text-secondary">{{ formatDate(order.created_at) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
