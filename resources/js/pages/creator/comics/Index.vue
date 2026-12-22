<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    Eye,
    Heart,
    Layers,
    MessageCircle,
    Pencil,
    PlusCircle,
    Trash2,
} from '@lucide/vue';
import CreatorNav from '@/components/CreatorNav.vue';
import EmptyState from '@/components/EmptyState.vue';
import Paginator from '@/components/Paginator.vue';
import { Button } from '@/components/ui/button';
import creator from '@/routes/creator';
import type { Comic, Paginator as PaginatorType } from '@/types';

defineProps<{
    comics: PaginatorType<
        Comic & { chapters_count: number; comments_count: number }
    >;
}>();

function destroy(comic: Comic): void {
    if (
        !confirm(
            `Hapus "${comic.title}"? Semua chapter dan halaman juga akan dihapus.`,
        )
    ) {
        return;
    }

    router.delete(creator.comics.destroy.url({ comic: comic.slug }));
}

function formatNumber(value: number): string {
    return new Intl.NumberFormat('id-ID').format(value ?? 0);
}
</script>

<template>
    <Head title="Komik Saya" />

    <CreatorNav />

    <div class="mx-auto w-full max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black tracking-tight sm:text-3xl">
                    Komik <span class="text-gradient">Saya</span>
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Kelola komik, chapter, dan halaman yang sudah kamu buat.
                </p>
            </div>
            <Button as-child class="rounded-full">
                <Link href="/creator/comics/create">
                    <PlusCircle class="size-4" />
                    Komik baru
                </Link>
            </Button>
        </div>

        <div
            v-if="comics.data.length"
            class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3"
        >
            <div
                v-for="comic in comics.data"
                :key="comic.id"
                class="overflow-hidden rounded-2xl border border-border/60 bg-card"
            >
                <div class="flex gap-4 p-4">
                    <img
                        v-if="comic.cover_url"
                        :src="comic.cover_url"
                        :alt="comic.title"
                        class="h-32 w-22 shrink-0 rounded-xl object-cover"
                    />
                    <div
                        v-else
                        class="flex h-32 w-22 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-600 to-pink-600 text-2xl font-black text-white"
                    >
                        {{ comic.title.charAt(0) }}
                    </div>
                    <div class="min-w-0 flex-1">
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
                        <h2 class="mt-2 line-clamp-2 font-bold">
                            {{ comic.title }}
                        </h2>
                        <p class="text-xs text-muted-foreground">
                            {{ comic.category?.name ?? 'Tanpa kategori' }}
                        </p>
                        <div
                            class="mt-3 grid grid-cols-2 gap-1 text-xs text-muted-foreground"
                        >
                            <span class="inline-flex items-center gap-1">
                                <Eye class="size-3.5" />{{
                                    formatNumber(comic.views_count)
                                }}
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <Heart class="size-3.5" />{{
                                    comic.likes_count
                                }}
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <Layers class="size-3.5" />{{
                                    comic.chapters_count
                                }}
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <MessageCircle class="size-3.5" />{{
                                    comic.comments_count
                                }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex gap-2 border-t border-border/50 px-4 py-3">
                    <Button as-child size="sm" class="flex-1 rounded-full">
                        <Link
                            :href="
                                creator.comics.edit.url({ comic: comic.slug })
                            "
                        >
                            <Pencil class="size-3.5" />
                            Kelola
                        </Link>
                    </Button>
                    <Button
                        v-if="comic.is_published"
                        as-child
                        size="sm"
                        variant="outline"
                        class="rounded-full"
                    >
                        <Link :href="`/comics/${comic.slug}`">Lihat</Link>
                    </Button>
                    <Button
                        size="sm"
                        variant="ghost"
                        class="rounded-full text-destructive hover:bg-destructive/10"
                        @click="destroy(comic)"
                    >
                        <Trash2 class="size-3.5" />
                    </Button>
                </div>
            </div>
        </div>

        <EmptyState
            v-else
            title="Belum ada komik"
            description="Mulai komik pertamamu sekarang. Kamu bisa menyimpannya sebagai draft dulu."
        >
            <Button as-child class="rounded-full">
                <Link href="/creator/comics/create">
                    <PlusCircle class="size-4" />
                    Buat komik pertama
                </Link>
            </Button>
        </EmptyState>

        <Paginator :paginator="comics" />
    </div>
</template>
