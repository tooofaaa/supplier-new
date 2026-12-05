<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { ArrowLeft, Package, Clock, CheckCircle, Truck, XCircle, MapPin, User } from 'lucide-vue-next';

const props = defineProps({
    order:   Object,
    items:   Array,
    history: Array,
});

const trackingNumber = ref('');

const confirmForm  = useForm({});
const rejectForm   = useForm({ reason: '' });
const processForm  = useForm({});
const shipForm     = useForm({ tracking_number: '' });
const deliverForm  = useForm({});

const showRejectModal   = ref(false);
const showTrackingInput = ref(false);

const formatCurrency = (v) =>
    new Intl.NumberFormat('en-SA', { style: 'currency', currency: 'SAR' }).format(v ?? 0);

const formatDate = (d) => d ? new Date(d).toLocaleString('en-SA', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '—';

const statusClass = (s) => ({
    pending:    'badge-warning',
    confirmed:  'badge-info',
    processing: 'badge-info',
    shipped:    'badge-neutral',
    delivered:  'badge-success',
    cancelled:  'badge-danger',
    rejected:   'badge-danger',
}[s] ?? 'badge-neutral');

const timelineIcon = (s) => ({
    pending:    Clock,
    confirmed:  CheckCircle,
    processing: Package,
    shipped:    Truck,
    delivered:  CheckCircle,
    cancelled:  XCircle,
    rejected:   XCircle,
}[s] ?? Clock);

const capitalize = (s) => s ? s.charAt(0).toUpperCase() + s.slice(1) : '';

function confirmOrder() {
    confirmForm.post(route('orders.confirm', props.order.id));
}
function rejectOrder() {
    rejectForm.post(route('orders.reject', props.order.id), { onSuccess: () => { showRejectModal.value = false; }});
}
function markProcessing() {
    processForm.post(route('orders.process', props.order.id));
}
function markShipped() {
    shipForm.tracking_number = trackingNumber.value;
    shipForm.post(route('orders.ship', props.order.id));
}
function markDelivered() {
    deliverForm.post(route('orders.deliver', props.order.id));
}
</script>

<template>
    <Head :title="'Order ' + (order.po_code ?? '#' + order.id)" />
    <AppLayout>
        <!-- Back -->
        <div class="flex items-center gap-3 mb-6">
            <Link :href="route('orders.index')" class="btn-ghost p-2 rounded-lg">
                <ArrowLeft class="w-4 h-4" />
            </Link>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                    <h1 class="text-xl font-bold text-text-primary font-mono">{{ order.po_code ?? '#' + order.id }}</h1>
                    <span :class="statusClass(order.status)">{{ capitalize(order.status) }}</span>
                </div>
                <p class="text-xs text-text-secondary mt-0.5">{{ formatDate(order.created_at) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

            <!-- Left: Items + Timeline -->
            <div class="lg:col-span-2 space-y-4">

                <!-- Order items -->
                <div class="card">
                    <h2 class="section-title mb-4">Order Items</h2>
                    <div class="table-wrapper -mx-1">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>SKU</th>
                                    <th class="text-right">Qty</th>
                                    <th class="text-right">Unit Price</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in items" :key="item.id">
                                    <td>
                                        <p class="text-sm font-medium text-text-primary">{{ item.product?.name_en ?? item.product_name ?? '—' }}</p>
                                    </td>
                                    <td class="font-mono text-xs text-text-tertiary">{{ item.product?.sku ?? item.sku ?? '—' }}</td>
                                    <td class="text-right">{{ item.quantity }}</td>
                                    <td class="text-right">{{ formatCurrency(item.unit_price) }}</td>
                                    <td class="text-right font-medium">{{ formatCurrency(item.quantity * item.unit_price) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Timeline -->
                <div class="card">
                    <h2 class="section-title mb-4">Order Timeline</h2>
                    <div v-if="!history?.length" class="text-center py-6 text-sm text-text-tertiary">No history yet.</div>
                    <ol v-else class="relative border-l border-border ml-4 space-y-5">
                        <li v-for="entry in history" :key="entry.id" class="ml-6">
                            <div class="absolute -left-3.5 flex items-center justify-center w-7 h-7 rounded-full bg-surface-raised border-2 border-border">
                                <component :is="timelineIcon(entry.status)" class="w-3.5 h-3.5 text-text-secondary" />
                            </div>
                            <div class="p-3 rounded-xl bg-surface-overlay">
                                <div class="flex items-center justify-between gap-2 mb-0.5">
                                    <span :class="['font-medium text-xs', statusClass(entry.status)]">{{ capitalize(entry.status) }}</span>
                                    <time class="text-[10px] text-text-tertiary">{{ formatDate(entry.created_at) }}</time>
                                </div>
                                <p v-if="entry.actor_name" class="text-xs text-text-secondary flex items-center gap-1">
                                    <User class="w-3 h-3" /> {{ entry.actor_name }}
                                </p>
                                <p v-if="entry.notes" class="text-xs text-text-secondary mt-1">{{ entry.notes }}</p>
                            </div>
                        </li>
                    </ol>
                </div>
            </div>

            <!-- Right: Summary + Actions -->
            <div class="space-y-4">

                <!-- Order summary -->
                <div class="card">
                    <h2 class="section-title mb-4">Summary</h2>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-text-secondary">Subtotal</span>
                            <span class="font-medium">{{ formatCurrency(order.subtotal ?? order.total) }}</span>
                        </div>
                        <div v-if="order.shipping_cost" class="flex justify-between">
                            <span class="text-text-secondary">Shipping</span>
                            <span class="font-medium">{{ formatCurrency(order.shipping_cost) }}</span>
                        </div>
                        <div v-if="order.tax_amount" class="flex justify-between">
                            <span class="text-text-secondary">VAT</span>
                            <span class="font-medium">{{ formatCurrency(order.tax_amount) }}</span>
                        </div>
                        <div class="flex justify-between border-t border-border pt-2 mt-2">
                            <span class="font-semibold text-text-primary">Total</span>
                            <span class="font-bold text-text-primary text-base">{{ formatCurrency(order.total) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Customer info -->
                <div v-if="order.customer" class="card">
                    <h2 class="section-title mb-3">Customer</h2>
                    <div class="flex items-center gap-3 text-sm">
                        <div class="w-9 h-9 rounded-full bg-brand-soft flex items-center justify-center">
                            <User class="w-4 h-4 text-brand" />
                        </div>
                        <div class="min-w-0">
                            <p class="font-medium text-text-primary truncate">{{ order.customer.name }}</p>
                            <p class="text-xs text-text-secondary truncate">{{ order.customer.email }}</p>
                        </div>
                    </div>
                    <div v-if="order.shipping_address" class="mt-3 flex gap-2 text-xs text-text-secondary">
                        <MapPin class="w-3.5 h-3.5 mt-0.5 shrink-0" />
                        <span>{{ order.shipping_address }}</span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card space-y-2">
                    <h2 class="section-title mb-3">Actions</h2>

                    <!-- pending -->
                    <template v-if="order.status === 'pending'">
                        <button @click="confirmOrder" :disabled="confirmForm.processing" class="btn-primary w-full justify-center">
                            <CheckCircle class="w-4 h-4" /> Confirm Order
                        </button>
                        <button @click="showRejectModal = true" class="btn-danger w-full justify-center">
                            <XCircle class="w-4 h-4" /> Reject Order
                        </button>
                    </template>

                    <!-- confirmed -->
                    <template v-if="order.status === 'confirmed'">
                        <button @click="markProcessing" :disabled="processForm.processing" class="btn-primary w-full justify-center">
                            <Package class="w-4 h-4" /> Mark as Processing
                        </button>
                    </template>

                    <!-- processing -->
                    <template v-if="order.status === 'processing'">
                        <div v-if="showTrackingInput" class="space-y-2">
                            <label class="block text-xs font-medium text-text-secondary">Tracking Number</label>
                            <input v-model="trackingNumber" type="text" class="input" placeholder="e.g. 1Z999AA10123456784" />
                            <button @click="markShipped" :disabled="shipForm.processing" class="btn-primary w-full justify-center">
                                <Truck class="w-4 h-4" /> Confirm & Mark Shipped
                            </button>
                        </div>
                        <button v-else @click="showTrackingInput = true" class="btn-primary w-full justify-center">
                            <Truck class="w-4 h-4" /> Mark as Shipped
                        </button>
                    </template>

                    <!-- shipped -->
                    <template v-if="order.status === 'shipped'">
                        <button @click="markDelivered" :disabled="deliverForm.processing" class="btn-primary w-full justify-center">
                            <CheckCircle class="w-4 h-4" /> Mark as Delivered
                        </button>
                    </template>

                    <!-- delivered / cancelled / rejected -->
                    <template v-if="['delivered','cancelled','rejected'].includes(order.status)">
                        <div class="text-xs text-text-secondary text-center py-2">
                            This order is {{ order.status }}.
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Reject modal -->
        <div v-if="showRejectModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
            <div class="card w-full max-w-sm">
                <h3 class="text-sm font-semibold text-text-primary mb-3">Reject Order</h3>
                <label class="block text-xs font-medium text-text-secondary mb-1.5">Reason (optional)</label>
                <textarea v-model="rejectForm.reason" class="input min-h-20 resize-none mb-4" placeholder="Provide a reason for rejection…" />
                <div class="flex gap-2">
                    <button @click="showRejectModal = false" class="btn-secondary flex-1">Cancel</button>
                    <button @click="rejectOrder" :disabled="rejectForm.processing" class="btn-danger flex-1">Confirm Reject</button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
