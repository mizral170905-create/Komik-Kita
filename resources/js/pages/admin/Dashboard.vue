<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    BookOpen,
    Eye,
    EyeOff,
    Heart,
    Layers,
    MessageCircle,
    Search,
    Shield,
    ShieldCheck,
    ShieldOff,
    TrendingUp,
    Users,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import EmptyState from '@/components/EmptyState.vue';
import Paginator from '@/components/Paginator.vue';
import UserAvatar from '@/components/UserAvatar.vue';
import admin from '@/routes/admin';
import type {
    Comic,
    Paginator as PaginatorType,
    User,
} from '@/types';

const props = defineProps<{
    users: PaginatorType<User & { comics_count: number; community_posts_count: number }>;
    comics: PaginatorType<
        Comic & { chapters_count: number; comments_count: number; likes_count: number }
    >;
    search: string;
    stats: {
        users: number;
        creators: number;
        readers: number;
        comics: number;
        published: number;
        posts: number;
        comments: number;
        views: number;
    };
    roles: { value: string; label: string }[];
}>();

const term = ref(props.search);
const tab = ref<'users' | 'comics'>('users');

const statCards = computed(() => [
    { label: 'Total pengguna', value: props.stats.users, icon: Users, color: 'from-violet-500 to-fuchsia-500' },
    { label: 'Kreator', value: props.stats.creators, icon: ShieldCheck, color: 'from-pink-500 to-rose-500' },
    { label: 'Komik', value: props.stats.comics, icon: BookOpen, color: 'from-sky-500 to-cyan-500' },
    { label: 'Terbit', value: props.stats.published, icon: TrendingUp, color: 'from-emerald-500 to-teal-500' },
    { label: 'Postingan', value: props.stats.posts, icon: MessageCircle, color: 'from-amber-500 to-orange-500' },
    { label: 'Total dibaca', value: props.stats.views, icon: Eye, color: 'from-indigo-500 to-violet-500' },
]);

function formatNumber(value: number): string {
    return new Intl.NumberFormat('id-ID').format(value ?? 0);
}

function search(): void {
    router.get(
        admin.dashboard.url(),
        term.value ? { search: term.value } : {},
        { preserveState: true, preserveScroll: true },
    );
}

function updateRole(user: User, role: string): void {
    if (role === user.role) {
        return;
    }

    router.patch(
        admin.users.role.url({ user: user.username }),
        { role },
        { preserveScroll: true },
    );
}

function toggleStatus(user: User): void {
    router.patch(
        admin.users.status.url({ user: user.username }),
        {},
        { preserveScroll: true },
    );
}

function togglePublish(comic: Comic): void {
    router.patch(
        admin.comics.publish.url({ comic: comic.slug }),
        {},
        { preserveScroll: true },
    );
}

const roleLabel = (role: string): string =>
    props.roles.find((item) => item.value === role)?.label ?? role;
</script>

