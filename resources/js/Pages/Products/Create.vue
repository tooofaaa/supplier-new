<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save } from 'lucide-vue-next';

const props = defineProps({
    categories: Array,
});

const form = useForm({
    name_en:          '',
    name_ar:          '',
    description_en:   '',
    sku:              '',
    barcode:          '',
    base_price:       '',
    cost_price:       '',
    unit_of_measure:  'piece',
    stock_quantity:   '',
    min_stock_alert:  '',
    category_id:      '',
    status:           'active',
});

function submit() {
    form.post(route('products.store'));
}

const uomOptions = ['piece', 'kg', 'g', 'litre', 'ml', 'box', 'carton', 'pack', 'pair', 'set', 'meter', 'sq_meter'];
</script>

<template>
    <Head title="Add Product" />
    <AppLayout>
        <div class="max-w-3xl">
            <!-- Header -->
            <div class="flex items-center gap-3 mb-6">
                <Link :href="route('products.index')" class="btn-ghost p-2 rounded-lg">
                    <ArrowLeft class="w-4 h-4" />
                </Link>
                <div>
                    <h1 class="text-xl font-bold text-text-primary">Add Product</h1>
                    <p class="text-sm text-text-secondary mt-0.5">Create a new product listing</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-4">

                <!-- Basic Info -->
                <div class="card">
                    <h2 class="text-sm font-semibold text-text-primary mb-4">Basic Information</h2>
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-text-secondary mb-1.5">Name (English) <span class="text-status-danger">*</span></label>
                                <input v-model="form.name_en" type="text" class="input" placeholder="Product name" required />
                                <p v-if="form.errors.name_en" class="mt-1 text-xs text-status-danger">{{ form.errors.name_en }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-text-secondary mb-1.5">Name (Arabic)</label>
                                <input v-model="form.name_ar" type="text" class="input" placeholder="اسم المنتج" dir="rtl" />
                                <p v-if="form.errors.name_ar" class="mt-1 text-xs text-status-danger">{{ form.errors.name_ar }}</p>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Description</label>
                            <textarea v-model="form.description_en" class="input min-h-24 resize-none" placeholder="Describe your product…" />
                            <p v-if="form.errors.description_en" class="mt-1 text-xs text-status-danger">{{ form.errors.description_en }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Category</label>
                            <select v-model="form.category_id" class="input">
                                <option value="">— Select category —</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name_en }}</option>
                            </select>
                            <p v-if="form.errors.category_id" class="mt-1 text-xs text-status-danger">{{ form.errors.category_id }}</p>
                        </div>
                    </div>
                </div>

                <!-- Identifiers -->
                <div class="card">
                    <h2 class="text-sm font-semibold text-text-primary mb-4">Identifiers</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">SKU <span class="text-status-danger">*</span></label>
                            <input v-model="form.sku" type="text" class="input font-mono" placeholder="PROD-001" required />
                            <p v-if="form.errors.sku" class="mt-1 text-xs text-status-danger">{{ form.errors.sku }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Barcode</label>
                            <input v-model="form.barcode" type="text" class="input font-mono" placeholder="Barcode / EAN" />
                            <p v-if="form.errors.barcode" class="mt-1 text-xs text-status-danger">{{ form.errors.barcode }}</p>
                        </div>
                    </div>
                </div>

                <!-- Pricing -->
                <div class="card">
                    <h2 class="text-sm font-semibold text-text-primary mb-4">Pricing</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Selling Price (SAR) <span class="text-status-danger">*</span></label>
                            <input v-model="form.base_price" type="number" step="0.01" min="0" class="input" placeholder="0.00" required />
                            <p v-if="form.errors.base_price" class="mt-1 text-xs text-status-danger">{{ form.errors.base_price }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Cost Price (SAR)</label>
                            <input v-model="form.cost_price" type="number" step="0.01" min="0" class="input" placeholder="0.00" />
                            <p v-if="form.errors.cost_price" class="mt-1 text-xs text-status-danger">{{ form.errors.cost_price }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Unit of Measure</label>
                            <select v-model="form.unit_of_measure" class="input">
                                <option v-for="u in uomOptions" :key="u" :value="u">{{ u }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Inventory -->
                <div class="card">
                    <h2 class="text-sm font-semibold text-text-primary mb-4">Inventory</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Stock Quantity <span class="text-status-danger">*</span></label>
                            <input v-model="form.stock_quantity" type="number" min="0" class="input" placeholder="0" required />
                            <p v-if="form.errors.stock_quantity" class="mt-1 text-xs text-status-danger">{{ form.errors.stock_quantity }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Low Stock Alert</label>
                            <input v-model="form.min_stock_alert" type="number" min="0" class="input" placeholder="e.g. 10" />
                            <p v-if="form.errors.min_stock_alert" class="mt-1 text-xs text-status-danger">{{ form.errors.min_stock_alert }}</p>
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div class="card">
                    <h2 class="text-sm font-semibold text-text-primary mb-4">Visibility</h2>
                    <div class="flex items-center gap-4">
                        <label v-for="opt in ['active', 'inactive']" :key="opt" class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" v-model="form.status" :value="opt" class="w-4 h-4 text-brand border-border focus:ring-brand" />
                            <span class="text-sm text-text-primary capitalize">{{ opt }}</span>
                        </label>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3">
                    <Link :href="route('products.index')" class="btn-secondary">Cancel</Link>
                    <button type="submit" :disabled="form.processing" class="btn-primary">
                        <Save class="w-4 h-4" />
                        {{ form.processing ? 'Saving…' : 'Save Product' }}
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
