<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { ArrowRight, Lock, Mail } from '@lucide/vue';
import PasskeyVerify from '@/components/PasskeyVerify.vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Masuk ke akunmu',
        description:
            'Lanjutkan membaca, berkarya, dan berbagi cerita bersama komunitas KomikKita.',
    },
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();
</script>

<template>
    <Head title="Masuk" />

    <div
        v-if="status"
        class="mb-5 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-3.5 py-2.5 text-sm font-medium text-emerald-600 dark:text-emerald-400"
    >
        {{ status }}
    </div>

    <PasskeyVerify
        label="Masuk dengan passkey"
        loading-label="Memverifikasi..."
        separator="atau lanjut dengan email"
    />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-5"
    >
        <div class="grid gap-4">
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
                        required
                        v-focus
                        :tabindex="1"
                        autocomplete="email"
                        placeholder="nama@email.com"
                        class="h-11 rounded-xl pl-10"
                    />
                </div>
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <div class="flex items-center justify-between gap-2">
                    <Label for="password" class="text-sm font-medium"
                        >Password</Label
                    >
                    <TextLink
                        v-if="canResetPassword"
                        :href="request()"
                        class="text-xs font-medium"
                        :tabindex="5"
                    >
                        Lupa password?
                    </TextLink>
                </div>
                <div class="relative">
                    <Lock
                        class="pointer-events-none absolute top-1/2 left-3.5 z-10 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <PasswordInput
                        id="password"
                        name="password"
                        required
                        :tabindex="2"
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        class="h-11 rounded-xl pl-10"
                    />
                </div>
                <InputError :message="errors.password" />
            </div>

            <Label
                for="remember"
                class="flex w-fit cursor-pointer items-center gap-2.5 text-sm font-normal text-muted-foreground"
            >
                <Checkbox id="remember" name="remember" :tabindex="3" />
                <span>Ingat saya di perangkat ini</span>
            </Label>

            <Button
                type="submit"
                class="mt-2 h-11 w-full rounded-xl bg-gradient-to-r from-violet-600 to-pink-600 font-semibold text-white shadow-lg shadow-violet-600/25 transition hover:opacity-95 hover:shadow-violet-600/35"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" />
                <template v-else>
                    Masuk
                    <ArrowRight class="size-4" />
                </template>
            </Button>
        </div>

        <p class="text-center text-sm text-muted-foreground">
            Belum punya akun?
            <TextLink
                :href="register()"
                class="font-semibold text-primary"
                :tabindex="5"
            >
                Daftar gratis
            </TextLink>
        </p>
    </Form>
</template>
