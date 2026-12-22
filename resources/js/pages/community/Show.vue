<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Heart, MessageCircle, Send, Trash2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import UserAvatar from '@/components/UserAvatar.vue';
import { Button } from '@/components/ui/button';
import type { CommunityPost, PostComment } from '@/types';

const props = defineProps<{
    post: CommunityPost;
    related: CommunityPost[];
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);
const body = ref('');
const replyTo = ref<PostComment | null>(null);
const replyBody = ref('');
const submitting = ref(false);

const canDeletePost = computed(
    () =>
        !!user.value &&
        (user.value.id === props.post.user.id || user.value.role === 'admin'),
);

function toggleLike(): void {
    router.post(
        `/community/${props.post.id}/like`,
        {},
        { preserveScroll: true },
    );
}

function deletePost(): void {
    if (
        !confirm(
            'Hapus postingan ini? Semua komentar dan suka juga akan ikut terhapus.',
        )
    ) {
        return;
    }

    router.delete(`/community/${props.post.id}`);
}

function submitComment(): void {
    if (!body.value.trim()) {
        return;
    }

    submitting.value = true;

    router.post(
        `/community/${props.post.id}/comments`,
        { body: body.value },
        {
            preserveScroll: true,
            onSuccess: () => {
                body.value = '';
            },
            onFinish: () => {
                submitting.value = false;
            },
        },
    );
}

function submitReply(): void {
    if (!replyTo.value || !replyBody.value.trim()) {
        return;
    }

    router.post(
        `/community/${props.post.id}/comments`,
        { body: replyBody.value, parent_id: replyTo.value.id },
        {
            preserveScroll: true,
            onSuccess: () => {
                replyBody.value = '';
                replyTo.value = null;
            },
        },
    );
}

function deleteComment(comment: PostComment): void {
    if (!confirm('Hapus komentar ini?')) {
        return;
    }

    router.delete(`/post-comments/${comment.id}`, { preserveScroll: true });
}

function timeAgo(date: string): string {
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}
</script>