<template>
    <Head title="Panel Admin" />

    <div
        class="surface-glow border-b border-border/60 bg-gradient-to-br from-violet-600/10 via-fuchsia-600/5 to-transparent"
    >
        <div
            class="mx-auto flex w-full max-w-7xl flex-wrap items-end justify-between gap-4 px-4 py-10 sm:px-6 lg:px-8"
        >
            <div>
                <span
                    class="inline-flex items-center gap-1.5 rounded-full border border-primary/30 bg-primary/10 px-3 py-1 text-[10px] font-bold tracking-wider text-primary uppercase"
                >
                    <Shield class="size-3" />
                    Administrator
                </span>
                <h1 class="mt-3 text-3xl font-black tracking-tight sm:text-4xl">
                    Panel <span class="text-gradient">Admin</span>
                </h1>
                <p class="mt-1 max-w-2xl text-sm text-muted-foreground">
                    Kelola pengguna, role, status akun, dan publikasi komik di
                    seluruh platform.
                </p>
            </div>
            <Link
                href="/dashboard"
                class="rounded-full border border-border bg-card px-4 py-2 text-sm font-medium transition hover:border-primary/40 hover:text-primary"
            >
                Dashboard saya
            </Link>
        </div>
    </div>

    <div class="mx-auto w-full max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
            <div
                v-for="card in statCards"
                :key="card.label"
                class="rounded-2xl border border-border/60 bg-card p-4"
            >
                <span
                    class="flex size-9 items-center justify-center rounded-lg bg-gradient-to-br text-white"
                    :class="card.color"
                >
                    <component :is="card.icon" class="size-4.5" />
                </span>
                <p class="mt-3 text-2xl font-black">
                    {{ formatNumber(card.value) }}
                </p>
                <p class="text-xs text-muted-foreground">{{ card.label }}</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition"
                :class="
                    tab === 'users'
                        ? 'bg-primary text-primary-foreground'
                        : 'border border-border bg-card text-muted-foreground hover:text-foreground'
                "
                @click="tab = 'users'"
            >
                <Users class="size-4" />
                Pengguna
                <span class="text-xs opacity-70">{{ users.total }}</span>
            </button>
            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition"
                :class="
                    tab === 'comics'
                        ? 'bg-primary text-primary-foreground'
                        : 'border border-border bg-card text-muted-foreground hover:text-foreground'
                "
                @click="tab = 'comics'"
            >
                <BookOpen class="size-4" />
                Komik
                <span class="text-xs opacity-70">{{ comics.total }}</span>
            </button>
        </div>

        <section v-if="tab === 'users'" class="space-y-4">
            <form class="flex max-w-md gap-2" @submit.prevent="search">
                <div class="relative flex-1">
                    <Search
                        class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <input
                        v-model="term"
                        type="search"
                        placeholder="Cari nama, username, atau email..."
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

            <div
                v-if="users.data.length"
                class="overflow-hidden rounded-2xl border border-border/60 bg-card"
            >
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-border/60 bg-muted/40 text-xs uppercase text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Pengguna</th>
                            <th class="hidden px-4 py-3 font-semibold sm:table-cell">Konten</th>
                            <th class="px-4 py-3 font-semibold">Role</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="user in users.data"
                            :key="user.id"
                            class="border-b border-border/40 last:border-b-0"
                        >
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <UserAvatar
                                        :name="user.name"
                                        :src="user.avatar_url"
                                        size="sm"
                                    />
                                    <div class="min-w-0">
                                        <Link
                                            :href="`/profile/${user.username}`"
                                            class="block truncate font-semibold hover:text-primary"
                                        >
                                            {{ user.name }}
                                        </Link>
                                        <span class="block truncate text-xs text-muted-foreground">
                                            @{{ user.username }} · {{ user.email }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="hidden px-4 py-3 text-xs text-muted-foreground sm:table-cell">
                                {{ user.comics_count }} komik ·
                                {{ user.community_posts_count }} post
                            </td>
                            <td class="px-4 py-3">
                                <select
                                    :value="user.role"
                                    class="h-8 rounded-lg border border-border bg-background px-2 text-xs outline-none focus:border-primary/50"
                                    @change="
                                        updateRole(
                                            user,
                                            ($event.target as HTMLSelectElement).value,
                                        )
                                    "
                                >
                                    <option
                                        v-for="role in roles"
                                        :key="role.value"
                                        :value="role.value"
                                    >
                                        {{ role.label }}
                                    </option>
                                </select>
                                <p class="mt-1 text-[10px] text-muted-foreground">
                                    {{ roleLabel(user.role) }}
                                </p>
                            </td>
                            <td class="px-4 py-3">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold transition"
                                    :class="
                                        user.is_active
                                            ? 'bg-emerald-500/15 text-emerald-600 hover:bg-emerald-500/25'
                                            : 'bg-muted text-muted-foreground hover:bg-destructive/10 hover:text-destructive'
                                    "
                                    :disabled="user.id === $page.props.auth.user.id"
                                    @click="toggleStatus(user)"
                                >
                                    <ShieldCheck v-if="user.is_active" class="size-3.5" />
                                    <ShieldOff v-else class="size-3.5" />
                                    {{ user.is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <EmptyState
                v-else
                title="Pengguna tidak ditemukan"
                description="Coba kata kunci pencarian lain."
            />

            <Paginator :paginator="users" />
        </section>

        <section v-else class="space-y-4">
            <div
                v-if="comics.data.length"
                class="overflow-hidden rounded-2xl border border-border/60 bg-card"
            >
                <div
                    v-for="comic in comics.data"
                    :key="comic.id"
                    class="flex flex-wrap items-center gap-4 border-b border-border/40 p-4 last:border-b-0"
                >
                    <img
                        v-if="comic.cover_url"
                        :src="comic.cover_url"
                        :alt="comic.title"
                        class="h-16 w-11 shrink-0 rounded-md object-cover"
                    />
                    <div
                        v-else
                        class="flex h-16 w-11 shrink-0 items-center justify-center rounded-md bg-gradient-to-br from-violet-600 to-pink-600 text-lg font-black text-white"
                    >
                        {{ comic.title.charAt(0) }}
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <Link
                                :href="`/comics/${comic.slug}`"
                                class="truncate font-semibold hover:text-primary"
                            >
                                {{ comic.title }}
                            </Link>
                            <span
                                class="rounded-full px-2 py-0.5 text-[10px] font-bold"
                                :class="
                                    comic.is_published
                                        ? 'bg-emerald-500/15 text-emerald-600'
                                        : 'bg-amber-500/15 text-amber-600'
                                "
                            >
                                {{ comic.is_published ? 'TERBIT' : 'DRAFT' }}
                            </span>
                        </div>
                        <p class="text-xs text-muted-foreground">
                            oleh {{ comic.creator?.name }} ·
                            {{ comic.category?.name ?? 'Tanpa kategori' }}
                        </p>
                        <div class="mt-1 flex flex-wrap gap-3 text-xs text-muted-foreground">
                            <span class="inline-flex items-center gap-1">
                                <Layers class="size-3" /> {{ comic.chapters_count }}
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <Heart class="size-3" /> {{ comic.likes_count }}
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <MessageCircle class="size-3" /> {{ comic.comments_count }}
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <Eye class="size-3" /> {{ formatNumber(comic.views_count) }}
                            </span>
                        </div>
                    </div>

                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded-full border border-border px-3 py-1.5 text-xs font-semibold transition hover:border-primary/40 hover:text-primary"
                        @click="togglePublish(comic)"
                    >
                        <EyeOff v-if="comic.is_published" class="size-3.5" />
                        <Eye v-else class="size-3.5" />
                        {{ comic.is_published ? 'Sembunyikan' : 'Terbitkan' }}
                    </button>
                </div>
            </div>

            <EmptyState
                v-else
                title="Belum ada komik"
                description="Komik yang dibuat kreator akan muncul di sini."
            />

            <Paginator :paginator="comics" />
        </section>
    </div>
</template>
