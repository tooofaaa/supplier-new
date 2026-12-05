<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Building2, FileText, CreditCard, Upload, X, Plus, Save, CheckCircle } from 'lucide-vue-next';

const props = defineProps({
    supplier:     Object,
    documents:    Array,
    bankAccounts: Array,
});

const activeTab = ref('info');
const tabs = [
    { id: 'info',     label: 'Company Info',  icon: Building2 },
    { id: 'docs',     label: 'Documents',     icon: FileText  },
    { id: 'banking',  label: 'Bank Accounts', icon: CreditCard },
];

// Company form
const companyForm = useForm({
    supplier_name:  props.supplier?.supplier_name ?? '',
    cr_number:      props.supplier?.cr_number     ?? '',
    vat_number:     props.supplier?.vat_number    ?? '',
    address:        props.supplier?.address       ?? '',
    contact_name:   props.supplier?.contact_name  ?? '',
    phone:          props.supplier?.phone         ?? '',
    website_url:    props.supplier?.website_url   ?? '',
});

function saveCompany() {
    companyForm.patch(route('company.profile.update'));
}

// Document upload
const docUploadForms = {
    cr_cert:              useForm({ cr_cert:              null }),
    vat_cert:             useForm({ vat_cert:             null }),
    chamber_of_commerce:  useForm({ chamber_of_commerce:  null }),
};

function handleDocUpload(type, event) {
    const file = event.target.files[0];
    if (!file) return;
    docUploadForms[type][type] = file;
    docUploadForms[type].post(route('company.documents.upload'), { forceFormData: true });
}

const docLabels = {
    cr_cert:             'Commercial Registration (CR)',
    vat_cert:            'VAT Certificate',
    chamber_of_commerce: 'Chamber of Commerce',
};

const getDoc = (type) => props.documents?.find(d => d.type === type);

// Bank account form
const showBankForm = ref(false);
const bankForm = useForm({
    iban:                 '',
    account_holder_name:  '',
    bank_name:            '',
});

function addBankAccount() {
    bankForm.post(route('company.bank-accounts.store'), {
        onSuccess: () => { showBankForm.value = false; bankForm.reset(); },
    });
}

function removeBankAccount(id) {
    if (!confirm('Remove this bank account?')) return;
    useForm({}).delete(route('company.bank-accounts.destroy', id));
}
</script>

