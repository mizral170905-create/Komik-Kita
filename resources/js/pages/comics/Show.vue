<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    Bookmark,
    BookOpen,
    Calendar,
    ChevronRight,
    Eye,
    Heart,
    Layers,
    LockKeyhole,
    MessageCircle,
    Send,
    Trash2,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import ComicCard from '@/components/ComicCard.vue';
import EmptyState from '@/components/EmptyState.vue';
import Paginator from '@/components/Paginator.vue';
import UserAvatar from '@/components/UserAvatar.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { login, register } from '@/routes';
import type {
    Chapter,
    Comic,
    Comment,
    Paginator as PaginatorType,
    ReadingHistory,
} from '@/types';

const props = defineProps<{
    comic: Comic & { chapters: Chapter[] };
    comments: PaginatorType<Comment>;
    isLiked: boolean;
    isBookmarked: boolean;
    readingHistory: ReadingHistory | null;
    related: Comic[];
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);
const commentBody = ref('');
const replyTo = ref<Comment | null>(null);
const replyBody = ref('');
const chapterId = ref<string>('');
const submitting = ref(false);
const commentToDelete = ref<Comment | null>(null);
const deleteDialogOpen = ref(false);

const firstChapter = computed(() => props.comic.chapters?.[0]);
const latestChapter = computed(
    () => props.comic.chapters?.[props.comic.chapters.length - 1],
);
const resumeChapter = computed(() => {
    if (!props.readingHistory?.chapter_id) {
        return latestChapter.value;
    }

    return (
        props.comic.chapters?.find(
            (chapter) => chapter.id === props.readingHistory?.chapter_id,
        ) ?? latestChapter.value
    );
});

const statusLabel = computed(
    () =>
        ({
            ongoing: 'Sedang Berjalan',
            completed: 'Tamat',
            hiatus: 'Hiatus',
        })[props.comic.status] ?? props.comic.status,
);

function formatNumber(value: number): string {
    return new Intl.NumberFormat('id-ID').format(value ?? 0);
}

function toggleLike(): void {
    router.post(
        `/comics/${props.comic.slug}/like`,
        {},
        { preserveScroll: true },
    );
}

function toggleBookmark(): void {
    router.post(
        `/comics/${props.comic.slug}/bookmark`,
        {},
        { preserveScroll: true },
    );
}

