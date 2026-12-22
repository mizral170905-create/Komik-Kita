<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { Lock, Mail } from '@lucide/vue';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { update } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Buat password baru',
        description: 'Masukkan password baru untuk mengamankan akunmu kembali.',
    },
});

const props = defineProps<{
    token: string;
    email: string;
    passwordRules: string;
}>();

const inputEmail = ref(props.email);
</script>

<template>
    <Head title="Reset password" />

    <Form
        v-bind="update.form()"
        :transform="(data) => ({ ...data, token, email })"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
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
                        autocomplete="email"
                        v-model="inputEmail"
                        class="h-11 rounded-xl bg-muted/40 pl-10 text-muted-foreground"
                        readonly
                    />
                </div>
                <InputError :message="errors.email" class="mt-1" />
            </div>

            <div class="grid gap-2">
                <Label for="password" class="text-sm font-medium"
                    >Password baru</Label
                >
                <div class="relative">
                    <Lock
                        class="pointer-events-none absolute top-1/2 left-3.5 z-10 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <PasswordInput
                        id="password"
                        name="password"
                        autocomplete="new-password"
                        autofocus
                        placeholder="Minimal 8 karakter"
                        class="h-11 rounded-xl pl-10"
                        :passwordrules="passwordRules"
                    />
                </div>
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation" class="text-sm font-medium">
                    Ulangi password baru
                </Label>
                <div class="relative">
                    <Lock
                        class="pointer-events-none absolute top-1/2 left-3.5 z-10 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <PasswordInput
                        id="password_confirmation"
                        name="password_confirmation"
                        autocomplete="new-password"
                        placeholder="Ulangi password"
                        class="h-11 rounded-xl pl-10"
                        :passwordrules="passwordRules"
                    />
                </div>
                <InputError :message="errors.password_confirmation" />
            </div>

            <Button
                type="submit"
                class="mt-2 h-11 w-full rounded-xl bg-gradient-to-r from-violet-600 to-pink-600 font-semibold text-white shadow-lg shadow-violet-600/25 transition hover:opacity-95"
                :disabled="processing"
                data-test="reset-password-button"
            >
                <Spinner v-if="processing" />
                Simpan password baru
            </Button>
        </div>
    </Form>
</template>
