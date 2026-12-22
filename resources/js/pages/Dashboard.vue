<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    BookMarked,
    BookOpen,
    Compass,
    Heart,
    Library,
    MessageCircle,
    Sparkles,
    UserPlus,
} from '@lucide/vue';
import { computed } from 'vue';
import ComicCard from '@/components/ComicCard.vue';
import EmptyState from '@/components/EmptyState.vue';
import { Button } from '@/components/ui/button';
import type {
    Bookmark,
    Comic,
    CommunityPost,
    ReadingHistory,
} from '@/types';

const props = defineProps<{
    continueReading: (ReadingHistory & {
        comic: Comic;
    })[];
    bookmarks: (Bookmark & { comic: Comic })[];
    recommended: Comic[];
    activity: CommunityPost[];
    stats: {
        bookmarks: number;
        reading: number;
        comments: number;
        following: number;
    };
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);

const statCards = computed(() => [
    {
        label: 'Komik dibaca',
        value: props.stats.reading,
        icon: BookOpen,
        class: 'from-violet-500 to-fuchsia-500',
    },
    {
        label: 'Disimpan',
        value: props.stats.bookmarks,
        icon: BookMarked,
        class: 'from-pink-500 to-rose-500',
    },
    {
        label: 'Komentar',
        value: props.stats.comments,
        icon: MessageCircle,
        class: 'from-sky-500 to-cyan-500',
    },
    {
        label: 'Mengikuti',
        value: props.stats.following,
        icon: UserPlus,
        class: 'from-amber-500 to-orange-500',
    },
]);

function timeAgo(date: string): string {
    const diff = Date.now() - new Date(date).getTime();
    const hours = Math.floor(diff / 3600000);

    if (hours < 1) return 'baru saja';
    if (hours < 24) return `${hours} jam lalu`;

    const days = Math.floor(hours / 24);
    return `${days} hari lalu`;
}
</script>

