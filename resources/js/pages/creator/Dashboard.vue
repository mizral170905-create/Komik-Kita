<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    BookOpen,
    Eye,
    Heart,
    Layers,
    MessageCircle,
    PlusCircle,
    TrendingUp,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import CreatorNav from '@/components/CreatorNav.vue';
import EmptyState from '@/components/EmptyState.vue';
import { Button } from '@/components/ui/button';
import creator from '@/routes/creator';
import type { Chapter, Comic, Comment } from '@/types';

const props = defineProps<{
    comics: (Comic & { chapters_count: number; comments_count: number })[];
    stats: {
        comics: number;
        published: number;
        views: number;
        likes: number;
        comments: number;
        followers: number;
    };
    recentComments: (Comment & { comic: Comic })[];
    recentChapters: (Chapter & { comic: Comic; pages_count: number })[];
    weeklyViews: { label: string; value: number }[];
}>();

const maxViews = computed(() =>
    Math.max(...props.weeklyViews.map((item) => item.value), 1),
);

function formatNumber(value: number): string {
    return new Intl.NumberFormat('id-ID').format(value ?? 0);
}

function timeAgo(date: string): string {
    const diff = Date.now() - new Date(date).getTime();
    const hours = Math.floor(diff / 3600000);

    if (hours < 24) return `${Math.max(1, hours)} jam lalu`;

    return `${Math.floor(hours / 24)} hari lalu`;
}
</script>

