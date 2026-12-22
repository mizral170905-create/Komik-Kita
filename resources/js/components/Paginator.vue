<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { Paginator } from '@/types';

defineProps<{
    paginator: Paginator<unknown>;
}>();
</script>

<template>
    <nav
        v-if="paginator.last_page > 1"
        class="mt-8 flex flex-wrap items-center justify-center gap-1"
        aria-label="Navigasi halaman"
    >
        <template v-for="(link, index) in paginator.links" :key="index">
            <Link
                v-if="link.url"
                :href="link.url"
                preserve-scroll
                class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border px-3 text-sm font-medium transition"
                :class="
                    link.active
                        ? 'border-primary bg-primary text-primary-foreground'
                        : 'border-border bg-card text-foreground hover:border-primary/50 hover:bg-primary/5'
                "
                v-html="link.label"
            />
            <span
                v-else
                class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-border/50 px-3 text-sm text-muted-foreground/50"
                v-html="link.label"
            />
        </template>
    </nav>
</template>
