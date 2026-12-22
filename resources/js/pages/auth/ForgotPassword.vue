<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { ArrowLeft, Mail, Send } from '@lucide/vue';
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { email } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Lupa password?',
        description:
            'Masukkan email akunmu dan kami akan mengirim tautan untuk membuat password baru.',
    },
});

defineProps<{
    status?: string;
}>();
</script>

<template>
    <Head title="Lupa password" />

    <div
        v-if="status"
        class="mb-5 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-3.5 py-2.5 text-sm font-medium text-emerald-600 dark:text-emerald-400"
    >
        {{ status }}
    </div>

    <Form
        v-bind="email.form()"
        v-slot="{ errors, processing }"
        class="space-y-5"
    >
        <div class="grid gap-2">
            <Label for="email" class="text-sm font-medium">Email</Label>
            <div class="relative">
                <Mail
                    class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-muted-foreground"
                />
                <Input
                    id="email"
                    type="email"
                    name="email"
                    autocomplete="off"
                    v-focus
                    placeholder="nama@email.com"
                    class="h-11 rounded-xl pl-10"
                />
            </div>
            <InputError :message="errors.email" />
        </div>

        <Button
            class="h-11 w-full rounded-xl bg-gradient-to-r from-violet-600 to-pink-600 font-semibold text-white shadow-lg shadow-violet-600/25 transition hover:opacity-95"
            :disabled="processing"
            data-test="email-password-reset-link-button"
        >
            <Spinner v-if="processing" />
            <template v-else>
                <Send class="size-4" />
                Kirim tautan reset
            </template>
        </Button>
    </Form>

    <div class="mt-6 border-t border-border/60 pt-5">
        <TextLink
            :href="login()"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-muted-foreground hover:text-primary"
        >
            <ArrowLeft class="size-3.5" />
            Kembali ke halaman masuk
        </TextLink>
    </div>
</template>
