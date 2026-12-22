<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Bell, BellOff, CheckCheck, Heart, MessageCircle, UserPlus } from '@lucide/vue';
import EmptyState from '@/components/EmptyState.vue';
import Paginator from '@/components/Paginator.vue';
import UserAvatar from '@/components/UserAvatar.vue';
import { Button } from '@/components/ui/button';
import type { AppNotification, Paginator as PaginatorType } from '@/types';

defineProps<{
    notifications: PaginatorType<AppNotification>;
    unreadCount: number;
}>();

const icons = {
    like: Heart,
    comment: MessageCircle,
    follow: UserPlus,
};

function open(notification: AppNotification): void {
    router.post(
        `/notifications/${notification.id}/read`,
        {},
        {
            preserveScroll: true,
            onSuccess: () => router.visit(notification.data.url),
        },
    );
}

function markAll(): void {
    router.post('/notifications/read-all', {}, { preserveScroll: true });
}

function timeAgo(date: string): string {
    const diff = Date.now() - new Date(date).getTime();
    const minutes = Math.floor(diff / 60000);

    if (minutes < 1) return 'baru saja';
    if (minutes < 60) return `${minutes} menit lalu`;

    const hours = Math.floor(minutes / 60);
    if (hours < 24) return `${hours} jam lalu`;

    const days = Math.floor(hours / 24);
    if (days < 30) return `${days} hari lalu`;

    return new Date(date).toLocaleDateString('id-ID');
}
</script>

<template>
    <Head title="Notifikasi" />

    <div class="surface-glow border-b border-border/60">
        <div
            class="mx-auto flex w-full max-w-4xl flex-wrap items-end justify-between gap-4 px-4 py-10 sm:px-6 lg:px-8"
        >
            <div>
                <h1 class="text-3xl font-black tracking-tight">
                    <span class="text-gradient">Notifikasi</span>
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    {{ unreadCount }} belum dibaca
                </p>
            </div>
            <Button
                v-if="unreadCount > 0"
                variant="outline"
                size="sm"
                class="rounded-full"
                @click="markAll"
            >
                <CheckCheck class="size-4" />
                Tandai semua dibaca
            </Button>
        </div>
    </div>

    <div class="mx-auto w-full max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <div v-if="notifications.data.length" class="space-y-2">
            <button
                v-for="notification in notifications.data"
                :key="notification.id"
                type="button"
                class="flex w-full items-start gap-4 rounded-2xl border p-4 text-left transition hover:border-primary/40"
                :class="
                    notification.read_at
                        ? 'border-border/60 bg-card'
                        : 'border-primary/30 bg-primary/5'
                "
                @click="open(notification)"
            >
                <span
                    class="flex size-10 shrink-0 items-center justify-center rounded-xl"
                    :class="
                        notification.read_at
                            ? 'bg-muted text-muted-foreground'
                            : 'bg-primary/15 text-primary'
                    "
                >
                    <component
                        :is="icons[notification.data.type as keyof typeof icons] ?? Bell"
                        class="size-5"
                    />
                </span>

                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2">
                        <UserAvatar
                            v-if="notification.data.actor"
                            :name="notification.data.actor.name"
                            :src="notification.data.actor.avatar_url"
                            size="xs"
                        />
                        <p
                            class="text-sm"
                            :class="
                                notification.read_at
                                    ? 'text-muted-foreground'
                                    : 'font-medium text-foreground'
                            "
                        >
                            {{ notification.data.message }}
                        </p>
                    </div>
                    <p class="mt-1 text-xs text-muted-foreground">
                        {{ timeAgo(notification.created_at) }}
                    </p>
                </div>

                <span
                    v-if="!notification.read_at"
                    class="mt-2 size-2 shrink-0 rounded-full bg-pink-500"
                />
            </button>
        </div>

        <EmptyState
            v-else
            title="Belum ada notifikasi"
            description="Aktivitas suka, komentar, dan pengikut baru akan muncul di sini."
        >
            <template #icon>
                <BellOff class="size-6" />
            </template>
        </EmptyState>

        <Paginator :paginator="notifications" />

        <p class="mt-6 text-center text-xs text-muted-foreground">
            <Link href="/settings/profile" class="hover:text-primary"
                >Atur profil</Link
            >
            untuk memudahkan orang lain menemukanmu.
        </p>
    </div>
</template>
