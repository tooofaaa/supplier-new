<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { ShoppingCart, Eye } from 'lucide-vue-next';

const props = defineProps({
    orders:  Object,
    filters: Object,
});

const tabs = ['all', 'pending', 'confirmed', 'processing', 'shipped', 'delivered'];
const activeTab = ref(props.filters?.status ?? 'all');

function setTab(tab) {
    activeTab.value = tab;
    router.get(route('orders.index'), { status: tab === 'all' ? '' : tab }, { preserveState: true, replace: true });
}

const formatCurrency = (v) =>
    new Intl.NumberFormat('en-SA', { style: 'currency', currency: 'SAR' }).format(v ?? 0);

const formatDate = (d) => d ? new Date(d).toLocaleDateString('en-SA', { day: 'numeric', month: 'short', year: 'numeric' }) : '—';

const statusClass = (s) => ({
    pending:    'badge-warning',
    confirmed:  'badge-info',
    processing: 'badge-info',
    shipped:    'badge-neutral',
    delivered:  'badge-success',
    cancelled:  'badge-danger',
    rejected:   'badge-danger',
}[s] ?? 'badge-neutral');

const capitalize = (s) => s ? s.charAt(0).toUpperCase() + s.slice(1) : '';
</script>

<template>
    <Head title="Orders" />
    <AppLayout>
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-xl font-bold text-text-primary">Orders</h1>
            <p class="text-sm text-text-secondary mt-0.5">Track and manage customer orders</p>
        </div>

        <!-- Status tabs -->
        <div class="flex gap-1 mb-4 border-b border-border overflow-x-auto pb-px">
            <button
                v-for="tab in tabs"
                :key="tab"
                @click="setTab(tab)"
                :class="[
                    'px-3 py-2 text-xs font-medium rounded-t-lg transition-colors whitespace-nowrap border-b-2 -mb-px',
                    activeTab === tab
                        ? 'border-brand text-brand'
                        : 'border-transparent text-text-secondary hover:text-text-primary hover:bg-surface-overlay',
                ]"
            >
                {{ capitalize(tab) }}
            </button>
        </div>

        <!-- Empty state -->
        <div v-if="!orders?.data?.length" class="card flex flex-col items-center justify-center py-16 text-center">
            <ShoppingCart class="w-10 h-10 text-text-tertiary mb-3" />
            <h3 class="text-sm font-semibold text-text-primary mb-1">No orders found</h3>
            <p class="text-xs text-text-secondary">{{ activeTab !== 'all' ? 'No ' + activeTab + ' orders.' : 'You haven\'t received any orders yet.' }}</p>
        </div>

        <!-- Table -->
        <div v-else>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>PO Code</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Total (SAR)</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="order in orders.data" :key="order.id">
                            <td class="font-mono text-xs font-semibold text-text-primary">{{ order.po_code ?? '#' + order.id }}</td>
                            <td class="text-text-secondary">{{ order.customer?.name ?? order.buyer_name ?? '—' }}</td>
                            <td class="text-text-secondary">{{ order.items_count ?? order.items?.length ?? '—' }}</td>
                            <td class="font-medium">{{ formatCurrency(order.total) }}</td>
                            <td><span :class="statusClass(order.status)">{{ capitalize(order.status) }}</span></td>
                            <td class="text-text-secondary text-xs">{{ formatDate(order.created_at) }}</td>
                            <td>
                                <Link :href="route('orders.show', order.id)" class="btn-ghost p-1.5 rounded-lg" title="View order">
                                    <Eye class="w-4 h-4" />
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="orders.links?.length > 3" class="flex justify-center gap-1 mt-4">
                <template v-for="link in orders.links" :key="link.label">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        :class="['px-3 py-1.5 text-xs rounded-lg border transition-colors', link.active ? 'bg-brand-solid text-white border-brand-solid' : 'border-border text-text-secondary hover:bg-surface-overlay']"
                        v-html="link.label"
                    />
                    <span v-else class="px-3 py-1.5 text-xs rounded-lg border border-border text-text-disabled" v-html="link.label" />
                </template>
            </div>
        </div>
    </AppLayout>
</template>