<template>
    <Head title="Studio Kreator" />

    <CreatorNav />

    <div class="mx-auto w-full max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black tracking-tight">
                    Ringkasan <span class="text-gradient">Kreator</span>
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Pantau performa komik dan interaksi pembaca.
                </p>
            </div>
            <Button as-child class="rounded-full">
                <Link href="/creator/comics/create">
                    <PlusCircle class="size-4" />
                    Komik baru
                </Link>
            </Button>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
            <div
                class="rounded-2xl border border-border/60 bg-gradient-to-br from-violet-500 to-fuchsia-500 p-4 text-white"
            >
                <BookOpen class="size-5 opacity-80" />
                <p class="mt-3 text-2xl font-black">{{ stats.comics }}</p>
                <p class="text-xs opacity-85">Total komik</p>
            </div>
            <div class="rounded-2xl border border-border/60 bg-card p-4">
                <Layers class="size-5 text-primary" />
                <p class="mt-3 text-2xl font-black">{{ stats.published }}</p>
                <p class="text-xs text-muted-foreground">Terbit</p>
            </div>
            <div class="rounded-2xl border border-border/60 bg-card p-4">
                <Eye class="size-5 text-sky-500" />
                <p class="mt-3 text-2xl font-black">
                    {{ formatNumber(stats.views) }}
                </p>
                <p class="text-xs text-muted-foreground">Total dibaca</p>
            </div>
            <div class="rounded-2xl border border-border/60 bg-card p-4">
                <Heart class="size-5 text-pink-500" />
                <p class="mt-3 text-2xl font-black">{{ stats.likes }}</p>
                <p class="text-xs text-muted-foreground">Total suka</p>
            </div>
            <div class="rounded-2xl border border-border/60 bg-card p-4">
                <MessageCircle class="size-5 text-violet-500" />
                <p class="mt-3 text-2xl font-black">{{ stats.comments }}</p>
                <p class="text-xs text-muted-foreground">Komentar</p>
            </div>
            <div class="rounded-2xl border border-border/60 bg-card p-4">
                <Users class="size-5 text-amber-500" />
                <p class="mt-3 text-2xl font-black">{{ stats.followers }}</p>
                <p class="text-xs text-muted-foreground">Pengikut</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1fr_360px]">
            <section class="rounded-2xl border border-border/60 bg-card p-5">
                <h2 class="flex items-center gap-2 font-bold">
                    <TrendingUp class="size-4 text-primary" />
                    Estimasi pembaca 7 hari
                </h2>
                <div class="mt-6 flex h-44 items-end gap-3">
                    <div
                        v-for="bar in weeklyViews"
                        :key="bar.label"
                        class="flex flex-1 flex-col items-center gap-2"
                    >
                        <span class="text-[10px] text-muted-foreground">{{
                            formatNumber(bar.value)
                        }}</span>
                        <div
                            class="w-full rounded-t-lg bg-gradient-to-t from-violet-600 to-pink-500 transition-all"
                            :style="{
                                height: `${Math.max(
                                    6,
                                    (bar.value / maxViews) * 100,
                                )}%`,
                            }"
                        />
                        <span
                            class="text-[10px] font-medium text-muted-foreground"
                            >{{ bar.label }}</span
                        >
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-border/60 bg-card p-5">
                <h2 class="mb-4 flex items-center gap-2 font-bold">
                    <Layers class="size-4 text-pink-500" />
                    Chapter terbaru
                </h2>
                <div class="space-y-3">
                    <Link
                        v-for="chapter in recentChapters"
                        :key="chapter.id"
                        :href="
                            creator.comics.edit.url({
                                comic: chapter.comic.slug,
                            })
                        "
                        class="block rounded-xl bg-muted/40 p-3 transition hover:bg-primary/5"
                    >
                        <p class="truncate text-sm font-semibold">
                            {{ chapter.comic?.title }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            Ch. {{ chapter.number }} · {{ chapter.title }} ·
                            {{ chapter.pages_count }} halaman
                        </p>
                    </Link>
                    <p
                        v-if="!recentChapters.length"
                        class="text-sm text-muted-foreground"
                    >
                        Belum ada chapter.
                    </p>
                </div>
            </section>
        </div>

        <section>
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-xl font-bold">Komik kamu</h2>
                <Link
                    href="/creator/comics"
                    class="inline-flex items-center gap-1 text-sm font-medium text-primary transition-all hover:gap-2"
                    >Kelola semua <ArrowRight class="size-4" />
                </Link>
            </div>

            <div
                v-if="comics.length"
                class="overflow-hidden rounded-2xl border border-border/60 bg-card"
            >
                <div
                    v-for="comic in comics"
                    :key="comic.id"
                    class="flex flex-wrap items-center gap-4 border-b border-border/50 p-4 last:border-b-0"
                >
                    <img
                        v-if="comic.cover_url"
                        :src="comic.cover_url"
                        :alt="comic.title"
                        class="h-16 w-11 rounded-md object-cover"
                    />
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <Link
                                :href="
                                    creator.comics.edit.url({
                                        comic: comic.slug,
                                    })
                                "
                                class="truncate font-semibold hover:text-primary"
                                >{{ comic.title }}</Link
                            >
                            <span
                                class="rounded-full px-2 py-0.5 text-[10px] font-bold"
                                :class="
                                    comic.is_published
                                        ? 'bg-emerald-500/15 text-emerald-600'
                                        : 'bg-amber-500/15 text-amber-600'
                                "
                                >{{
                                    comic.is_published ? 'PUBLISHED' : 'DRAFT'
                                }}</span
                            >
                        </div>
                        <p class="text-xs text-muted-foreground">
                            {{ comic.chapters_count }} chapter ·
                            {{ formatNumber(comic.views_count) }} dibaca ·
                            {{ comic.likes_count }} suka
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <Button
                            as-child
                            size="sm"
                            variant="outline"
                            class="rounded-full"
                        >
                            <Link
                                :href="
                                    creator.comics.edit.url({
                                        comic: comic.slug,
                                    })
                                "
                                >Kelola</Link
                            >
                        </Button>
                        <Button
                            v-if="comic.is_published"
                            as-child
                            size="sm"
                            variant="ghost"
                            class="rounded-full"
                        >
                            <Link :href="`/comics/${comic.slug}`"
                                >Lihat publik</Link
                            >
                        </Button>
                    </div>
                </div>
            </div>

            <EmptyState
                v-else
                title="Belum ada komik"
                description="Mulai karyamu pertama dan terbitkan ke pembaca."
            >
                <Button as-child class="rounded-full">
                    <Link href="/creator/comics/create">Buat komik</Link>
                </Button>
            </EmptyState>
        </section>

        <section class="rounded-2xl border border-border/60 bg-card p-5">
            <h2 class="mb-4 flex items-center gap-2 font-bold">
                <MessageCircle class="size-4 text-primary" />
                Komentar terbaru
            </h2>
            <div class="space-y-3">
                <div
                    v-for="comment in recentComments"
                    :key="comment.id"
                    class="rounded-xl bg-muted/40 p-3"
                >
                    <p class="text-xs font-semibold">
                        {{ comment.user.name }}
                        <span class="font-normal text-muted-foreground"
                            >di {{ comment.comic?.title }} ·
                            {{ timeAgo(comment.created_at) }}</span
                        >
                    </p>
                    <p class="mt-1 text-sm">{{ comment.body }}</p>
                </div>
                <p
                    v-if="!recentComments.length"
                    class="text-sm text-muted-foreground"
                >
                    Belum ada komentar masuk.
                </p>
            </div>
        </section>
    </div>
</template>
