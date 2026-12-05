<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Tags, Plus, Edit2, Trash2 } from 'lucide-vue-next';

const props = defineProps({
    categories: Array,
});

function deleteCategory(id) {
    if (!confirm('Delete this category?')) return;
    useForm({}).delete(route('categories.destroy', id));
}
</script>

<template>
    <Head title="Categories" />
    <AppLayout>
        <!-- Header -->
        <div class="section-header mb-6">
            <div>
                <h1 class="text-xl font-bold text-text-primary">Categories</h1>
                <p class="text-sm text-text-secondary mt-0.5">Organise your products into categories</p>
            </div>
            <Link :href="route('categories.create')" class="btn-primary">
                <Plus class="w-4 h-4" /> Add Category
            </Link>
        </div>

        <!-- Empty state -->
        <div v-if="!categories?.length" class="card flex flex-col items-center justify-center py-16 text-center">
            <Tags class="w-10 h-10 text-text-tertiary mb-3" />
            <h3 class="text-sm font-semibold text-text-primary mb-1">No categories yet</h3>
            <p class="text-xs text-text-secondary mb-4">Create categories to organise your products</p>
            <Link :href="route('categories.create')" class="btn-primary">
                <Plus class="w-4 h-4" /> Add Category
            </Link>
        </div>

        <!-- Categories table -->
        <div v-else class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Name (Arabic)</th>
                        <th>Parent</th>
                        <th>Sort Order</th>
                        <th>Products</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="cat in categories" :key="cat.id">
                        <td class="font-medium text-text-primary">{{ cat.name_en }}</td>
                        <td class="text-text-secondary" dir="rtl">{{ cat.name_ar ?? '—' }}</td>
                        <td class="text-text-secondary">
                            <span v-if="cat.parent">
                                <span class="badge-neutral">{{ cat.parent.name_en }}</span>
                            </span>
                            <span v-else class="text-text-tertiary text-xs">Root</span>
                        </td>
                        <td class="text-text-secondary">{{ cat.sort_order ?? 0 }}</td>
                        <td class="text-text-secondary">{{ cat.products_count ?? 0 }}</td>
                        <td>
                            <div class="flex items-center gap-1 justify-end">
                                <Link :href="route('categories.edit', cat.id)" class="btn-ghost p-1.5 rounded-lg" title="Edit">
                                    <Edit2 class="w-4 h-4" />
                                </Link>
                                <button
                                    class="btn-ghost p-1.5 rounded-lg text-text-tertiary hover:text-status-danger"
                                    title="Delete"
                                    @click="deleteCategory(cat.id)"
                                    :disabled="(cat.products_count ?? 0) > 0"
                                >
                                    <Trash2 class="w-4 h-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AppLayout>
</template>
