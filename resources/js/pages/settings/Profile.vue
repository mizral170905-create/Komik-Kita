<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import DeleteUser from '@/components/DeleteUser.vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { edit } from '@/routes/profile';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Pengaturan profil',
                href: edit(),
            },
        ],
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);
const initials = computed(() =>
    user.value.name
        .split(' ')
        .map((part) => part.charAt(0))
        .slice(0, 2)
        .join('')
        .toUpperCase(),
);
</script>

<template>
    <Head title="Pengaturan profil" />

    <h1 class="sr-only">Pengaturan profil</h1>

    <div class="flex flex-col space-y-6">
        <Heading
            variant="small"
            title="Profil publik"
            description="Informasi ini tampil di profil dan karya kamu"
        />

        <Form
            v-bind="ProfileController.update.form()"
            class="space-y-6"
            v-slot="{ errors, processing }"
        >
            <div class="flex items-center gap-4">
                <Avatar class="size-16 rounded-xl">
                    <AvatarImage
                        v-if="user.avatar_url"
                        :src="user.avatar_url"
                        :alt="user.name"
                    />
                    <AvatarFallback
                        class="rounded-xl bg-primary/10 text-lg font-bold text-primary"
                        >{{ initials }}</AvatarFallback
                    >
                </Avatar>
                <div class="grid flex-1 gap-2">
                    <Label for="avatar">Foto profil</Label>
                    <Input
                        id="avatar"
                        type="file"
                        name="avatar"
                        accept="image/png,image/jpeg,image/webp"
                        class="cursor-pointer file:mr-3 file:rounded-md file:bg-primary/10 file:px-3 file:py-1 file:text-primary"
                    />
                    <p class="text-xs text-muted-foreground">
                        JPG, PNG, atau WebP. Maksimal 2 MB.
                    </p>
                    <InputError :message="errors.avatar" />
                </div>
            </div>

            <div class="grid gap-2">
                <Label for="name">Nama tampilan</Label>
                <Input
                    id="name"
                    name="name"
                    :default-value="user.name"
                    required
                    autocomplete="name"
                    placeholder="Nama lengkap"
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="username">Username</Label>
                <div class="relative">
                    <span
                        class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-muted-foreground"
                        >@</span
                    >
                    <Input
                        id="username"
                        name="username"
                        :default-value="user.username"
                        required
                        autocomplete="username"
                        placeholder="username"
                        class="pl-8"
                    />
                </div>
                <InputError :message="errors.username" />
            </div>

            <div class="grid gap-2">
                <Label for="email">Email</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    :default-value="user.email"
                    required
                    autocomplete="email"
                    placeholder="Email"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <Label for="bio">Bio</Label>
                <textarea
                    id="bio"
                    name="bio"
                    rows="4"
                    class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                    placeholder="Ceritakan sedikit tentang dirimu atau karya-karyamu..."
                    :value="user.bio ?? ''"
                ></textarea>
                <InputError :message="errors.bio" />
            </div>

            <Button :disabled="processing" data-test="update-profile-button"
                >Simpan perubahan</Button
            >
        </Form>
    </div>

    <DeleteUser />
</template>