<template>
    <Head title="Dashboard" />

    <div class="surface-glow border-b border-border/60">
        <div
            class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-10 sm:px-6 lg:px-8"
        >
            <div>
                <p class="text-sm text-muted-foreground">Selamat datang kembali</p>
                <h1 class="text-3xl font-black tracking-tight">
                    Halo, <span class="text-gradient">{{ user.name }}</span>
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Lanjutkan bacaanmu atau temukan cerita baru hari ini.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <Button as-child class="rounded-full">
                    <Link href="/comics">
                        <Compass class="size-4" />
                        Jelajahi komik
                    </Link>
                </Button>
                <Button
                    v-if="user.role === 'creator' || user.role === 'admin'"
                    as-child
                    variant="outline"
                    class="rounded-full"
                >
                    <Link href="/creator/dashboard">
                        <Sparkles class="size-4" />
                        Studio kreator
                    </Link>
                </Button>
                <Button
                    v-if="user.role === 'admin'"
                    as-child
                    variant="outline"
                    class="rounded-full"
                >
                    <Link href="/admin/dashboard">Panel admin</Link>
                </Button>
            </div>
        </div>
    </div>

    <div class="mx-auto w-full max-w-7xl space-y-10 px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div
                v-for="card in statCards"
                :key="card.label"
                class="rounded-2xl border border-border/60 bg-card p-5"
            >
                <div class="flex items-center justify-between">
                    <span
                        class="flex size-10 items-center justify-center rounded-xl bg-gradient-to-br text-white"
                        :class="card.class"
                    >
                        <component :is="card.icon" class="size-5" />
                    </span>
                    <span class="text-3xl font-black">{{ card.value }}</span>
                </div>
                <p class="mt-3 text-sm text-muted-foreground">
                    {{ card.label }}
                </p>
            </div>
        </div>

        <section>
            <div class="mb-4 flex items-center justify-between">
                <h2 class="flex items-center gap-2 text-xl font-bold">
                    <Library class="size-5 text-primary" />
                    Lanjut baca
                </h2>
                <Link
                    href="/library"
                    class="text-sm font-medium text-primary hover:underline"
                    >Library</Link
                >
            </div>

            <div
                v-if="continueReading.length"
                class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4"
            >
                <Link
                    v-for="item in continueReading"
                    :key="item.id"
                    :href="`/read/${item.comic.slug}/${item.chapter_id}`"
                    class="group flex gap-3 rounded-2xl border border-border/60 bg-card p-3 transition hover:border-primary/40 hover:shadow-lg hover:shadow-primary/5"
                >
                    <img
                        v-if="item.comic.cover_url"
                        :src="item.comic.cover_url"
                        :alt="item.comic.title"
                        class="h-24 w-16 shrink-0 rounded-lg object-cover"
                    />
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-bold group-hover:text-primary">
                            {{ item.comic.title }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            Ch. {{ item.chapter?.number }} ·
                            {{ item.chapter?.title }}
                        </p>
                        <p class="mt-2 text-xs text-muted-foreground">
                            Halaman {{ item.last_page }} ·
                            {{ timeAgo(item.updated_at) }}
                        </p>
                        <span
                            class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-primary"
                            >Lanjut <ArrowRight class="size-3" />
                        </span>
                    </div>
                </Link>
            </div>

            <EmptyState
                v-else
                title="Belum ada bacaan"
                description="Mulai baca komik dan progresmu akan tersimpan otomatis."
            >
                <template #icon>
                    <BookOpen class="size-6" />
                </template>
                <Button as-child class="rounded-full">
                    <Link href="/comics">Cari komik</Link>
                </Button>
            </EmptyState>
        </section>

        <section>
            <div class="mb-4 flex items-center justify-between">
                <h2 class="flex items-center gap-2 text-xl font-bold">
                    <BookMarked class="size-5 text-pink-500" />
                    Tersimpan
                </h2>
                <Link
                    href="/library"
                    class="text-sm font-medium text-primary hover:underline"
                    >Lihat semua</Link
                >
            </div>

            <div
                v-if="bookmarks.length"
                class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6"
            >
                <ComicCard
                    v-for="bookmark in bookmarks"
                    :key="bookmark.id"
                    :comic="bookmark.comic"
                    :show-stats="false"
                />
            </div>
            <EmptyState
                v-else
                title="Belum ada komik tersimpan"
                description="Tekan tombol simpan pada komik favoritmu."
            />
        </section>

        <div class="grid gap-8 lg:grid-cols-[1fr_340px]">
            <section>
                <h2 class="mb-4 flex items-center gap-2 text-xl font-bold">
                    <Heart class="size-5 text-primary" />
                    Rekomendasi untukmu
                </h2>
                <div
                    class="grid grid-cols-2 gap-4 sm:grid-cols-4"
                >
                    <ComicCard
                        v-for="comic in recommended"
                        :key="comic.id"
                        :comic="comic"
                    />
                </div>
            </section>

            <section>
                <h2 class="mb-4 flex items-center gap-2 text-xl font-bold">
                    <MessageCircle class="size-5 text-pink-500" />
                    Aktivitas komunitas
                </h2>
                <div class="space-y-3">
                    <Link
                        v-for="post in activity"
                        :key="post.id"
                        :href="`/community/${post.id}`"
                        class="block rounded-xl border border-border/60 bg-card p-4 transition hover:border-primary/40"
                    >
                        <p class="flex items-center gap-2 text-xs text-muted-foreground">
                            <span class="font-semibold text-foreground">{{
                                post.user.name
                            }}</span>
                            {{ timeAgo(post.created_at) }}
                        </p>
                        <p class="mt-1 line-clamp-2 text-sm">{{ post.body }}</p>
                    </Link>
                </div>
                <Link
                    href="/community"
                    class="mt-3 inline-flex items-center gap-1 text-sm font-medium text-primary hover:gap-2 transition-all"
                    >Buka komunitas <ArrowRight class="size-3.5" />
                </Link>
            </section>
        </div>
    </div>
</template>
