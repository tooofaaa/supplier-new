<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Building2, User, FileText, CreditCard, ChevronRight, CheckCircle, Upload, X } from 'lucide-vue-next';

const props = defineProps({
    supplier: Object,
    bankAccounts: Array,
    documents:    Array,
});

const currentStep = ref(1);
const totalSteps  = 4;

const steps = [
    { n: 1, label: 'Company',  icon: Building2 },
    { n: 2, label: 'Contact',  icon: User },
    { n: 3, label: 'Documents',icon: FileText },
    { n: 4, label: 'Banking',  icon: CreditCard },
];

// Forms per step
const companyForm = useForm({
    supplier_name: props.supplier?.supplier_name ?? '',
    cr_number:     props.supplier?.cr_number     ?? '',
    vat_number:    props.supplier?.vat_number    ?? '',
    address:       props.supplier?.address       ?? '',
});

const contactForm = useForm({
    contact_name:  props.supplier?.contact_name  ?? '',
    phone:         props.supplier?.phone         ?? '',
    website_url:   props.supplier?.website_url   ?? '',
});

const docForm = useForm({
    cr_cert:              null,
    vat_cert:             null,
    chamber_of_commerce:  null,
});

const bankForm = useForm({
    iban:                 '',
    account_holder_name:  '',
    bank_name:            '',
});

const docPreviews = ref({ cr_cert: null, vat_cert: null, chamber_of_commerce: null });

function handleFile(field, event) {
    const file = event.target.files[0];
    if (!file) return;
    docForm[field] = file;
    docPreviews.value[field] = file.name;
}

function clearFile(field) {
    docForm[field] = null;
    docPreviews.value[field] = null;
}

function submitStep() {
    if (currentStep.value === 1) {
        companyForm.post(route('onboarding.step', 1), { onSuccess: () => currentStep.value++ });
    } else if (currentStep.value === 2) {
        contactForm.post(route('onboarding.step', 2), { onSuccess: () => currentStep.value++ });
    } else if (currentStep.value === 3) {
        docForm.post(route('onboarding.step', 3), { forceFormData: true, onSuccess: () => currentStep.value++ });
    } else if (currentStep.value === 4) {
        bankForm.post(route('onboarding.submit'), {});
    }
}

const isProcessing = computed(() => [companyForm, contactForm, docForm, bankForm][currentStep.value - 1].processing);

const docFields = [
    { key: 'cr_cert',             label: 'Commercial Registration (CR)', required: true  },
    { key: 'vat_cert',            label: 'VAT Certificate',               required: true  },
    { key: 'chamber_of_commerce', label: 'Chamber of Commerce',           required: false },
];
</script>

