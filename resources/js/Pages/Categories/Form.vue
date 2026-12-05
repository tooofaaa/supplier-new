<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save } from 'lucide-vue-next';

const props = defineProps({
    category:   Object,
    categories: Array,
});

const isEdit  = !!props.category;
const form    = useForm({
    name_en:    props.category?.name_en    ?? '',
    name_ar:    props.category?.name_ar    ?? '',
    parent_id:  props.category?.parent_id  ?? '',
    sort_order: props.category?.sort_order ?? 0,
});

// Filter out the current category from parent options (can't be its own parent)
const parentOptions = (props.categories ?? []).filter(c => c.id !== props.category?.id);

function submit() {
    if (isEdit) {
        form.patch(route('categories.update', props.category.id));
    } else {
        form.post(route('categories.store'));
    }
}
</script>

<template>
    <Head :title="isEdit ? 'Edit Category' : 'Add Category'" />
    <AppLayout>
        <div class="max-w-lg">
            <!-- Header -->
            <div class="flex items-center gap-3 mb-6">
                <Link :href="route('categories.index')" class="btn-ghost p-2 rounded-lg">
                    <ArrowLeft class="w-4 h-4" />
                </Link>
                <div>
                    <h1 class="text-xl font-bold text-text-primary">{{ isEdit ? 'Edit Category' : 'Add Category' }}</h1>
                    <p class="text-sm text-text-secondary mt-0.5">{{ isEdit ? 'Update category details' : 'Create a new product category' }}</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-4">
                <div class="card space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Name (English) <span class="text-status-danger">*</span></label>
                        <input v-model="form.name_en" type="text" class="input" placeholder="Category name" required />
                        <p v-if="form.errors.name_en" class="mt-1 text-xs text-status-danger">{{ form.errors.name_en }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Name (Arabic)</label>
                        <input v-model="form.name_ar" type="text" class="input" placeholder="اسم الفئة" dir="rtl" />
                        <p v-if="form.errors.name_ar" class="mt-1 text-xs text-status-danger">{{ form.errors.name_ar }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Parent Category</label>
                        <select v-model="form.parent_id" class="input">
                            <option value="">— None (root category) —</option>
                            <option v-for="cat in parentOptions" :key="cat.id" :value="cat.id">{{ cat.name_en }}</option>
                        </select>
                        <p v-if="form.errors.parent_id" class="mt-1 text-xs text-status-danger">{{ form.errors.parent_id }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Sort Order</label>
                        <input v-model="form.sort_order" type="number" min="0" class="input" placeholder="0" />
                        <p class="mt-1 text-xs text-text-tertiary">Lower numbers appear first. Default is 0.</p>
                        <p v-if="form.errors.sort_order" class="mt-1 text-xs text-status-danger">{{ form.errors.sort_order }}</p>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <Link :href="route('categories.index')" class="btn-secondary">Cancel</Link>
                    <button type="submit" :disabled="form.processing" class="btn-primary">
                        <Save class="w-4 h-4" />
                        {{ form.processing ? 'Saving…' : (isEdit ? 'Save Changes' : 'Create Category') }}
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