<template>
    <Head title="Company Profile" />
    <AppLayout>
        <div class="mb-6">
            <h1 class="text-xl font-bold text-text-primary">Company Profile</h1>
            <p class="text-sm text-text-secondary mt-0.5">Manage your company information and documents</p>
        </div>

        <!-- Tabs -->
        <div class="flex gap-1 mb-6 border-b border-border">
            <button
                v-for="tab in tabs"
                :key="tab.id"
                @click="activeTab = tab.id"
                :class="[
                    'flex items-center gap-1.5 px-3 py-2.5 text-xs font-medium rounded-t-lg border-b-2 -mb-px transition-colors',
                    activeTab === tab.id
                        ? 'border-brand text-brand'
                        : 'border-transparent text-text-secondary hover:text-text-primary hover:bg-surface-overlay',
                ]"
            >
                <component :is="tab.icon" class="w-3.5 h-3.5" />
                {{ tab.label }}
            </button>
        </div>

        <!-- Company Info -->
        <div v-if="activeTab === 'info'" class="max-w-2xl">
            <form @submit.prevent="saveCompany" class="space-y-4">
                <div class="card">
                    <h2 class="text-sm font-semibold text-text-primary mb-4">Business Details</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Company Name <span class="text-status-danger">*</span></label>
                            <input v-model="companyForm.supplier_name" type="text" class="input" required />
                            <p v-if="companyForm.errors.supplier_name" class="mt-1 text-xs text-status-danger">{{ companyForm.errors.supplier_name }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-text-secondary mb-1.5">CR Number</label>
                                <input v-model="companyForm.cr_number" type="text" class="input" />
                                <p v-if="companyForm.errors.cr_number" class="mt-1 text-xs text-status-danger">{{ companyForm.errors.cr_number }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-text-secondary mb-1.5">VAT Number</label>
                                <input v-model="companyForm.vat_number" type="text" class="input" />
                                <p v-if="companyForm.errors.vat_number" class="mt-1 text-xs text-status-danger">{{ companyForm.errors.vat_number }}</p>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Business Address</label>
                            <textarea v-model="companyForm.address" class="input min-h-20 resize-none" />
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h2 class="text-sm font-semibold text-text-primary mb-4">Contact Details</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Contact Name</label>
                            <input v-model="companyForm.contact_name" type="text" class="input" />
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-text-secondary mb-1.5">Phone</label>
                                <input v-model="companyForm.phone" type="tel" class="input" />
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-text-secondary mb-1.5">Website</label>
                                <input v-model="companyForm.website_url" type="url" class="input" placeholder="https://" />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" :disabled="companyForm.processing" class="btn-primary">
                        <Save class="w-4 h-4" />
                        {{ companyForm.processing ? 'Saving…' : 'Save Changes' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Documents -->
        <div v-if="activeTab === 'docs'" class="max-w-2xl space-y-4">
            <div v-for="type in Object.keys(docLabels)" :key="type" class="card">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <p class="text-sm font-semibold text-text-primary">{{ docLabels[type] }}</p>
                        <p v-if="getDoc(type)" class="text-xs text-text-secondary mt-0.5 flex items-center gap-1">
                            <CheckCircle class="w-3 h-3 text-status-success" />
                            Uploaded {{ new Date(getDoc(type).created_at).toLocaleDateString('en-SA', { day: 'numeric', month: 'short', year: 'numeric' }) }}
                        </p>
                        <p v-else class="text-xs text-status-warning mt-0.5">Not uploaded</p>
                    </div>
                    <span v-if="getDoc(type)" class="badge-success">Verified</span>
                    <span v-else class="badge-warning">Missing</span>
                </div>

                <label :for="'upload-' + type" class="flex items-center gap-2 cursor-pointer w-fit">
                    <span class="btn-secondary text-xs">
                        <Upload class="w-3.5 h-3.5" />
                        {{ getDoc(type) ? 'Replace' : 'Upload' }}
                    </span>
                    <input :id="'upload-' + type" type="file" class="sr-only" accept=".pdf,.jpg,.jpeg,.png" @change="handleDocUpload(type, $event)" />
                </label>
            </div>
        </div>

        <!-- Bank Accounts -->
        <div v-if="activeTab === 'banking'" class="max-w-2xl">
            <div class="space-y-3 mb-4">
                <div v-for="acc in bankAccounts" :key="acc.id" class="card flex items-start justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-brand-soft flex items-center justify-center shrink-0">
                            <CreditCard class="w-4 h-4 text-brand" />
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-text-primary">{{ acc.bank_name }}</p>
                            <p class="text-xs font-mono text-text-secondary">{{ acc.iban }}</p>
                            <p class="text-xs text-text-tertiary">{{ acc.account_holder_name }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span v-if="acc.is_primary" class="badge-success">Primary</span>
                        <button @click="removeBankAccount(acc.id)" class="btn-ghost p-1.5 rounded-lg text-text-tertiary hover:text-status-danger">
                            <X class="w-4 h-4" />
                        </button>
                    </div>
                </div>

                <div v-if="!bankAccounts?.length" class="card flex flex-col items-center py-10 text-center">
                    <CreditCard class="w-8 h-8 text-text-tertiary mb-2" />
                    <p class="text-sm text-text-secondary">No bank accounts added yet</p>
                </div>
            </div>

            <!-- Add bank account -->
            <div v-if="showBankForm" class="card mb-3">
                <h3 class="text-sm font-semibold text-text-primary mb-4">Add Bank Account</h3>
                <form @submit.prevent="addBankAccount" class="space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">IBAN <span class="text-status-danger">*</span></label>
                        <input v-model="bankForm.iban" type="text" class="input font-mono" placeholder="SA0000000000000000000000" required />
                        <p v-if="bankForm.errors.iban" class="mt-1 text-xs text-status-danger">{{ bankForm.errors.iban }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Account Holder Name <span class="text-status-danger">*</span></label>
                        <input v-model="bankForm.account_holder_name" type="text" class="input" required />
                        <p v-if="bankForm.errors.account_holder_name" class="mt-1 text-xs text-status-danger">{{ bankForm.errors.account_holder_name }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Bank Name <span class="text-status-danger">*</span></label>
                        <input v-model="bankForm.bank_name" type="text" class="input" placeholder="e.g. Al Rajhi Bank" required />
                        <p v-if="bankForm.errors.bank_name" class="mt-1 text-xs text-status-danger">{{ bankForm.errors.bank_name }}</p>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" class="btn-secondary" @click="showBankForm = false">Cancel</button>
                        <button type="submit" :disabled="bankForm.processing" class="btn-primary">
                            <Save class="w-4 h-4" /> Add Account
                        </button>
                    </div>
                </form>
            </div>

            <button v-if="!showBankForm" @click="showBankForm = true" class="btn-secondary w-full justify-center">
                <Plus class="w-4 h-4" /> Add Bank Account
            </button>
        </div>
    </AppLayout>
</template>
