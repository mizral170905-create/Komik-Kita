<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    Heart,
    ImagePlus,
    MessageCircle,
    PenLine,
    Send,
    Sparkles,
    TrendingUp,
    Users,
    X,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import EmptyState from '@/components/EmptyState.vue';
import Paginator from '@/components/Paginator.vue';
import UserAvatar from '@/components/UserAvatar.vue';
import { Button } from '@/components/ui/button';
import type { CommunityPost, Creator, Paginator as PaginatorType } from '@/types';

const props = defineProps<{
    posts: PaginatorType<CommunityPost>;
    trending: CommunityPost[];
    activeCreators: Creator[];
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);
const body = ref('');
const image = ref<File | null>(null);
const imagePreview = ref<string | null>(null);
const submitting = ref(false);
const fileInput = ref<HTMLInputElement | null>(null);

function pickImage(event: Event): void {
    const file = (event.target as HTMLInputElement).files?.[0];

    if (!file) {
        return;
    }

    image.value = file;
    imagePreview.value = URL.createObjectURL(file);
}

function clearImage(): void {
    image.value = null;
    imagePreview.value = null;

    if (fileInput.value) {
        fileInput.value.value = '';
    }
}

function submitPost(): void {
    if (!body.value.trim()) {
        return;
    }

    submitting.value = true;

    router.post(
        '/community',
        { body: body.value, image: image.value },
        {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                body.value = '';
                clearImage();
            },
            onFinish: () => {
                submitting.value = false;
            },
        },
    );
}

function toggleLike(post: CommunityPost): void {
    router.post(`/community/${post.id}/like`, {}, { preserveScroll: true });
}

function timeAgo(date: string): string {
    const diff = Date.now() - new Date(date).getTime();
    const minutes = Math.floor(diff / 60000);

    if (minutes < 1) return 'baru saja';
    if (minutes < 60) return `${minutes} menit lalu`;

    const hours = Math.floor(minutes / 60);
    if (hours < 24) return `${hours} jam lalu`;

    const days = Math.floor(hours / 24);
    if (days < 30) return `${days} hari lalu`;

    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}
</script>

