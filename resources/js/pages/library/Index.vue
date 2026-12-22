<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    BookMarked,
    BookOpen,
    Clock,
    History,
    Trash2,
} from '@lucide/vue';
import { ref } from 'vue';
import ComicCard from '@/components/ComicCard.vue';
import EmptyState from '@/components/EmptyState.vue';
import Paginator from '@/components/Paginator.vue';
import { Button } from '@/components/ui/button';
import type {
    Bookmark,
    Comic,
    Paginator as PaginatorType,
    ReadingHistory,
} from '@/types';

const props = defineProps<{
    bookmarks: PaginatorType<Bookmark & { comic: Comic }>;
    history: ReadingHistory[];
}>();

const tab = ref<'bookmarks' | 'history'>('bookmarks');

function removeBookmark(comic: Comic): void {
    router.post(
        `/comics/${comic.slug}/bookmark`,
        {},
        { preserveScroll: true, preserveState: true },
    );
}

function timeAgo(date: string): string {
    const diff = Date.now() - new Date(date).getTime();
    const hours = Math.floor(diff / 3600000);

    if (hours < 1) return 'baru saja';
    if (hours < 24) return `${hours} jam lalu`;

    const days = Math.floor(hours / 24);
    if (days < 30) return `${days} hari lalu`;

    return new Date(date).toLocaleDateString('id-ID');
}
</script>

<template>
    <Head title="Library Saya" />

    <div class="surface-glow border-b border-border/60">
        <div class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-black tracking-tight sm:text-4xl">
                Library <span class="text-gradient">Saya</span>
            </h1>
            <p class="mt-2 text-muted-foreground">
                Komik yang kamu simpan dan riwayat bacaan terakhir.
            </p>
        </div>
    </div>

    <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 inline-flex rounded-xl border border-border bg-card p-1">
            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold transition"
                :class="
                    tab === 'bookmarks'
                        ? 'bg-primary text-primary-foreground'
                        : 'text-muted-foreground hover:text-foreground'
                "
                @click="tab = 'bookmarks'"
            >
                <BookMarked class="size-4" />
                Disimpan
                <span class="text-xs opacity-70">{{ bookmarks.total }}</span>
            </button>
            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold transition"
                :class="
                    tab === 'history'
                        ? 'bg-primary text-primary-foreground'
                        : 'text-muted-foreground hover:text-foreground'
                "
                @click="tab = 'history'"
            >
                <History class="size-4" />
                Riwayat
                <span class="text-xs opacity-70">{{ history.length }}</span>
            </button>
        </div>

        <div v-if="tab === 'bookmarks'">
            <div
                v-if="bookmarks.data.length"
                class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6"
            >
                <div
                    v-for="bookmark in bookmarks.data"
                    :key="bookmark.id"
                    class="group relative"
                >
                    <ComicCard :comic="bookmark.comic" />
                    <button
                        type="button"
                        class="absolute top-2 left-2 rounded-full bg-black/60 p-1.5 text-white opacity-0 backdrop-blur transition hover:bg-destructive group-hover:opacity-100"
                        title="Hapus dari library"
                        @click="removeBookmark(bookmark.comic)"
                    >
                        <Trash2 class="size-3.5" />
                    </button>
                </div>
            </div>

            <EmptyState
                v-else
                title="Library masih kosong"
                description="Simpan komik favoritmu agar mudah dibaca lagi nanti."
            >
                <template #icon>
                    <BookMarked class="size-6" />
                </template>
                <Button as-child class="rounded-full">
                    <Link href="/comics">
                        <BookOpen class="size-4" />
                        Jelajahi komik
                    </Link>
                </Button>
            </EmptyState>

            <Paginator :paginator="bookmarks" />
        </div>

        <div v-else>
            <div v-if="history.length" class="space-y-3">
                <div
                    v-for="item in history"
                    :key="item.id"
                    class="flex items-center gap-4 rounded-2xl border border-border/60 bg-card p-3 transition hover:border-primary/40"
                >
                    <Link
                        :href="`/comics/${item.comic?.slug}`"
                        class="shrink-0"
                    >
                        <img
                            v-if="item.comic?.cover_url"
                            :src="item.comic.cover_url"
                            :alt="item.comic?.title"
                            class="h-20 w-14 rounded-lg object-cover"
                        />
                        <div
                            v-else
                            class="flex h-20 w-14 items-center justify-center rounded-lg bg-gradient-to-br from-violet-600 to-pink-600 text-xl font-black text-white"
                        >
                            {{ item.comic?.title?.charAt(0) }}
                        </div>
                    </Link>
                    <div class="min-w-0 flex-1">
                        <Link
                            :href="`/comics/${item.comic?.slug}`"
                            class="truncate font-bold hover:text-primary"
                            >{{ item.comic?.title }}</Link
                        >
                        <p class="text-xs text-muted-foreground">
                            Chapter {{ item.chapter?.number }} ·
                            {{ item.chapter?.title }}
                        </p>
                        <p
                            class="mt-1 inline-flex items-center gap-1 text-xs text-muted-foreground"
                        >
                            <Clock class="size-3" />
                            {{ timeAgo(item.updated_at) }} · halaman
                            {{ item.last_page }}
                        </p>
                    </div>
                    <Button as-child size="sm" class="rounded-full">
                        <Link
                            :href="`/read/${item.comic?.slug}/${item.chapter_id}`"
                        >
                            Lanjut baca
                        </Link>
                    </Button>
                </div>
            </div>

            <EmptyState
                v-else
                title="Belum ada riwayat"
                description="Mulai membaca komik dan progresmu akan tersimpan otomatis."
            >
                <template #icon>
                    <History class="size-6" />
                </template>
            </EmptyState>
        </div>
    </div>
</template>