<template>
    <Head :title="`Postingan ${post.user.name}`" />

    <div class="mx-auto w-full max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <Link
            href="/community"
            class="mb-5 inline-flex items-center gap-1 text-sm font-medium text-muted-foreground transition hover:text-primary"
        >
            <ArrowLeft class="size-4" />
            Kembali ke komunitas
        </Link>

        <article
            class="overflow-hidden rounded-2xl border border-border/60 bg-card shadow-sm"
        >
            <div class="flex items-center gap-3 p-5">
                <Link :href="`/profile/${post.user.username}`">
                    <UserAvatar
                        :name="post.user.name"
                        :src="post.user.avatar_url"
                        size="md"
                    />
                </Link>
                <div class="min-w-0 flex-1">
                    <Link
                        :href="`/profile/${post.user.username}`"
                        class="font-semibold hover:text-primary"
                        >{{ post.user.name }}</Link
                    >
                    <p class="text-xs text-muted-foreground">
                        @{{ post.user.username }} ·
                        {{ timeAgo(post.created_at) }}
                    </p>
                </div>
                <Link
                    v-if="post.comic"
                    :href="`/comics/${post.comic.slug}`"
                    class="hidden items-center gap-2 rounded-full border border-border px-3 py-1.5 text-xs font-medium transition hover:border-primary/40 hover:text-primary sm:flex"
                >
                    <img
                        v-if="post.comic.cover_url"
                        :src="post.comic.cover_url"
                        alt=""
                        class="h-6 w-4 rounded-sm object-cover"
                    />
                    {{ post.comic.title }}
                </Link>
            </div>

            <p
                class="px-5 pb-4 text-[15px] leading-relaxed whitespace-pre-line"
            >
                {{ post.body }}
            </p>

            <img
                v-if="post.image_url"
                :src="post.image_url"
                alt=""
                class="max-h-[32rem] w-full object-cover"
            />

            <div
                class="flex items-center gap-2 border-t border-border/50 px-3 py-2"
            >
                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-lg px-3 py-1.5 text-sm font-medium transition hover:bg-pink-500/10 hover:text-pink-500"
                    :class="
                        post.is_liked
                            ? 'text-pink-500'
                            : 'text-muted-foreground'
                    "
                    @click="toggleLike"
                >
                    <Heart
                        class="size-4"
                        :class="post.is_liked ? 'fill-current' : ''"
                    />
                    {{ post.likes_count }} suka
                </button>
                <span
                    class="inline-flex items-center gap-2 px-3 py-1.5 text-sm text-muted-foreground"
                >
                    <MessageCircle class="size-4" />
                    {{ post.comments_count }} komentar
                </span>
                <button
                    v-if="canDeletePost"
                    type="button"
                    class="ml-auto inline-flex items-center gap-2 rounded-lg px-3 py-1.5 text-sm font-medium text-muted-foreground transition hover:bg-destructive/10 hover:text-destructive"
                    @click="deletePost"
                >
                    <Trash2 class="size-4" />
                    Hapus postingan
                </button>
            </div>
        </article>

        <section class="mt-8">
            <h2 class="mb-4 text-lg font-bold">Diskusi</h2>

            <form
                v-if="user"
                class="mb-6 flex gap-3 rounded-2xl border border-border/60 bg-card p-4"
                @submit.prevent="submitComment"
            >
                <UserAvatar
                    :name="user.name"
                    :src="user.avatar_url ?? user.avatar"
                    size="sm"
                />
                <div class="flex-1 space-y-2">
                    <textarea
                        v-model="body"
                        rows="2"
                        maxlength="1000"
                        placeholder="Tulis komentar..."
                        class="w-full resize-none rounded-xl border border-border bg-background px-3 py-2 text-sm outline-none focus:border-primary/50 focus:ring-3 focus:ring-primary/15"
                    />
                    <div class="flex justify-end">
                        <Button
                            size="sm"
                            class="rounded-full"
                            :disabled="submitting || !body.trim()"
                        >
                            <Send class="size-3.5" />
                            Kirim
                        </Button>
                    </div>
                </div>
            </form>
            <div
                v-else
                class="mb-6 rounded-2xl border border-dashed border-border bg-muted/30 p-4 text-sm text-muted-foreground"
            >
                <Link href="/login" class="font-semibold text-primary"
                    >Masuk</Link
                >
                untuk ikut berdiskusi.
            </div>

            <div v-if="post.comments?.length" class="space-y-4">
                <div
                    v-for="comment in post.comments"
                    :key="comment.id"
                    class="rounded-2xl border border-border/60 bg-card p-4"
                >
                    <div class="flex gap-3">
                        <UserAvatar
                            :name="comment.user.name"
                            :src="comment.user.avatar_url"
                            size="sm"
                        />
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <Link
                                    :href="`/profile/${comment.user.username}`"
                                    class="text-sm font-semibold hover:text-primary"
                                    >{{ comment.user.name }}</Link
                                >
                                <span class="text-xs text-muted-foreground">{{
                                    timeAgo(comment.created_at)
                                }}</span>
                            </div>
                            <p class="mt-1 text-sm whitespace-pre-line">
                                {{ comment.body }}
                            </p>
                            <div class="mt-2 flex items-center gap-3">
                                <button
                                    v-if="user"
                                    type="button"
                                    class="text-xs font-medium text-muted-foreground hover:text-primary"
                                    @click="
                                        replyTo =
                                            replyTo?.id === comment.id
                                                ? null
                                                : comment
                                    "
                                >
                                    Balas
                                </button>
                                <button
                                    v-if="
                                        user &&
                                        (user.id === comment.user.id ||
                                            user.role === 'admin')
                                    "
                                    type="button"
                                    class="inline-flex items-center gap-1 text-xs text-muted-foreground hover:text-destructive"
                                    @click="deleteComment(comment)"
                                >
                                    <Trash2 class="size-3" />
                                    Hapus
                                </button>
                            </div>

                            <div
                                v-if="replyTo?.id === comment.id"
                                class="mt-3 flex gap-2"
                            >
                                <input
                                    v-model="replyBody"
                                    type="text"
                                    placeholder="Tulis balasan..."
                                    class="h-9 flex-1 rounded-lg border border-border bg-background px-3 text-sm outline-none focus:border-primary/50"
                                    @keyup.enter="submitReply"
                                />
                                <Button
                                    size="sm"
                                    class="rounded-lg"
                                    @click="submitReply"
                                >
                                    Kirim
                                </Button>
                            </div>

                            <div
                                v-if="comment.replies?.length"
                                class="mt-4 space-y-3 border-l-2 border-primary/20 pl-4"
                            >
                                <div
                                    v-for="reply in comment.replies"
                                    :key="reply.id"
                                    class="flex gap-2"
                                >
                                    <UserAvatar
                                        :name="reply.user.name"
                                        :src="reply.user.avatar_url"
                                        size="xs"
                                    />
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2">
                                            <Link
                                                :href="`/profile/${reply.user.username}`"
                                                class="text-xs font-semibold hover:text-primary"
                                                >{{ reply.user.name }}</Link
                                            >
                                            <button
                                                v-if="
                                                    user &&
                                                    (user.id ===
                                                        reply.user.id ||
                                                        user.role === 'admin')
                                                "
                                                type="button"
                                                class="ml-auto text-muted-foreground hover:text-destructive"
                                                @click="deleteComment(reply)"
                                            >
                                                <Trash2 class="size-3" />
                                            </button>
                                        </div>
                                        <p class="text-sm">{{ reply.body }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <p v-else class="text-sm text-muted-foreground">
                Belum ada komentar. Jadilah yang pertama!
            </p>
        </section>

        <section v-if="related.length" class="mt-10">
            <h2
                class="mb-3 text-sm font-bold tracking-wide text-muted-foreground uppercase"
            >
                Diskusi lain
            </h2>
            <div class="grid gap-3 sm:grid-cols-3">
                <Link
                    v-for="item in related"
                    :key="item.id"
                    :href="`/community/${item.id}`"
                    class="rounded-xl border border-border/60 bg-card p-4 transition hover:border-primary/40"
                >
                    <p class="line-clamp-3 text-sm text-muted-foreground">
                        {{ item.body }}
                    </p>
                    <p class="mt-2 text-xs font-medium text-primary">
                        {{ item.user.name }} · {{ item.likes_count }} suka
                    </p>
                </Link>
            </div>
        </section>
    </div>
</template>
