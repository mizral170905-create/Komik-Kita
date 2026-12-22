<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Bookmark, Eye, Layers, Heart } from '@lucide/vue';
import { computed } from 'vue';
import { Badge } from '@/components/ui/badge';
import type { Comic } from '@/types';

const props = withDefaults(
    defineProps<{
        comic: Comic;
        compact?: boolean;
        showStats?: boolean;
    }>(),
    { compact: false, showStats: true },
);

const statusLabel = computed(
    () =>
        ({
            ongoing: 'Ongoing',
            completed: 'Tamat',
            hiatus: 'Hiatus',
        })[props.comic.status] ?? props.comic.status,
);

const statusClass = computed(
    () =>
        ({
            ongoing: 'bg-emerald-500/90 text-white',
            completed: 'bg-violet-500/90 text-white',
            hiatus: 'bg-amber-500/90 text-white',
        })[props.comic.status] ?? 'bg-primary text-primary-foreground',
);

function formatCount(value: number): string {
    if (value >= 1_000_000) {
        return `${(value / 1_000_000).toFixed(1)}M`;
    }

    if (value >= 1_000) {
        return `${(value / 1_000).toFixed(1)}K`;
    }

    return String(value);
}
</script>

<template>
    <Link
        :href="`/comics/${comic.slug}`"
        class="group block overflow-hidden rounded-xl focus-visible:outline-none focus-visible:ring-3 focus-visible:ring-ring/50"
    >
        <div
            class="relative overflow-hidden rounded-xl border border-border/60 bg-muted shadow-sm transition-all duration-300 group-hover:-translate-y-1 group-hover:border-primary/40 group-hover:shadow-xl group-hover:shadow-primary/10"
            :class="compact ? 'aspect-[2/3]' : 'aspect-[2/3]'"
        >
            <img
                v-if="comic.cover_url"
                :src="comic.cover_url"
                :alt="`Cover ${comic.title}`"
                loading="lazy"
                class="size-full object-cover transition-transform duration-500 group-hover:scale-105"
            />
            <div
                v-else
                class="flex size-full items-center justify-center bg-gradient-to-br from-violet-600 to-pink-600 text-4xl font-black text-white/80"
            >
                {{ comic.title.charAt(0) }}
            </div>

            <div
                class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/10 to-transparent opacity-90"
            />

            <div class="absolute top-2 right-2 flex flex-col items-end gap-1">
                <span
                    class="rounded-full px-2 py-0.5 text-[10px] font-bold tracking-wide uppercase backdrop-blur"
                    :class="statusClass"
                >
                    {{ statusLabel }}
                </span>
                <span
                    v-if="comic.is_bookmarked"
                    class="rounded-full bg-black/60 p-1 text-white backdrop-blur"
                    title="Tersimpan di library"
                >
                    <Bookmark class="size-3 fill-current" />
                </span>
            </div>

            <div class="absolute right-0 bottom-0 left-0 space-y-1 p-3">
                <p
                    class="truncate text-[10px] font-semibold tracking-wider text-violet-200 uppercase"
                >
                    {{ comic.category?.name ?? 'Komik' }}
                </p>
                <h3
                    class="line-clamp-2 text-sm leading-tight font-bold text-white drop-shadow"
                >
                    {{ comic.title }}
                </h3>
                <p class="truncate text-xs text-white/70">
                    {{ comic.creator?.name }}
                </p>
            </div>
        </div>

        <div
            v-if="showStats"
            class="mt-2 flex items-center gap-3 px-0.5 text-xs text-muted-foreground"
        >
            <span class="inline-flex items-center gap-1">
                <Eye class="size-3.5" />
                {{ formatCount(comic.views_count ?? 0) }}
            </span>
            <span class="inline-flex items-center gap-1">
                <Heart class="size-3.5" />
                {{ formatCount(comic.likes_count ?? 0) }}
            </span>
            <span class="inline-flex items-center gap-1">
                <Layers class="size-3.5" />
                {{ comic.chapters_count ?? 0 }}
            </span>
        </div>
    </Link>
</template>