<template>
    <Head title="Komunitas" />

    <div class="surface-glow border-b border-border/60">
        <div class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-black tracking-tight sm:text-4xl">
                Komunitas <span class="text-gradient">KomikKita</span>
            </h1>
            <p class="mt-2 max-w-2xl text-muted-foreground">
                Diskusikan komik favorit, bagikan rekomendasi, dan terhubung
                dengan kreator serta pembaca lain.
            </p>
        </div>
    </div>

    <div
        class="mx-auto grid w-full max-w-7xl gap-8 px-4 py-8 sm:px-6 lg:grid-cols-[1fr_320px] lg:px-8"
    >
        <div class="space-y-6">
            <div
                v-if="user"
                class="rounded-2xl border border-border/60 bg-card p-4 shadow-sm"
            >
                <div class="flex gap-3">
                    <UserAvatar
                        :name="user.name"
                        :src="user.avatar_url ?? user.avatar"
                        size="sm"
                    />
                    <div class="flex-1 space-y-3">
                        <textarea
                            v-model="body"
                            rows="3"
                            maxlength="2000"
                            placeholder="Apa yang sedang kamu baca atau kerjakan?"
                            class="w-full resize-none rounded-xl border border-border bg-background px-3 py-2 text-sm outline-none focus:border-primary/50 focus:ring-3 focus:ring-primary/15"
                        />

                        <div v-if="imagePreview" class="relative w-fit">
                            <img
                                :src="imagePreview"
                                alt="Pratinjau"
                                class="max-h-48 rounded-xl border border-border object-cover"
                            />
                            <button
                                type="button"
                                class="absolute top-2 right-2 rounded-full bg-black/70 p-1 text-white"
                                @click="clearImage"
                            >
                                <X class="size-3.5" />
                            </button>
                        </div>

                        <div class="flex items-center gap-2">
                            <input
                                ref="fileInput"
                                type="file"
                                accept="image/png,image/jpeg,image/webp"
                                class="hidden"
                                @change="pickImage"
                            />
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-medium text-muted-foreground transition hover:bg-primary/10 hover:text-primary"
                                @click="fileInput?.click()"
                            >
                                <ImagePlus class="size-4" />
                                Gambar
                            </button>
                            <Button
                                size="sm"
                                class="ml-auto rounded-full"
                                :disabled="submitting || !body.trim()"
                                @click="submitPost"
                            >
                                <Send class="size-3.5" />
                                Bagikan
                            </Button>
                        </div>
                    </div>
                </div>
            </div>

            <div
                v-else
                class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-dashed border-border bg-card p-5"
            >
                <div class="flex items-center gap-3">
                    <span
                        class="flex size-10 items-center justify-center rounded-xl bg-primary/10 text-primary"
                    >
                        <PenLine class="size-5" />
                    </span>
                    <p class="text-sm text-muted-foreground">
                        Masuk untuk ikut berdiskusi dan membagikan karyamu.
                    </p>
                </div>
                <div class="flex gap-2">
                    <Link
                        href="/login"
                        class="rounded-full border border-border px-4 py-2 text-sm font-medium hover:bg-primary/5"
                        >Masuk</Link
                    >
                    <Link
                        href="/register"
                        class="rounded-full bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground"
                        >Daftar</Link
                    >
                </div>
            </div>

            <div v-if="posts.data.length" class="space-y-5">
                <article
                    v-for="post in posts.data"
                    :key="post.id"
                    class="overflow-hidden rounded-2xl border border-border/60 bg-card shadow-sm transition hover:border-primary/30"
                >
                    <div class="flex items-center gap-3 p-4">
                        <Link :href="`/profile/${post.user.username}`">
                            <UserAvatar
                                :name="post.user.name"
                                :src="post.user.avatar_url"
                                size="sm"
                            />
                        </Link>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <Link
                                    :href="`/profile/${post.user.username}`"
                                    class="text-sm font-semibold hover:text-primary"
                                    >{{ post.user.name }}</Link
                                >
                                <span
                                    v-if="post.user.role === 'creator'"
                                    class="rounded-full bg-primary/10 px-1.5 py-0.5 text-[10px] font-bold text-primary"
                                    >KREATOR</span
                                >
                                <span class="text-xs text-muted-foreground"
                                    >· {{ timeAgo(post.created_at) }}</span
                                >
                            </div>
                            <Link
                                v-if="post.comic"
                                :href="`/comics/${post.comic.slug}`"
                                class="text-xs text-primary hover:underline"
                                >membahas {{ post.comic.title }}</Link
                            >
                        </div>
                    </div>

                    <Link
                        :href="`/community/${post.id}`"
                        class="block px-4 pb-3 text-sm leading-relaxed whitespace-pre-line hover:text-foreground/90"
                    >
                        {{ post.body }}
                    </Link>

                    <Link
                        v-if="post.image_url"
                        :href="`/community/${post.id}`"
                        class="block bg-muted"
                    >
                        <img
                            :src="post.image_url"
                            alt=""
                            class="max-h-96 w-full object-cover"
                        />
                    </Link>

                    <div
                        class="flex items-center gap-1 border-t border-border/50 px-2 py-2"
                    >
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-medium transition hover:bg-pink-500/10 hover:text-pink-500"
                            :class="post.is_liked ? 'text-pink-500' : 'text-muted-foreground'"
                            @click="toggleLike(post)"
                        >
                            <Heart
                                class="size-4"
                                :class="post.is_liked ? 'fill-current' : ''"
                            />
                            {{ post.likes_count }}
                        </button>
                        <Link
                            :href="`/community/${post.id}`"
                            class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-medium text-muted-foreground transition hover:bg-primary/10 hover:text-primary"
                        >
                            <MessageCircle class="size-4" />
                            {{ post.comments_count }}
                        </Link>
                    </div>
                </article>
            </div>

            <EmptyState
                v-else
                title="Belum ada postingan"
                description="Mulai diskusi pertama di komunitas KomikKita."
            />

            <Paginator :paginator="posts" />
        </div>

        <aside class="space-y-6">
            <div class="rounded-2xl border border-border/60 bg-card p-5">
                <h3 class="mb-4 flex items-center gap-2 text-sm font-bold">
                    <TrendingUp class="size-4 text-primary" />
                    Sedang ramai
                </h3>
                <div class="space-y-3">
                    <Link
                        v-for="post in trending"
                        :key="post.id"
                        :href="`/community/${post.id}`"
                        class="block rounded-xl bg-muted/40 p-3 transition hover:bg-primary/5"
                    >
                        <p class="line-clamp-2 text-xs text-muted-foreground">
                            {{ post.body }}
                        </p>
                        <p class="mt-2 text-[11px] font-medium text-primary">
                            {{ post.likes_count }} suka ·
                            {{ post.user.name }}
                        </p>
                    </Link>
                    <p
                        v-if="!trending.length"
                        class="text-xs text-muted-foreground"
                    >
                        Belum ada diskusi yang ramai.
                    </p>
                </div>
            </div>

            <div class="rounded-2xl border border-border/60 bg-card p-5">
                <h3 class="mb-4 flex items-center gap-2 text-sm font-bold">
                    <Users class="size-4 text-pink-500" />
                    Kreator aktif
                </h3>
                <div class="space-y-3">
                    <Link
                        v-for="creator in activeCreators"
                        :key="creator.id"
                        :href="`/profile/${creator.username}`"
                        class="flex items-center gap-3 rounded-lg p-1 transition hover:bg-primary/5"
                    >
                        <UserAvatar
                            :name="creator.name"
                            :src="creator.avatar_url"
                            size="sm"
                        />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">
                                {{ creator.name }}
                            </p>
                            <p class="text-xs text-muted-foreground">
                                {{ creator.published_comics_count ?? 0 }} komik
                            </p>
                        </div>
                    </Link>
                </div>
            </div>

            <div
                class="rounded-2xl bg-gradient-to-br from-violet-600 to-pink-600 p-5 text-white"
            >
                <Sparkles class="mb-2 size-5" />
                <h3 class="font-bold">Punya cerita?</h3>
                <p class="mt-1 text-sm text-white/85">
                    Bagikan komikmu dan temukan pembaca pertama di sini.
                </p>
                <Link
                    href="/creator/dashboard"
                    class="mt-3 inline-flex rounded-full bg-white px-4 py-2 text-xs font-bold text-violet-700"
                    >Buka studio</Link
                >
            </div>
        </aside>
    </div>
</template>
