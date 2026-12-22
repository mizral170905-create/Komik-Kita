<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { Lock, ShieldCheck } from '@lucide/vue';
import {
    index as confirmOptions,
    store as confirmStore,
} from '@/actions/Laravel/Passkeys/Http/Controllers/PasskeyConfirmationController';
import InputError from '@/components/InputError.vue';
import PasskeyVerify from '@/components/PasskeyVerify.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/password/confirm';

defineOptions({
    layout: {
        title: 'Konfirmasi password',
        description:
            'Ini area aman aplikasi. Konfirmasi password sebelum melanjutkan.',
    },
});

const passkeyRoutes = {
    options: confirmOptions(),
    submit: confirmStore(),
};
</script>

<template>
    <Head title="Konfirmasi password" />

    <div
        class="mb-5 flex items-center gap-2.5 rounded-xl border border-primary/15 bg-primary/5 px-3.5 py-2.5 text-sm text-muted-foreground"
    >
        <ShieldCheck class="size-4 shrink-0 text-primary" />
        Verifikasi cepat untuk menjaga akunmu tetap aman.
    </div>

    <PasskeyVerify
        :routes="passkeyRoutes"
        label="Konfirmasi dengan passkey"
        loading-label="Mengonfirmasi..."
        separator="atau konfirmasi dengan password"
    />

    <Form
        v-bind="store.form()"
        reset-on-success
        v-slot="{ errors, processing }"
    >
        <div class="space-y-5">
            <div class="grid gap-2">
                <Label for="password" class="text-sm font-medium"
                    >Password</Label
                >
                <div class="relative">
                    <Lock
                        class="pointer-events-none absolute top-1/2 left-3.5 z-10 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <PasswordInput
                        id="password"
                        name="password"
                        class="h-11 rounded-xl pl-10"
                        required
                        autocomplete="current-password"
                        autofocus
                        placeholder="Masukkan password"
                    />
                </div>

                <InputError :message="errors.password" />
            </div>

            <Button
                class="h-11 w-full rounded-xl bg-gradient-to-r from-violet-600 to-pink-600 font-semibold text-white shadow-lg shadow-violet-600/25 transition hover:opacity-95"
                :disabled="processing"
                data-test="confirm-password-button"
            >
                <Spinner v-if="processing" />
                <template v-else>Konfirmasi password</template>
            </Button>
        </div>
    </Form>
</template>