function submitComment(): void {
    if (!commentBody.value.trim()) {
        return;
    }

    submitting.value = true;
    router.post(
        `/comics/${props.comic.slug}/comments`,
        {
            body: commentBody.value,
            chapter_id: chapterId.value || null,
        },
        {
            preserveScroll: true,
            onSuccess: () => {
                commentBody.value = '';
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
        `/comics/${props.comic.slug}/comments`,
        {
            body: replyBody.value,
            parent_id: replyTo.value.id,
            chapter_id: chapterId.value || null,
        },
        {
            preserveScroll: true,
            onSuccess: () => {
                replyBody.value = '';
                replyTo.value = null;
            },
        },
    );
}

function deleteComment(comment: Comment): void {
    commentToDelete.value = comment;
    deleteDialogOpen.value = true;
}

function confirmDeleteComment(): void {
    if (!commentToDelete.value) {
        return;
    }

    router.delete(`/comments/${commentToDelete.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleteDialogOpen.value = false;
            commentToDelete.value = null;
        },
    });
}
</script>

<template>
    <Head :title="comic.title" />

    <div class="relative overflow-hidden border-b border-border/60">
        <div class="absolute inset-0">
            <img
                v-if="comic.cover_url"
                :src="comic.cover_url"
                class="size-full scale-110 object-cover blur-2xl brightness-50"
                alt=""
            />
            <div class="absolute inset-0 bg-background/75 backdrop-blur-xl" />
        </div>

        <div
            class="relative mx-auto grid w-full max-w-7xl gap-8 px-4 py-10 sm:px-6 lg:grid-cols-[240px_1fr] lg:px-8 lg:py-14"
        >
            <div
                class="mx-auto w-44 shrink-0 overflow-hidden rounded-2xl border border-border/60 shadow-2xl sm:w-52 lg:mx-0 lg:w-full"
            >
                <img
                    v-if="comic.cover_url"
                    :src="comic.cover_url"
                    :alt="comic.title"
                    class="aspect-[2/3] w-full object-cover"
                />
                <div
                    v-else
                    class="flex aspect-[2/3] items-center justify-center bg-gradient-to-br from-violet-600 to-pink-600 text-5xl font-black text-white"
                >
                    {{ comic.title.charAt(0) }}
                </div>
            </div>

            <div class="min-w-0 space-y-5">
                <div class="flex flex-wrap items-center gap-2">
                    <Badge
                        v-if="comic.category"
                        class="border-primary/30 bg-primary/10 text-primary"
                    >
                        {{ comic.category.name }}
                    </Badge>
                    <Badge variant="secondary">{{ statusLabel }}</Badge>
                    <Badge
                        v-for="genre in comic.genres"
                        :key="genre.id"
                        variant="outline"
                    >
                        {{ genre.name }}
                    </Badge>
                </div>

                <div>
                    <h1 class="text-3xl font-black tracking-tight sm:text-5xl">
                        {{ comic.title }}
                    </h1>
                    <div class="mt-3 flex flex-wrap items-center gap-4 text-sm">
                        <Link
                            :href="`/profile/${comic.creator?.username}`"
                            class="flex items-center gap-2 font-semibold text-primary hover:underline"
                        >
                            <UserAvatar
                                :name="comic.creator?.name ?? 'Kreator'"
                                :src="comic.creator?.avatar_url"
                                size="sm"
                            />
                            {{ comic.creator?.name }}
                        </Link>
                        <span
                            class="flex items-center gap-1.5 text-muted-foreground"
                        >
                            <Eye class="size-4" />
                            {{ formatNumber(comic.views_count) }} dibaca
                        </span>
                        <span
                            class="flex items-center gap-1.5 text-muted-foreground"
                        >
                            <Heart class="size-4" />
                            {{ formatNumber(comic.likes_count) }} suka
                        </span>
                        <span
                            class="flex items-center gap-1.5 text-muted-foreground"
                        >
                            <Layers class="size-4" />
                            {{ comic.chapters?.length ?? 0 }} chapter
                        </span>
                        <span
                            v-if="comic.published_at"
                            class="flex items-center gap-1.5 text-muted-foreground"
                        >
                            <Calendar class="size-4" />
                            {{
                                new Date(comic.published_at).toLocaleDateString(
                                    'id-ID',
                                    { month: 'long', year: 'numeric' },
                                )
                            }}
                        </span>
                    </div>
                </div>

                <p class="max-w-3xl leading-relaxed text-muted-foreground">
                    {{ comic.synopsis }}
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    <Button
                        v-if="resumeChapter"
                        as-child
                        size="lg"
                        class="rounded-full bg-gradient-to-r from-violet-600 to-pink-600 text-white shadow-lg shadow-violet-600/25"
                    >
                        <Link
                            :href="
                                user
                                    ? `/read/${comic.slug}/${resumeChapter.id}`
                                    : login().url
                            "
                        >
                            <BookOpen class="size-4" />
                            {{
                                readingHistory
                                    ? `Lanjut Ch. ${resumeChapter.number}`
                                    : 'Mulai baca'
                            }}
                        </Link>
                    </Button>

                    <Button
                        v-if="user"
                        variant="outline"
                        size="lg"
                        class="rounded-full"
                        :class="
                            isLiked
                                ? 'border-pink-500/50 bg-pink-500/10 text-pink-600'
                                : ''
                        "
                        @click="toggleLike"
                    >
                        <Heart
                            class="size-4"
                            :class="isLiked ? 'fill-current' : ''"
                        />
                        {{ isLiked ? 'Disukai' : 'Suka' }}
                        <span class="text-xs opacity-70">{{
                            formatNumber(comic.likes_count)
                        }}</span>
                    </Button>

                    <Button
                        v-if="user"
                        variant="outline"
                        size="lg"
                        class="rounded-full"
                        :class="
                            isBookmarked
                                ? 'border-primary/50 bg-primary/10 text-primary'
                                : ''
                        "
                        @click="toggleBookmark"
                    >
                        <Bookmark
                            class="size-4"
                            :class="isBookmarked ? 'fill-current' : ''"
                        />
                        {{ isBookmarked ? 'Tersimpan' : 'Simpan' }}
                    </Button>
                </div>

                <div
                    v-if="!user"
                    class="flex flex-wrap items-center gap-2 rounded-2xl border border-dashed border-primary/30 bg-primary/5 px-4 py-3 text-sm text-muted-foreground"
                >
                    <LockKeyhole class="size-4 shrink-0 text-primary" />
                    <span>
                        Daftar atau masuk untuk membaca chapter dan menyimpan
                        komik favoritmu.
                        <Link
                            :href="register().url"
                            class="font-semibold text-primary hover:underline"
                        >
                            Daftar akun
                        </Link>
                        atau
                        <Link
                            :href="login().url"
                            class="font-semibold text-primary hover:underline"
                        >
                            masuk
                        </Link>
                        .
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div
        class="mx-auto grid w-full max-w-7xl gap-10 px-4 py-10 sm:px-6 lg:grid-cols-[1fr_320px] lg:px-8"
    >
        <div class="space-y-10">
            <section>
                <h2 class="mb-4 flex items-center gap-2 text-xl font-bold">
                    <Layers class="size-5 text-primary" />
                    Daftar chapter
                    <span class="text-sm font-normal text-muted-foreground"
                        >({{ comic.chapters?.length ?? 0 }})</span
                    >
                </h2>

                <div
                    v-if="comic.chapters?.length"
                    class="overflow-hidden rounded-2xl border border-border/60 bg-card"
                >
                    <Link
                        v-for="chapter in [...(comic.chapters ?? [])].reverse()"
                        :key="chapter.id"
                        :href="`/read/${comic.slug}/${chapter.id}`"
                        class="group flex items-center gap-4 border-b border-border/50 px-4 py-3 transition last:border-b-0 hover:bg-primary/5"
                    >
                        <span
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-sm font-bold text-primary"
                        >
                            {{ chapter.number }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">
                                {{ chapter.title }}
                            </p>
                            <p class="text-xs text-muted-foreground">
                                {{ chapter.pages_count ?? 0 }} halaman
                                <template v-if="chapter.published_at">
                                    ·
                                    {{
                                        new Date(
                                            chapter.published_at,
                                        ).toLocaleDateString('id-ID', {
                                            day: 'numeric',
                                            month: 'short',
                                            year: 'numeric',
                                        })
                                    }}
                                </template>
                            </p>
                        </div>
                        <ChevronRight
                            class="size-4 text-muted-foreground transition group-hover:translate-x-1 group-hover:text-primary"
                        />
                    </Link>
                </div>
                <EmptyState
                    v-else
                    title="Belum ada chapter"
                    description="Kreator belum menerbitkan chapter untuk komik ini."
                />
            </section>

            <section>
                <h2 class="mb-4 flex items-center gap-2 text-xl font-bold">
                    <MessageCircle class="size-5 text-primary" />
                    Komentar
                    <span class="text-sm font-normal text-muted-foreground"
                        >({{ comic.comments_count }})</span
                    >
                </h2>

                <form
                    v-if="user"
                    class="mb-6 rounded-2xl border border-border/60 bg-card p-4"
                    @submit.prevent="submitComment"
                >
                    <div class="flex gap-3">
                        <UserAvatar
                            :name="user.name"
                            :src="user.avatar_url ?? user.avatar"
                            size="sm"
                        />
                        <div class="flex-1 space-y-3">
                            <textarea
                                v-model="commentBody"
                                rows="3"
                                maxlength="1000"
                                placeholder="Bagikan pendapatmu tentang komik ini..."
                                class="w-full resize-none rounded-xl border border-border bg-background px-3 py-2 text-sm outline-none focus:border-primary/50 focus:ring-3 focus:ring-primary/15"
                            />
                            <div class="flex flex-wrap items-center gap-3">
                                <select
                                    v-model="chapterId"
                                    class="h-9 rounded-lg border border-border bg-background px-2 text-xs"
                                >
                                    <option value="">Komentar umum</option>
                                    <option
                                        v-for="chapter in comic.chapters"
                                        :key="chapter.id"
                                        :value="chapter.id"
                                    >
                                        Chapter {{ chapter.number }}
                                    </option>
                                </select>
                                <Button
                                    type="submit"
                                    size="sm"
                                    class="ml-auto rounded-full"
                                    :disabled="
                                        submitting || !commentBody.trim()
                                    "
                                >
                                    <Send class="size-3.5" />
                                    Kirim
                                </Button>
                            </div>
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
                    atau
                    <Link href="/register" class="font-semibold text-primary"
                        >daftar</Link
                    >
                    untuk ikut berkomentar.
                </div>

                <div v-if="comments.data.length" class="space-y-4">
                    <div
                        v-for="comment in comments.data"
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
                                    <span class="text-xs text-muted-foreground">
                                        {{
                                            new Date(
                                                comment.created_at,
                                            ).toLocaleDateString('id-ID', {
                                                day: 'numeric',
                                                month: 'short',
                                                year: 'numeric',
                                            })
                                        }}
                                    </span>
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
                                            <div
                                                class="flex items-center gap-2"
                                            >
                                                <Link
                                                    :href="`/profile/${reply.user.username}`"
                                                    class="text-xs font-semibold hover:text-primary"
                                                    >{{ reply.user.name }}</Link
                                                >
                                                <span
                                                    class="text-[10px] text-muted-foreground"
                                                    >{{
                                                        new Date(
                                                            reply.created_at,
                                                        ).toLocaleDateString(
                                                            'id-ID',
                                                            {
                                                                day: 'numeric',
                                                                month: 'short',
                                                                year: 'numeric',
                                                            },
                                                        )
                                                    }}</span
                                                >
                                                <button
                                                    v-if="
                                                        user &&
                                                        (user.id ===
                                                            reply.user.id ||
                                                            user.role ===
                                                                'admin')
                                                    "
                                                    type="button"
                                                    class="ml-auto text-muted-foreground hover:text-destructive"
                                                    @click="
                                                        deleteComment(reply)
                                                    "
                                                >
                                                    <Trash2 class="size-3" />
                                                </button>
                                            </div>
                                            <p class="text-sm">
                                                {{ reply.body }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <EmptyState
                    v-else
                    title="Belum ada komentar"
                    description="Jadilah yang pertama membuka diskusi tentang komik ini."
                />

                <Paginator :paginator="comments" />
            </section>
        </div>

        <aside class="space-y-6">
            <div class="rounded-2xl border border-border/60 bg-card p-5">
                <h3
                    class="mb-3 text-sm font-bold tracking-wide text-muted-foreground uppercase"
                >
                    Tentang kreator
                </h3>
                <Link
                    :href="`/profile/${comic.creator?.username}`"
                    class="flex items-center gap-3"
                >
                    <UserAvatar
                        :name="comic.creator?.name ?? 'Kreator'"
                        :src="comic.creator?.avatar_url"
                        size="lg"
                    />
                    <div class="min-w-0">
                        <p class="truncate font-bold hover:text-primary">
                            {{ comic.creator?.name }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            @{{ comic.creator?.username }}
                        </p>
                    </div>
                </Link>
                <p
                    v-if="comic.creator?.bio"
                    class="mt-3 line-clamp-4 text-sm text-muted-foreground"
                >
                    {{ comic.creator.bio }}
                </p>
            </div>

            <div>
                <h3
                    class="mb-3 text-sm font-bold tracking-wide text-muted-foreground uppercase"
                >
                    Komik serupa
                </h3>
                <div class="grid grid-cols-2 gap-3">
                    <ComicCard
                        v-for="item in related"
                        :key="item.id"
                        :comic="item"
                        :show-stats="false"
                    />
                </div>
                <EmptyState
                    v-if="!related.length"
                    title="Belum ada rekomendasi"
                    description="Kreator lain sedang menyiapkan karya serupa."
                />
            </div>
        </aside>
    </div>

    <Dialog v-model:open="deleteDialogOpen">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Hapus komentar?</DialogTitle>
                <DialogDescription>
                    Komentar akan dihapus permanen dan tidak bisa dikembalikan.
                </DialogDescription>
            </DialogHeader>
            <DialogFooter class="gap-2">
                <DialogClose as-child>
                    <Button variant="secondary">Batal</Button>
                </DialogClose>
                <Button variant="destructive" @click="confirmDeleteComment">
                    <Trash2 class="size-3.5" />
                    Hapus
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
