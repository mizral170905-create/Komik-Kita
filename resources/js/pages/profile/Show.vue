<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    BookOpen,
    Calendar,
    Heart,
    MessageCircle,
    PenTool,
    Settings,
    Trash2,
    UserCheck,
    UserPlus,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import ComicCard from '@/components/ComicCard.vue';
import EmptyState from '@/components/EmptyState.vue';
import UserAvatar from '@/components/UserAvatar.vue';
import { Button } from '@/components/ui/button';
import type { Comic, CommunityPost, User } from '@/types';

const props = defineProps<{
    profileUser: User & {
        published_comics_count: number;
        followers_count: number;
        following_count: number;
    };
    comics: Comic[];
    posts: CommunityPost[];
    isFollowing: boolean;
    isOwnProfile: boolean;
}>();

const page = usePage();
const viewer = computed(() => page.props.auth.user);

const roleLabel = computed(
    () =>
        ({
            admin: 'Administrator',
            creator: 'Kreator',
            reader: 'Pembaca',
        })[props.profileUser.role] ?? props.profileUser.role,
);

function toggleFollow(): void {
    router.post(
        `/users/${props.profileUser.username}/follow`,
        {},
        { preserveScroll: true },
    );
}

function deletePost(postId: number): void {
    if (!confirm('Hapus postingan ini?')) {
        return;
    }

    router.delete(`/community/${postId}`, { preserveScroll: true });
}

function timeAgo(date: string): string {
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}
</script>