<template>
    <Head title="Supplier Onboarding" />
    <AppLayout>
        <div class="max-w-2xl mx-auto">

            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-xl font-bold text-text-primary">Complete Your Profile</h1>
                <p class="text-sm text-text-secondary mt-1">Step {{ currentStep }} of {{ totalSteps }} — Get verified to start selling</p>
            </div>

            <!-- Progress bar -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-3">
                    <div
                        v-for="step in steps"
                        :key="step.n"
                        class="flex flex-col items-center gap-1 flex-1"
                    >
                        <div
                            :class="[
                                'w-9 h-9 rounded-full flex items-center justify-center transition-all border-2',
                                step.n < currentStep  ? 'bg-status-success border-status-success text-white' :
                                step.n === currentStep? 'bg-brand-solid border-brand text-white' :
                                                        'bg-surface-overlay border-border text-text-tertiary',
                            ]"
                        >
                            <CheckCircle v-if="step.n < currentStep" class="w-4 h-4" />
                            <component v-else :is="step.icon" class="w-4 h-4" />
                        </div>
                        <span :class="['text-[10px] font-medium', step.n === currentStep ? 'text-brand' : 'text-text-tertiary']">
                            {{ step.label }}
                        </span>
                    </div>
                </div>
                <div class="relative h-1.5 bg-surface-overlay rounded-full overflow-hidden">
                    <div
                        class="absolute left-0 top-0 h-full bg-brand-solid rounded-full transition-all duration-500"
                        :style="{ width: ((currentStep - 1) / (totalSteps - 1) * 100) + '%' }"
                    />
                </div>
            </div>

            <!-- Step card -->
            <div class="card">

                <!-- Step 1: Company -->
                <div v-if="currentStep === 1">
                    <h2 class="text-base font-semibold text-text-primary mb-5">Company Information</h2>
                    <form @submit.prevent="submitStep" class="space-y-4">
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Company Name <span class="text-status-danger">*</span></label>
                            <input v-model="companyForm.supplier_name" type="text" class="input" placeholder="Acme Trading Co." required />
                            <p v-if="companyForm.errors.supplier_name" class="mt-1 text-xs text-status-danger">{{ companyForm.errors.supplier_name }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-text-secondary mb-1.5">CR Number <span class="text-status-danger">*</span></label>
                                <input v-model="companyForm.cr_number" type="text" class="input" placeholder="1010xxxxxx" required />
                                <p v-if="companyForm.errors.cr_number" class="mt-1 text-xs text-status-danger">{{ companyForm.errors.cr_number }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-text-secondary mb-1.5">VAT Number</label>
                                <input v-model="companyForm.vat_number" type="text" class="input" placeholder="3xxxxxxxxxxxxxxxxx3" />
                                <p v-if="companyForm.errors.vat_number" class="mt-1 text-xs text-status-danger">{{ companyForm.errors.vat_number }}</p>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Business Address</label>
                            <textarea v-model="companyForm.address" class="input min-h-20 resize-none" placeholder="Street, City, Region, Saudi Arabia" />
                            <p v-if="companyForm.errors.address" class="mt-1 text-xs text-status-danger">{{ companyForm.errors.address }}</p>
                        </div>
                        <div class="flex justify-end pt-2">
                            <button type="submit" :disabled="isProcessing" class="btn-primary">
                                Next: Contact Info <ChevronRight class="w-4 h-4" />
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Step 2: Contact -->
                <div v-if="currentStep === 2">
                    <h2 class="text-base font-semibold text-text-primary mb-5">Contact Information</h2>
                    <form @submit.prevent="submitStep" class="space-y-4">
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Contact Name <span class="text-status-danger">*</span></label>
                            <input v-model="contactForm.contact_name" type="text" class="input" placeholder="John Smith" required />
                            <p v-if="contactForm.errors.contact_name" class="mt-1 text-xs text-status-danger">{{ contactForm.errors.contact_name }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Phone Number <span class="text-status-danger">*</span></label>
                            <input v-model="contactForm.phone" type="tel" class="input" placeholder="+966 5x xxx xxxx" required />
                            <p v-if="contactForm.errors.phone" class="mt-1 text-xs text-status-danger">{{ contactForm.errors.phone }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Website URL</label>
                            <input v-model="contactForm.website_url" type="url" class="input" placeholder="https://yourcompany.com" />
                            <p v-if="contactForm.errors.website_url" class="mt-1 text-xs text-status-danger">{{ contactForm.errors.website_url }}</p>
                        </div>
                        <div class="flex justify-between pt-2">
                            <button type="button" class="btn-secondary" @click="currentStep--">Back</button>
                            <button type="submit" :disabled="isProcessing" class="btn-primary">
                                Next: Documents <ChevronRight class="w-4 h-4" />
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Step 3: Documents -->
                <div v-if="currentStep === 3">
                    <h2 class="text-base font-semibold text-text-primary mb-1">Required Documents</h2>
                    <p class="text-xs text-text-secondary mb-5">Upload PDF or image files. Max 5 MB each.</p>
                    <form @submit.prevent="submitStep" class="space-y-4">
                        <div v-for="doc in docFields" :key="doc.key" class="rounded-xl border border-border p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-text-primary">
                                    {{ doc.label }}
                                    <span v-if="doc.required" class="text-status-danger">*</span>
                                </span>
                                <span v-if="docPreviews[doc.key]" class="badge-success">Uploaded</span>
                            </div>
                            <div v-if="docPreviews[doc.key]" class="flex items-center gap-2 text-xs text-text-secondary">
                                <FileText class="w-4 h-4 text-status-success shrink-0" />
                                <span class="truncate flex-1">{{ docPreviews[doc.key] }}</span>
                                <button type="button" @click="clearFile(doc.key)" class="text-status-danger hover:text-status-danger/70 transition-colors">
                                    <X class="w-4 h-4" />
                                </button>
                            </div>
                            <label v-else :for="'doc-' + doc.key" class="flex flex-col items-center gap-2 cursor-pointer py-4 rounded-lg border-2 border-dashed border-border hover:border-brand transition-colors">
                                <Upload class="w-6 h-6 text-text-tertiary" />
                                <span class="text-xs text-text-secondary">Click to upload or drag & drop</span>
                                <input :id="'doc-' + doc.key" type="file" class="sr-only" accept=".pdf,.jpg,.jpeg,.png" @change="handleFile(doc.key, $event)" />
                            </label>
                            <p v-if="docForm.errors[doc.key]" class="mt-1 text-xs text-status-danger">{{ docForm.errors[doc.key] }}</p>
                        </div>
                        <div class="flex justify-between pt-2">
                            <button type="button" class="btn-secondary" @click="currentStep--">Back</button>
                            <button type="submit" :disabled="isProcessing" class="btn-primary">
                                Next: Bank Account <ChevronRight class="w-4 h-4" />
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Step 4: Bank Account -->
                <div v-if="currentStep === 4">
                    <h2 class="text-base font-semibold text-text-primary mb-1">Bank Account</h2>
                    <p class="text-xs text-text-secondary mb-5">Required for receiving payments and withdrawals.</p>
                    <form @submit.prevent="submitStep" class="space-y-4">
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">IBAN <span class="text-status-danger">*</span></label>
                            <input v-model="bankForm.iban" type="text" class="input font-mono" placeholder="SA0000000000000000000000" required />
                            <p v-if="bankForm.errors.iban" class="mt-1 text-xs text-status-danger">{{ bankForm.errors.iban }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Account Holder Name <span class="text-status-danger">*</span></label>
                            <input v-model="bankForm.account_holder_name" type="text" class="input" placeholder="Name as on bank account" required />
                            <p v-if="bankForm.errors.account_holder_name" class="mt-1 text-xs text-status-danger">{{ bankForm.errors.account_holder_name }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Bank Name <span class="text-status-danger">*</span></label>
                            <input v-model="bankForm.bank_name" type="text" class="input" placeholder="e.g. Al Rajhi Bank" required />
                            <p v-if="bankForm.errors.bank_name" class="mt-1 text-xs text-status-danger">{{ bankForm.errors.bank_name }}</p>
                        </div>
                        <div class="rounded-xl bg-status-info/10 border border-status-info/20 p-4 text-xs text-text-secondary">
                            Your bank details are secured and used only for transferring your earnings.
                        </div>
                        <div class="flex justify-between pt-2">
                            <button type="button" class="btn-secondary" @click="currentStep--">Back</button>
                            <button type="submit" :disabled="isProcessing" class="btn-primary">
                                Submit for Review <CheckCircle class="w-4 h-4" />
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </AppLayout>
</template>
