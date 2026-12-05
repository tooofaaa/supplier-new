<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Eye, EyeOff, Mail, Lock, ArrowRight } from 'lucide-vue-next';
import { ref } from 'vue';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Sign in — Supplier Platform" />

    <div class="min-h-screen flex bg-surface-page">
        <!-- Left: branding -->
        <div class="hidden lg:flex flex-col justify-between w-96 bg-surface-base border-r border-border p-10 shrink-0">
            <div>
                <div class="flex items-center gap-3 mb-12">
                    <div class="w-9 h-9 rounded-xl bg-emerald-600 flex items-center justify-center">
                        <span class="text-white font-bold text-sm">S</span>
                    </div>
                    <span class="font-semibold text-text-primary">Product &amp; service</span>
                </div>

                <h1 class="text-2xl font-bold text-text-primary mb-3">Supplier Platform</h1>
                <p class="text-sm text-text-secondary leading-relaxed">
                    List your products, receive orders, and manage fulfillment on Saudi Arabia's leading B2B platform.
                </p>
            </div>

            <div class="space-y-4">
                <div v-for="feature in [
                    { icon: '📦', text: 'List unlimited products with variants and pricing' },
                    { icon: '🚚', text: 'Full order lifecycle management and fulfillment' },
                    { icon: '💰', text: 'Real-time earnings — withdraw any time' },
                    { icon: '📊', text: 'Performance scorecards and sales analytics' },
                ]" :key="feature.text" class="flex items-center gap-3">
                    <span class="text-lg">{{ feature.icon }}</span>
                    <span class="text-sm text-text-secondary">{{ feature.text }}</span>
                </div>
            </div>

            <p class="text-xs text-text-tertiary">
                © {{ new Date().getFullYear() }} Product &amp; service — Jupi Solutions
            </p>
        </div>

        <!-- Right: form -->
        <div class="flex flex-1 items-center justify-center p-6">
            <div class="w-full max-w-sm">
                <div class="flex items-center gap-2 mb-8 lg:hidden">
                    <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center">
                        <span class="text-white font-bold text-xs">S</span>
                    </div>
                    <span class="font-semibold text-text-primary">Supplier Platform</span>
                </div>

                <h2 class="text-xl font-bold text-text-primary mb-1">Sign in</h2>
                <p class="text-sm text-text-secondary mb-6">Welcome back! Enter your credentials to continue.</p>

                <div v-if="status" class="mb-4 text-sm text-status-success bg-status-success/10 border border-status-success/20 rounded-lg px-4 py-3">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Email address</label>
                        <div class="relative">
                            <Mail class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-tertiary" />
                            <input v-model="form.email" type="email" autocomplete="email" placeholder="you@company.com" class="input pl-9" :class="{ 'border-status-danger': form.errors.email }" required autofocus />
                        </div>
                        <p v-if="form.errors.email" class="mt-1 text-xs text-status-danger">{{ form.errors.email }}</p>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-xs font-medium text-text-secondary">Password</label>
                            <Link v-if="canResetPassword" :href="route('password.request')" class="text-xs text-emerald-600 dark:text-emerald-400 hover:underline">Forgot password?</Link>
                        </div>
                        <div class="relative">
                            <Lock class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-text-tertiary" />
                            <input v-model="form.password" :type="showPassword ? 'text' : 'password'" autocomplete="current-password" placeholder="Enter your password" class="input pl-9 pr-10" required />
                            <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-text-tertiary hover:text-text-secondary">
                                <Eye v-if="!showPassword" class="w-4 h-4" />
                                <EyeOff v-else class="w-4 h-4" />
                            </button>
                        </div>
                        <p v-if="form.errors.password" class="mt-1 text-xs text-status-danger">{{ form.errors.password }}</p>
                    </div>

                    <div class="flex items-center gap-2">
                        <input id="remember" v-model="form.remember" type="checkbox" class="w-4 h-4 rounded border-border text-emerald-600 focus:ring-emerald-500" />
                        <label for="remember" class="text-sm text-text-secondary">Remember me for 30 days</label>
                    </div>

                    <button type="submit" :disabled="form.processing" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 text-sm font-medium rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white transition-colors disabled:opacity-60">
                        <span v-if="!form.processing">Sign in</span>
                        <span v-else>Signing in...</span>
                        <ArrowRight v-if="!form.processing" class="w-4 h-4" />
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-text-secondary">
                    Not a supplier yet?
                    <Link :href="route('register')" class="text-emerald-600 dark:text-emerald-400 font-medium hover:underline">Apply now</Link>
                </p>
            </div>
        </div>
    </div>
</template>