<template>
    <Head :title="profileUser.name" />

    <div class="relative">
        <div
            class="h-40 bg-gradient-to-br from-violet-600 via-fuchsia-600 to-pink-600 sm:h-52"
        >
            <div
                class="size-full bg-[radial-gradient(circle_at_20%_30%,rgba(255,255,255,0.25),transparent_40%)]"
            />
        </div>

        <div class="mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8">
            <div
                class="-mt-14 flex flex-col gap-5 sm:-mt-16 sm:flex-row sm:items-end sm:justify-between"
            >
                <div class="flex items-end gap-4">
                    <UserAvatar
                        :name="profileUser.name"
                        :src="profileUser.avatar_url ?? profileUser.avatar"
                        size="xl"
                        class="size-24 border-4 border-background shadow-xl sm:size-28"
                    />
                    <div class="pb-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-2xl font-black sm:text-3xl">
                                {{ profileUser.name }}
                            </h1>
                            <span
                                class="rounded-full bg-primary/10 px-2.5 py-0.5 text-[10px] font-bold tracking-wide text-primary uppercase"
                                >{{ roleLabel }}</span
                            >
                        </div>
                        <p class="text-sm text-muted-foreground">
                            @{{ profileUser.username }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 pb-1">
                    <Button
                        v-if="isOwnProfile"
                        as-child
                        variant="outline"
                        class="rounded-full"
                    >
                        <Link href="/settings/profile">
                            <Settings class="size-4" />
                            Edit profil
                        </Link>
                    </Button>
                    <template v-else-if="viewer">
                        <Button
                            class="rounded-full"
                            :variant="isFollowing ? 'outline' : 'default'"
                            @click="toggleFollow"
                        >
                            <UserCheck v-if="isFollowing" class="size-4" />
                            <UserPlus v-else class="size-4" />
                            {{ isFollowing ? 'Mengikuti' : 'Ikuti' }}
                        </Button>
                    </template>
                    <Button v-else as-child class="rounded-full">
                        <Link :href="`/login`">
                            <UserPlus class="size-4" />
                            Masuk untuk mengikuti
                        </Link>
                    </Button>
                    <Button
                        v-if="
                            isOwnProfile &&
                            (profileUser.role === 'creator' ||
                                profileUser.role === 'admin')
                        "
                        as-child
                        class="rounded-full bg-gradient-to-r from-violet-600 to-pink-600 text-white"
                    >
                        <Link href="/creator/dashboard">
                            <PenTool class="size-4" />
                            Studio
                        </Link>
                    </Button>
                </div>
            </div>

            <p
                v-if="profileUser.bio"
                class="mt-5 max-w-2xl text-sm leading-relaxed text-muted-foreground"
            >
                {{ profileUser.bio }}
            </p>

            <div
                class="mt-6 flex flex-wrap gap-6 border-y border-border/60 py-4"
            >
                <div>
                    <p class="text-2xl font-black">
                        {{ profileUser.published_comics_count }}
                    </p>
                    <p class="text-xs text-muted-foreground">Komik</p>
                </div>
                <div>
                    <p class="text-2xl font-black">
                        {{ profileUser.followers_count }}
                    </p>
                    <p class="text-xs text-muted-foreground">Pengikut</p>
                </div>
                <div>
                    <p class="text-2xl font-black">
                        {{ profileUser.following_count }}
                    </p>
                    <p class="text-xs text-muted-foreground">Mengikuti</p>
                </div>
                <div
                    class="ml-auto flex items-center gap-2 text-xs text-muted-foreground"
                >
                    <Calendar class="size-3.5" />
                    Bergabung
                    {{ timeAgo(profileUser.created_at) }}
                </div>
            </div>

            <div class="py-8">
                <section>
                    <h2 class="mb-4 flex items-center gap-2 text-xl font-bold">
                        <BookOpen class="size-5 text-primary" />
                        Karya komik
                    </h2>

                    <div
                        v-if="comics.length"
                        class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5"
                    >
                        <ComicCard
                            v-for="comic in comics"
                            :key="comic.id"
                            :comic="comic"
                        />
                    </div>
                    <EmptyState
                        v-else
                        title="Belum ada komik terbit"
                        description="Karya akan muncul di sini setelah dipublikasikan."
                    />
                </section>

                <section class="mt-10">
                    <h2 class="mb-4 flex items-center gap-2 text-xl font-bold">
                        <MessageCircle class="size-5 text-pink-500" />
                        Aktivitas komunitas
                    </h2>

                    <div v-if="posts.length" class="grid gap-4 sm:grid-cols-2">
                        <div
                            v-for="post in posts"
                            :key="post.id"
                            class="overflow-hidden rounded-2xl border border-border/60 bg-card transition hover:border-primary/40"
                        >
                            <Link
                                :href="`/community/${post.id}`"
                                class="block p-5"
                            >
                                <p class="line-clamp-3 text-sm">
                                    {{ post.body }}
                                </p>
                                <img
                                    v-if="post.image_url"
                                    :src="post.image_url"
                                    alt=""
                                    class="mt-3 h-40 w-full rounded-xl object-cover"
                                />
                                <div
                                    class="mt-3 flex items-center gap-4 text-xs text-muted-foreground"
                                >
                                    <span
                                        class="inline-flex items-center gap-1"
                                    >
                                        <Heart class="size-3.5" />
                                        {{ post.likes_count }}
                                    </span>
                                    <span
                                        class="inline-flex items-center gap-1"
                                    >
                                        <MessageCircle class="size-3.5" />
                                        {{ post.comments_count }}
                                    </span>
                                    <span class="ml-auto">{{
                                        timeAgo(post.created_at)
                                    }}</span>
                                </div>
                            </Link>
                            <div
                                v-if="
                                    viewer &&
                                    (isOwnProfile || viewer.role === 'admin')
                                "
                                class="flex justify-end border-t border-border/50 px-4 py-2"
                            >
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-medium text-muted-foreground transition hover:bg-destructive/10 hover:text-destructive"
                                    @click="deletePost(post.id)"
                                >
                                    <Trash2 class="size-3.5" />
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                    <EmptyState
                        v-else
                        title="Belum ada aktivitas"
                        description="Postingan komunitas akan tampil di sini."
                    />
                </section>
            </div>
        </div>
    </div>
</template>
