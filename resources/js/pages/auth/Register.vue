<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import {
    ArrowRight,
    BookOpen,
    Check,
    Lock,
    Mail,
    PenTool,
    UserRound,
} from '@lucide/vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { store } from '@/routes/register';

defineProps<{
    passwordRules: string;
}>();

defineOptions({
    layout: {
        title: 'Buat akun KomikKita',
        description:
            'Satu akun untuk membaca, menerbitkan komik, dan terhubung dengan komunitas.',
    },
});
</script>

<template>
    <Head title="Daftar" />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-5"
    >
        <div class="grid gap-4">
            <div class="grid gap-2">
                <Label for="name" class="text-sm font-medium"
                    >Nama tampilan</Label
                >
                <div class="relative">
                    <UserRound
                        class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <Input
                        id="name"
                        type="text"
                        required
                        v-focus
                        :tabindex="1"
                        autocomplete="name"
                        name="name"
                        placeholder="Nama lengkap atau nama pena"
                        class="h-11 rounded-xl pl-10"
                    />
                </div>
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="username" class="text-sm font-medium"
                    >Username</Label
                >
                <div class="relative">
                    <span
                        class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-sm font-medium text-muted-foreground"
                        >@</span
                    >
                    <Input
                        id="username"
                        type="text"
                        required
                        :tabindex="2"
                        autocomplete="username"
                        name="username"
                        placeholder="username_kamu"
                        class="h-11 rounded-xl pl-9"
                    />
                </div>
                <p class="text-xs text-muted-foreground">
                    Huruf, angka, dan garis bawah. Akan menjadi alamat profil
                    kamu.
                </p>
                <InputError :message="errors.username" />
            </div>

            <div class="grid gap-2">
                <Label for="email" class="text-sm font-medium">Email</Label>
                <div class="relative">
                    <Mail
                        class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <Input
                        id="email"
                        type="email"
                        required
                        :tabindex="3"
                        autocomplete="email"
                        name="email"
                        placeholder="nama@email.com"
                        class="h-11 rounded-xl pl-10"
                    />
                </div>
                <InputError :message="errors.email" />
            </div>

            <fieldset class="grid gap-2.5">
                <legend class="mb-1 text-sm font-medium">Saya ingin...</legend>
                <div class="grid grid-cols-2 gap-3">
                    <label
                        class="group relative flex cursor-pointer flex-col gap-2.5 rounded-2xl border border-input bg-background p-4 transition hover:border-primary/50 has-checked:border-primary has-checked:bg-primary/5 has-checked:shadow-lg has-checked:shadow-primary/10"
                    >
                        <input
                            type="radio"
                            name="account_type"
                            value="reader"
                            checked
                            class="sr-only"
                        />
                        <span
                            class="flex size-9 items-center justify-center rounded-xl bg-violet-500/10 text-violet-600 transition group-hover:scale-105 dark:text-violet-300"
                        >
                            <BookOpen class="size-4.5" />
                        </span>
                        <span class="text-sm font-semibold">Membaca</span>
                        <span
                            class="text-xs leading-relaxed text-muted-foreground"
                            >Jelajahi dan simpan komik favorit</span
                        >
                        <span
                            class="absolute top-3 right-3 flex size-5 items-center justify-center rounded-full border border-border bg-background text-transparent transition group-has-checked:border-primary group-has-checked:bg-primary group-has-checked:text-primary-foreground"
                        >
                            <Check class="size-3" />
                        </span>
                    </label>
                    <label
                        class="group relative flex cursor-pointer flex-col gap-2.5 rounded-2xl border border-input bg-background p-4 transition hover:border-primary/50 has-checked:border-primary has-checked:bg-primary/5 has-checked:shadow-lg has-checked:shadow-primary/10"
                    >
                        <input
                            type="radio"
                            name="account_type"
                            value="creator"
                            class="sr-only"
                        />
                        <span
                            class="flex size-9 items-center justify-center rounded-xl bg-pink-500/10 text-pink-600 transition group-hover:scale-105 dark:text-pink-300"
                        >
                            <PenTool class="size-4.5" />
                        </span>
                        <span class="text-sm font-semibold">Berkarya</span>
                        <span
                            class="text-xs leading-relaxed text-muted-foreground"
                            >Terbitkan komik dan bangun komunitas</span
                        >
                        <span
                            class="absolute top-3 right-3 flex size-5 items-center justify-center rounded-full border border-border bg-background text-transparent transition group-has-checked:border-primary group-has-checked:bg-primary group-has-checked:text-primary-foreground"
                        >
                            <Check class="size-3" />
                        </span>
                    </label>
                </div>
                <InputError :message="errors.account_type" />
            </fieldset>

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
                        required
                        :tabindex="4"
                        autocomplete="new-password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        class="h-11 rounded-xl pl-10"
                        :passwordrules="passwordRules"
                    />
                </div>
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation" class="text-sm font-medium">
                    Ulangi password
                </Label>
                <div class="relative">
                    <Lock
                        class="pointer-events-none absolute top-1/2 left-3.5 z-10 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <PasswordInput
                        id="password_confirmation"
                        required
                        :tabindex="5"
                        autocomplete="new-password"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        class="h-11 rounded-xl pl-10"
                        :passwordrules="passwordRules"
                    />
                </div>
                <InputError :message="errors.password_confirmation" />
            </div>

            <Button
                type="submit"
                class="mt-2 h-11 w-full rounded-xl bg-gradient-to-r from-violet-600 to-pink-600 font-semibold text-white shadow-lg shadow-violet-600/25 transition hover:opacity-95 hover:shadow-violet-600/35"
                tabindex="6"
                :disabled="processing"
                data-test="register-user-button"
            >
                <Spinner v-if="processing" />
                <template v-else>
                    Buat akun
                    <ArrowRight class="size-4" />
                </template>
            </Button>
        </div>

        <p class="text-center text-sm text-muted-foreground">
            Sudah punya akun?
            <TextLink
                :href="login()"
                class="font-semibold text-primary"
                :tabindex="7"
            >
                Masuk di sini
            </TextLink>
        </p>
    </Form>
</template>
