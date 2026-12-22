<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    BookOpen,
    Flame,
    PenTool,
    Sparkles,
    TrendingUp,
    Users,
} from '@lucide/vue';
import ComicCard from '@/components/ComicCard.vue';
import UserAvatar from '@/components/UserAvatar.vue';
import type { Category, Chapter, Comic, Creator } from '@/types';

defineProps<{
    popularComics: Comic[];
    latestComics: Comic[];
    categories: Category[];
    creators: Creator[];
    updates: (Chapter & { comic: Comic })[];
    stats: {
        comics: number;
        creators: number;
        readers: number;
        chapters: number;
    };
}>();

function formatNumber(value: number): string {
    if (value >= 1000) {
        return `${(value / 1000).toFixed(1)}K`;
    }

    return String(value);
}
</script>

<template>
    <Head title="Baca, Berkarya, dan Berbagi Cerita" />

    <section class="relative overflow-hidden">
        <div
            class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_left,var(--tw-gradient-stops))] from-violet-500/20 via-fuchsia-500/10 to-transparent"
        />
        <div
            class="pointer-events-none absolute -top-24 right-0 size-[32rem] rounded-full bg-pink-500/10 blur-3xl"
        />

        <div
            class="relative mx-auto grid w-full max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-24"
        >
            <div class="space-y-7">
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-primary/30 bg-primary/10 px-3 py-1 text-xs font-semibold text-primary"
                >
                    <Sparkles class="size-3.5" />
                    Platform komik lokal komunitas Indonesia
                </span>

                <h1
                    class="text-4xl leading-[1.05] font-black tracking-tight sm:text-5xl lg:text-6xl"
                >
                    Baca, Berkarya, dan
                    <span class="text-gradient">Berbagi Cerita.</span>
                </h1>

                <p class="max-w-xl text-base text-muted-foreground sm:text-lg">
                    Temukan komik lokal terbaik, ikuti kreator favoritmu, dan
                    bagikan ceritamu sendiri. Semua dalam satu komunitas yang
                    tumbuh bersama.
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    <Link
                        href="/comics"
                        class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-violet-600 to-pink-600 px-6 py-3 text-sm font-semibold text-white shadow-xl shadow-violet-600/30 transition hover:-translate-y-0.5 hover:opacity-95"
                    >
                        <BookOpen class="size-4" />
                        Mulai membaca
                    </Link>
                    <Link
                        href="/register"
                        class="inline-flex items-center gap-2 rounded-full border border-border bg-card px-6 py-3 text-sm font-semibold transition hover:-translate-y-0.5 hover:border-primary/50 hover:bg-primary/5"
                    >
                        <PenTool class="size-4" />
                        Jadi kreator
                    </Link>
                </div>

                <dl class="grid max-w-lg grid-cols-4 gap-4 pt-4">
                    <div>
                        <dt class="text-xs text-muted-foreground">Komik</dt>
                        <dd class="text-2xl font-black">
                            {{ formatNumber(stats.comics) }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted-foreground">Chapter</dt>
                        <dd class="text-2xl font-black">
                            {{ formatNumber(stats.chapters) }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted-foreground">Kreator</dt>
                        <dd class="text-2xl font-black">
                            {{ formatNumber(stats.creators) }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted-foreground">Pembaca</dt>
                        <dd class="text-2xl font-black">
                            {{ formatNumber(stats.readers) }}
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="relative">
                <div
                    class="grid grid-cols-3 gap-4 [perspective:1200px] sm:gap-5"
                >
                    <div
                        v-for="(comic, index) in popularComics.slice(0, 3)"
                        :key="comic.id"
                        class="overflow-hidden rounded-2xl border border-border/60 shadow-2xl transition duration-500 hover:-translate-y-2 hover:rotate-0"
                        :class="[
                            index === 0
                                ? '-rotate-3'
                                : index === 2
                                  ? 'rotate-3'
                                  : '-translate-y-4',
                            index === 1 ? 'mt-6' : '',
                        ]"
                    >
                        <Link :href="`/comics/${comic.slug}`" class="block">
                            <img
                                v-if="comic.cover_url"
                                :src="comic.cover_url"
                                :alt="comic.title"
                                class="aspect-[2/3] w-full object-cover"
                            />
                            <div
                                v-else
                                class="flex aspect-[2/3] items-center justify-center bg-gradient-to-br from-violet-600 to-pink-600 text-3xl font-black text-white"
                            >
                                {{ comic.title.charAt(0) }}
                            </div>
                        </Link>
                    </div>
                </div>
                <div
                    class="absolute -bottom-3 left-1/2 flex -translate-x-1/2 items-center gap-2 rounded-full border border-border bg-card/90 px-4 py-2 text-xs font-medium shadow-lg backdrop-blur"
                >
                    <Flame class="size-4 text-pink-500" />
                    {{ popularComics.length }} komik populer minggu ini
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-4 flex flex-wrap items-center gap-2">
            <Link
                v-for="category in categories"
                :key="category.id"
                :href="`/comics?category=${category.slug}`"
                class="rounded-full border border-border bg-card px-4 py-2 text-sm font-medium transition hover:border-primary/50 hover:bg-primary/5 hover:text-primary"
            >
                {{ category.name }}
                <span class="text-xs text-muted-foreground">
                    {{ category.comics_count ?? 0 }}
                </span>
            </Link>
        </div>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 pb-14 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-end justify-between">
            <div>
                <h2 class="flex items-center gap-2 text-2xl font-black">
                    <TrendingUp class="size-6 text-primary" />
                    Populer sekarang
                </h2>
                <p class="mt-1 text-sm text-muted-foreground">
                    Paling banyak dibaca komunitas minggu ini
                </p>
            </div>
            <Link
                href="/comics"
                class="inline-flex items-center gap-1 text-sm font-semibold text-primary hover:gap-2 transition-all"
            >
                Lihat semua <ArrowRight class="size-4" />
            </Link>
        </div>
        <div
            class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6"
        >
            <ComicCard
                v-for="comic in popularComics"
                :key="comic.id"
                :comic="comic"
            />
        </div>
    </section>

    <section class="border-y border-border/60 bg-muted/20 py-14">
        <div class="mx-auto grid w-full max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
            <div class="lg:col-span-2">
                <h2 class="mb-6 flex items-center gap-2 text-2xl font-black">
                    <Sparkles class="size-6 text-pink-500" />
                    Baru dirilis
                </h2>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4">
                    <ComicCard
                        v-for="comic in latestComics.slice(0, 4)"
                        :key="comic.id"
                        :comic="comic"
                    />
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="text-sm font-bold tracking-wide uppercase text-muted-foreground">
                    Update chapter terbaru
                </h3>
                <Link
                    v-for="update in updates"
                    :key="update.id"
                    :href="`/read/${update.comic.slug}/${update.id}`"
                    class="flex items-center gap-3 rounded-xl border border-border/60 bg-card p-3 transition hover:border-primary/40 hover:bg-primary/5"
                >
                    <img
                        v-if="update.comic.cover_url"
                        :src="update.comic.cover_url"
                        :alt="update.comic.title"
                        class="h-14 w-10 shrink-0 rounded-md object-cover"
                    />
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold">
                            {{ update.comic.title }}
                        </p>
                        <p class="truncate text-xs text-muted-foreground">
                            Ch. {{ update.number }} · {{ update.title }}
                        </p>
                    </div>
                    <span class="text-[10px] text-muted-foreground">
                        {{
                            update.published_at
                                ? new Date(update.published_at).toLocaleDateString(
                                      'id-ID',
                                      { day: 'numeric', month: 'short' },
                                  )
                                : ''
                        }}
                    </span>
                </Link>
            </div>
        </div>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-end justify-between">
            <div>
                <h2 class="flex items-center gap-2 text-2xl font-black">
                    <Users class="size-6 text-primary" />
                    Kreator pilihan
                </h2>
                <p class="mt-1 text-sm text-muted-foreground">
                    Kenali orang-orang di balik cerita favoritmu
                </p>
            </div>
            <Link
                href="/creators"
                class="inline-flex items-center gap-1 text-sm font-semibold text-primary hover:gap-2 transition-all"
            >
                Semua kreator <ArrowRight class="size-4" />
            </Link>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <Link
                v-for="creator in creators"
                :key="creator.id"
                :href="`/profile/${creator.username}`"
                class="group flex flex-col items-center rounded-2xl border border-border/60 bg-card p-6 text-center transition hover:-translate-y-1 hover:border-primary/40 hover:shadow-lg hover:shadow-primary/5"
            >
                <UserAvatar
                    :name="creator.name"
                    :src="creator.avatar_url"
                    size="xl"
                    class="mb-3"
                />
                <h3 class="font-bold group-hover:text-primary">
                    {{ creator.name }}
                </h3>
                <p class="text-xs text-muted-foreground">
                    @{{ creator.username }}
                </p>
                <div class="mt-3 flex items-center gap-4 text-xs text-muted-foreground">
                    <span
                        ><strong class="text-foreground">{{
                            creator.published_comics_count ?? 0
                        }}</strong>
                        komik</span
                    >
                    <span
                        ><strong class="text-foreground">{{
                            creator.followers_count ?? 0
                        }}</strong>
                        pengikut</span
                    >
                </div>
            </Link>
        </div>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        <div
            class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-violet-600 via-fuchsia-600 to-pink-600 px-6 py-12 text-center text-white sm:px-12"
        >
            <div
                class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(255,255,255,0.25),transparent_45%)]"
            />
            <div class="relative mx-auto max-w-2xl space-y-4">
                <h2 class="text-3xl font-black sm:text-4xl">
                    Ceritamu layak dibaca dunia.
                </h2>
                <p class="text-white/85">
                    Bergabung sebagai kreator, terbitkan komikmu, dan bangun
                    komunitas pembaca yang setia. Gratis, terbuka untuk siapa
                    saja.
                </p>
                <Link
                    href="/register"
                    class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-bold text-violet-700 shadow-xl transition hover:-translate-y-0.5"
                >
                    Mulai berkarya sekarang
                    <ArrowRight class="size-4" />
                </Link>
            </div>
        </div>
    </section>
</template>
