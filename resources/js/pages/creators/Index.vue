<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { BookOpen, Search, Users } from '@lucide/vue';
import { ref } from 'vue';
import EmptyState from '@/components/EmptyState.vue';
import Paginator from '@/components/Paginator.vue';
import UserAvatar from '@/components/UserAvatar.vue';
import type { Creator, Paginator as PaginatorType } from '@/types';

const props = defineProps<{
    creators: PaginatorType<Creator>;
    search: string;
}>();

const term = ref(props.search);
const page = usePage();

function submit(): void {
    router.get(
        '/creators',
        term.value ? { search: term.value } : {},
        { preserveState: true },
    );
}
</script>

<template>
    <Head title="Kreator" />

    <div class="surface-glow border-b border-border/60">
        <div class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-black tracking-tight sm:text-4xl">
                Kreator <span class="text-gradient">KomikKita</span>
            </h1>
            <p class="mt-2 max-w-2xl text-muted-foreground">
                Kenali para pembuat cerita di balik komik-komik favoritmu dan
                ikuti perjalanan mereka.
            </p>

            <form class="mt-6 flex max-w-md gap-2" @submit.prevent="submit">
                <div class="relative flex-1">
                    <Search
                        class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <input
                        v-model="term"
                        type="search"
                        placeholder="Cari nama atau username kreator..."
                        class="h-10 w-full rounded-xl border border-border bg-card pr-3 pl-9 text-sm outline-none focus:border-primary/50 focus:ring-3 focus:ring-primary/15"
                    />
                </div>
                <button
                    type="submit"
                    class="rounded-xl bg-primary px-4 text-sm font-semibold text-primary-foreground"
                >
                    Cari
                </button>
            </form>
        </div>
    </div>

    <div class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div
            v-if="creators.data.length"
            class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"
        >
            <div
                v-for="creator in creators.data"
                :key="creator.id"
                class="group rounded-2xl border border-border/60 bg-card p-6 transition hover:-translate-y-1 hover:border-primary/40 hover:shadow-xl hover:shadow-primary/5"
            >
                <div class="flex items-start gap-4">
                    <UserAvatar
                        :name="creator.name"
                        :src="creator.avatar_url"
                        size="lg"
                    />
                    <div class="min-w-0 flex-1">
                        <h2 class="truncate text-lg font-bold">
                            {{ creator.name }}
                        </h2>
                        <p class="text-sm text-muted-foreground">
                            @{{ creator.username }}
                        </p>
                        <div
                            class="mt-2 flex items-center gap-3 text-xs text-muted-foreground"
                        >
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
                    </div>
                </div>

                <p
                    v-if="creator.bio"
                    class="mt-4 line-clamp-3 text-sm text-muted-foreground"
                >
                    {{ creator.bio }}
                </p>

                <Link
                    :href="`/profile/${creator.username}`"
                    class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-border py-2 text-sm font-semibold transition group-hover:border-primary/50 group-hover:bg-primary/5 group-hover:text-primary"
                >
                    <BookOpen class="size-4" />
                    Lihat profil & karya
                </Link>
            </div>
        </div>

        <EmptyState
            v-else
            title="Kreator tidak ditemukan"
            description="Coba kata kunci lain atau lihat seluruh kreator."
        >
            <template #icon>
                <Users class="size-6" />
            </template>
        </EmptyState>

        <Paginator :paginator="creators" />

        <div
            v-if="!page.props.auth.user"
            class="mt-12 rounded-2xl bg-gradient-to-br from-violet-600 to-pink-600 p-8 text-center text-white"
        >
            <h2 class="text-2xl font-black">Ingin muncul di halaman ini?</h2>
            <p class="mt-1 text-white/85">
                Daftar sebagai kreator dan mulai terbitkan komikmu.
            </p>
            <Link
                href="/register"
                class="mt-4 inline-flex rounded-full bg-white px-5 py-2.5 text-sm font-bold text-violet-700"
                >Daftar sebagai kreator</Link
            >
        </div>
    </div>
</template>
