<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { Plus, Search, Package, Edit2, Archive, AlertTriangle } from 'lucide-vue-next';

const props = defineProps({
    products:   Object,
    categories: Array,
    filters:    Object,
});

const search = ref(props.filters?.search ?? '');
const status = ref(props.filters?.status ?? '');

function applyFilters() {
    router.get(route('products.index'), { search: search.value, status: status.value }, { preserveState: true, replace: true });
}

let searchTimer = null;
watch(search, () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(applyFilters, 350);
});
watch(status, applyFilters);

const formatCurrency = (v) =>
    new Intl.NumberFormat('en-SA', { style: 'currency', currency: 'SAR' }).format(v ?? 0);

const statusClass = (s) => ({
    active:   'badge-success',
    inactive: 'badge-neutral',
    archived: 'badge-neutral',
}[s] ?? 'badge-neutral');

function archiveProduct(id) {
    if (!confirm('Archive this product?')) return;
    router.patch(route('products.archive', id));
}
</script>

<template>
    <Head title="Products" />
    <AppLayout>
        <!-- Header -->
        <div class="section-header mb-6">
            <div>
                <h1 class="text-xl font-bold text-text-primary">Products</h1>
                <p class="text-sm text-text-secondary mt-0.5">Manage your product catalogue</p>
            </div>
            <Link :href="route('products.create')" class="btn-primary">
                <Plus class="w-4 h-4" /> Add Product
            </Link>
        </div>

        <!-- Filters -->
        <div class="card mb-4 flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-tertiary" />
                <input v-model="search" type="text" placeholder="Search by name or SKU…" class="input pl-9" />
            </div>
            <select v-model="status" class="input sm:w-44">
                <option value="">All Statuses</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="archived">Archived</option>
            </select>
        </div>

        <!-- Empty state -->
        <div v-if="!products?.data?.length" class="card flex flex-col items-center justify-center py-16 text-center">
            <Package class="w-10 h-10 text-text-tertiary mb-3" />
            <h3 class="text-sm font-semibold text-text-primary mb-1">No products found</h3>
            <p class="text-xs text-text-secondary mb-4">{{ search || status ? 'Try changing your filters.' : 'Start by adding your first product.' }}</p>
            <Link :href="route('products.create')" class="btn-primary">
                <Plus class="w-4 h-4" /> Add Product
            </Link>
        </div>

        <!-- Table -->
        <div v-else>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="product in products.data" :key="product.id">
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-surface-overlay border border-border flex items-center justify-center shrink-0 overflow-hidden">
                                        <img v-if="product.image_url" :src="product.image_url" :alt="product.name_en" class="w-full h-full object-cover" />
                                        <Package v-else class="w-5 h-5 text-text-tertiary" />
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-text-primary truncate">{{ product.name_en }}</p>
                                        <p class="text-[11px] text-text-tertiary font-mono">{{ product.sku }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-text-secondary text-xs">{{ product.category?.name_en ?? '—' }}</td>
                            <td class="font-medium">{{ formatCurrency(product.price) }}</td>
                            <td>
                                <div class="flex items-center gap-1.5">
                                    <span :class="product.stock_qty <= (product.min_stock_alert ?? 0) ? 'text-status-danger font-semibold' : 'text-text-primary'">
                                        {{ product.stock_qty ?? 0 }}
                                    </span>
                                    <span v-if="product.stock_qty <= (product.min_stock_alert ?? 0)" class="badge-warning">
                                        <AlertTriangle class="w-2.5 h-2.5" /> Low
                                    </span>
                                </div>
                            </td>
                            <td><span :class="statusClass(product.status)">{{ product.status }}</span></td>
                            <td>
                                <div class="flex items-center gap-1 justify-end">
                                    <Link :href="route('products.edit', product.id)" class="btn-ghost p-1.5 rounded-lg" title="Edit">
                                        <Edit2 class="w-4 h-4" />
                                    </Link>
                                    <button class="btn-ghost p-1.5 rounded-lg text-text-tertiary hover:text-status-danger" title="Archive" @click="archiveProduct(product.id)">
                                        <Archive class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="products.links?.length > 3" class="flex justify-center gap-1 mt-4">
                <template v-for="link in products.links" :key="link.label">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        :class="['px-3 py-1.5 text-xs rounded-lg border transition-colors', link.active ? 'bg-brand-solid text-white border-brand-solid' : 'border-border text-text-secondary hover:bg-surface-overlay']"
                        v-html="link.label"
                    />
                    <span
                        v-else
                        :class="['px-3 py-1.5 text-xs rounded-lg border border-border text-text-disabled', link.active ? 'bg-brand-solid text-white' : '']"
                        v-html="link.label"
                    />
                </template>
            </div>
        </div>
    </AppLayout>
</template>
