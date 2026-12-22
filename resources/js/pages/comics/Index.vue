<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Filter, Search, SlidersHorizontal, X } from '@lucide/vue';
import { reactive, watch } from 'vue';
import ComicCard from '@/components/ComicCard.vue';
import EmptyState from '@/components/EmptyState.vue';
import Paginator from '@/components/Paginator.vue';
import type { Category, Comic, Genre, Paginator as PaginatorType } from '@/types';

const props = defineProps<{
    comics: PaginatorType<Comic>;
    categories: Category[];
    genres: Genre[];
    filters: {
        search?: string;
        category?: string;
        genre?: string;
        status?: string;
        sort?: string;
    };
    statuses: { value: string; label: string }[];
}>();

const form = reactive({
    search: props.filters.search ?? '',
    category: props.filters.category ?? '',
    genre: props.filters.genre ?? '',
    status: props.filters.status ?? '',
    sort: props.filters.sort ?? 'popular',
});

let timer: ReturnType<typeof setTimeout> | undefined;

function apply(): void {
    const query = Object.fromEntries(
        Object.entries(form).filter(([, value]) => value !== ''),
    );

    router.get('/comics', query, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

watch(
    () => form.search,
    () => {
        clearTimeout(timer);
        timer = setTimeout(apply, 350);
    },
);

function reset(): void {
    form.search = '';
    form.category = '';
    form.genre = '';
    form.status = '';
    form.sort = 'popular';
    apply();
}

const hasFilters = () =>
    Boolean(form.search || form.category || form.genre || form.status);
</script>

<template>
    <Head title="Katalog Komik" />

    <div class="surface-glow">
        <div class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-3xl font-black tracking-tight sm:text-4xl">
                    Katalog <span class="text-gradient">Komik</span>
                </h1>
                <p class="mt-2 max-w-2xl text-muted-foreground">
                    Jelajahi {{ comics.total }} komik dari kreator lokal.
                    Gunakan pencarian dan filter untuk menemukan cerita
                    berikutnya.
                </p>
            </div>

            <div
                class="mb-8 space-y-4 rounded-2xl border border-border/60 bg-card/80 p-4 shadow-sm backdrop-blur"
            >
                <div class="flex flex-col gap-3 lg:flex-row">
                    <div class="relative flex-1">
                        <Search
                            class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                        />
                        <input
                            v-model="form.search"
                            type="search"
                            placeholder="Cari judul, sinopsis, atau kreator..."
                            class="h-10 w-full rounded-xl border border-border bg-background pr-3 pl-9 text-sm outline-none focus:border-primary/50 focus:ring-3 focus:ring-primary/15"
                        />
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                        <select
                            v-model="form.category"
                            class="h-10 rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-primary/50"
                            @change="apply"
                        >
                            <option value="">Semua kategori</option>
                            <option
                                v-for="category in categories"
                                :key="category.id"
                                :value="category.slug"
                            >
                                {{ category.name }}
                            </option>
                        </select>

                        <select
                            v-model="form.genre"
                            class="h-10 rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-primary/50"
                            @change="apply"
                        >
                            <option value="">Semua genre</option>
                            <option
                                v-for="genre in genres"
                                :key="genre.id"
                                :value="genre.slug"
                            >
                                {{ genre.name }}
                            </option>
                        </select>

                        <select
                            v-model="form.status"
                            class="h-10 rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-primary/50"
                            @change="apply"
                        >
                            <option value="">Semua status</option>
                            <option
                                v-for="status in statuses"
                                :key="status.value"
                                :value="status.value"
                            >
                                {{ status.label }}
                            </option>
                        </select>

                        <select
                            v-model="form.sort"
                            class="h-10 rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-primary/50"
                            @change="apply"
                        >
                            <option value="popular">Paling populer</option>
                            <option value="latest">Terbaru</option>
                            <option value="likes">Paling disukai</option>
                            <option value="title">Judul A-Z</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span
                        class="inline-flex items-center gap-1 text-muted-foreground"
                    >
                        <SlidersHorizontal class="size-3.5" />
                        Filter aktif:
                    </span>
                    <span
                        v-if="form.category"
                        class="inline-flex items-center gap-1 rounded-full bg-primary/10 px-2.5 py-1 font-medium text-primary"
                    >
                        {{
                            categories.find((c) => c.slug === form.category)
                                ?.name
                        }}
                    </span>
                    <span
                        v-if="form.genre"
                        class="inline-flex items-center gap-1 rounded-full bg-primary/10 px-2.5 py-1 font-medium text-primary"
                    >
                        {{ genres.find((g) => g.slug === form.genre)?.name }}
                    </span>
                    <span
                        v-if="form.status"
                        class="inline-flex items-center gap-1 rounded-full bg-primary/10 px-2.5 py-1 font-medium text-primary"
                    >
                        {{
                            statuses.find((s) => s.value === form.status)?.label
                        }}
                    </span>
                    <button
                        v-if="hasFilters()"
                        type="button"
                        class="inline-flex items-center gap-1 rounded-full border border-border px-2.5 py-1 font-medium text-muted-foreground transition hover:border-destructive/40 hover:text-destructive"
                        @click="reset"
                    >
                        <X class="size-3" />
                        Reset
                    </button>
                </div>
            </div>

            <div
                v-if="comics.data.length"
                class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6"
            >
                <ComicCard
                    v-for="comic in comics.data"
                    :key="comic.id"
                    :comic="comic"
                />
            </div>

            <EmptyState
                v-else
                title="Komik tidak ditemukan"
                description="Coba kata kunci lain atau hapus beberapa filter."
            >
                <template #icon>
                    <Filter class="size-6" />
                </template>
                <button
                    type="button"
                    class="rounded-full bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground"
                    @click="reset"
                >
                    Reset filter
                </button>
            </EmptyState>

            <Paginator :paginator="comics" />
        </div>
    </div>
</template>
