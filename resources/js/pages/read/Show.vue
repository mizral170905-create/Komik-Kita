<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    Bookmark,
    ChevronLeft,
    ChevronRight,
    Heart,
    List,
    Rows3,
    Square,
    SunMoon,
} from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import UserAvatar from '@/components/UserAvatar.vue';
import type { Chapter, Comic } from '@/types';

const props = defineProps<{
    comic: Pick<
        Comic,
        | 'id'
        | 'title'
        | 'slug'
        | 'cover_url'
        | 'views_count'
        | 'likes_count'
        | 'bookmarks_count'
    > & {
        creator?: {
            id: number;
            name: string;
            username: string;
            avatar_url?: string | null;
        };
    };
    chapter: Chapter & {
        pages: { id: number; image_url: string; page_number: number }[];
    };
    chapters: (Chapter & { pages_count: number })[];
    previousChapter: Pick<Chapter, 'id' | 'title' | 'number'> | null;
    nextChapter: Pick<Chapter, 'id' | 'title' | 'number'> | null;
    isBookmarked: boolean;
    isLiked: boolean;
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);
const mode = ref<'vertical' | 'single'>('vertical');
const currentPage = ref(1);
const chapterMenuOpen = ref(false);
const sentPage = ref(0);

const totalPages = computed(() => props.chapter.pages.length);

function reportProgress(): void {
    if (!user.value || sentPage.value === currentPage.value) {
        return;
    }

    sentPage.value = currentPage.value;

    router.post(
        `/read/${props.comic.slug}/${props.chapter.id}/progress`,
        { last_page: currentPage.value },
        { preserveScroll: true, preserveState: true },
    );
}

function goToPage(index: number): void {
    currentPage.value = Math.min(Math.max(index, 1), totalPages.value);
    reportProgress();

    if (mode.value === 'single') {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

function handleScroll(): void {
    if (mode.value !== 'vertical' || !totalPages.value) {
        return;
    }

    const images = Array.from(
        document.querySelectorAll<HTMLElement>('[data-reader-page]'),
    );

    let visible = 1;
    const viewportMiddle = window.innerHeight * 0.45;

    images.forEach((image, index) => {
        const rect = image.getBoundingClientRect();

        if (rect.top <= viewportMiddle) {
            visible = index + 1;
        }
    });

    if (visible !== currentPage.value) {
        currentPage.value = visible;
        reportProgress();
    }
}

function handleKey(event: KeyboardEvent): void {
    if (event.key === 'ArrowRight') {
        goToPage(currentPage.value + 1);
    }

    if (event.key === 'ArrowLeft') {
        goToPage(currentPage.value - 1);
    }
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

onMounted(() => {
    window.addEventListener('scroll', handleScroll, { passive: true });
    window.addEventListener('keydown', handleKey);
});

onBeforeUnmount(() => {
    window.removeEventListener('scroll', handleScroll);
    window.removeEventListener('keydown', handleKey);
});
</script>

<template>
    <Head :title="`${comic.title} - Chapter ${chapter.number}`" />

    <div class="flex min-h-dvh flex-col bg-neutral-950 text-neutral-100">
        <header
            class="sticky top-0 z-40 border-b border-white/10 bg-neutral-950/90 backdrop-blur"
        >
            <div
                class="mx-auto flex h-14 w-full max-w-6xl items-center gap-3 px-3 sm:px-6"
            >
                <Link
                    :href="`/comics/${comic.slug}`"
                    class="inline-flex size-9 items-center justify-center rounded-lg text-neutral-300 transition hover:bg-white/10 hover:text-white"
                    aria-label="Kembali ke detail komik"
                >
                    <ChevronLeft class="size-5" />
                </Link>

                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold">
                        {{ comic.title }}
                    </p>
                    <p class="truncate text-xs text-neutral-400">
                        Chapter {{ chapter.number }} · {{ chapter.title }}
                    </p>
                </div>

                <div class="relative">
                    <button
                        type="button"
                        class="inline-flex h-9 items-center gap-2 rounded-lg border border-white/10 px-3 text-xs font-medium text-neutral-200 transition hover:bg-white/10"
                        @click="chapterMenuOpen = !chapterMenuOpen"
                    >
                        <List class="size-4" />
                        <span class="hidden sm:inline">Chapter</span>
                    </button>

                    <div
                        v-if="chapterMenuOpen"
                        class="absolute right-0 mt-2 max-h-80 w-64 scrollbar-thin overflow-y-auto rounded-xl border border-white/10 bg-neutral-900 p-2 shadow-2xl"
                    >
                        <Link
                            v-for="item in chapters"
                            :key="item.id"
                            :href="`/read/${comic.slug}/${item.id}`"
                            class="flex items-center justify-between rounded-lg px-3 py-2 text-sm transition hover:bg-white/10"
                            :class="
                                item.id === chapter.id
                                    ? 'bg-violet-500/20 text-violet-300'
                                    : 'text-neutral-300'
                            "
                            @click="chapterMenuOpen = false"
                        >
                            <span class="truncate"
                                >Ch. {{ item.number }} · {{ item.title }}</span
                            >
                            <span class="text-xs opacity-60"
                                >{{ item.pages_count }}p</span
                            >
                        </Link>
                    </div>
                </div>

                <div class="flex items-center gap-1">
                    <button
                        type="button"
                        class="inline-flex h-9 items-center gap-1.5 rounded-lg px-2 text-xs transition hover:bg-white/10"
                        :class="
                            mode === 'vertical'
                                ? 'text-violet-300'
                                : 'text-neutral-400'
                        "
                        title="Mode gulir vertikal"
                        @click="mode = 'vertical'"
                    >
                        <Rows3 class="size-4" />
                    </button>
                    <button
                        type="button"
                        class="inline-flex h-9 items-center gap-1.5 rounded-lg px-2 text-xs transition hover:bg-white/10"
                        :class="
                            mode === 'single'
                                ? 'text-violet-300'
                                : 'text-neutral-400'
                        "
                        title="Mode satu halaman"
                        @click="mode = 'single'"
                    >
                        <Square class="size-4" />
                    </button>
                    <button
                        v-if="user"
                        type="button"
                        class="inline-flex h-9 items-center gap-1.5 rounded-lg px-2 text-xs transition hover:bg-white/10"
                        :class="
                            isBookmarked
                                ? 'text-violet-300'
                                : 'text-neutral-400'
                        "
                        title="Simpan ke library"
                        @click="toggleBookmark"
                    >
                        <Bookmark
                            class="size-4"
                            :class="isBookmarked ? 'fill-current' : ''"
                        />
                    </button>
                    <button
                        v-if="user"
                        type="button"
                        class="inline-flex h-9 items-center gap-1.5 rounded-lg px-2 text-xs transition hover:bg-white/10"
                        :class="isLiked ? 'text-pink-400' : 'text-neutral-400'"
                        title="Suka komik"
                        @click="toggleLike"
                    >
                        <Heart
                            class="size-4"
                            :class="isLiked ? 'fill-current' : ''"
                        />
                    </button>
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-3xl flex-1 px-0 py-4 sm:px-4">
            <div v-if="!totalPages" class="px-6 py-24 text-center">
                <p class="text-lg font-semibold">
                    Chapter ini belum punya halaman.
                </p>
                <p class="mt-1 text-sm text-neutral-400">
                    Kreator sedang menyiapkan gambarnya.
                </p>
            </div>

            <div v-else-if="mode === 'vertical'" class="space-y-1">
                <div
                    v-for="(image, index) in chapter.pages"
                    :key="image.id"
                    data-reader-page
                    class="overflow-hidden bg-neutral-900"
                >
                    <img
                        :src="image.image_url"
                        :alt="`Halaman ${index + 1}`"
                        loading="lazy"
                        class="mx-auto w-full max-w-3xl"
                    />
                </div>
            </div>

            <div v-else class="flex flex-col items-center">
                <img
                    v-if="chapter.pages[currentPage - 1]"
                    :src="chapter.pages[currentPage - 1].image_url"
                    :alt="`Halaman ${currentPage}`"
                    class="max-h-[82dvh] w-auto max-w-full object-contain"
                />
                <div
                    class="mt-4 flex w-full items-center justify-between gap-3 px-4"
                >
                    <button
                        type="button"
                        class="inline-flex items-center gap-1 rounded-full border border-white/15 px-4 py-2 text-sm transition hover:bg-white/10 disabled:opacity-30"
                        :disabled="currentPage <= 1"
                        @click="goToPage(currentPage - 1)"
                    >
                        <ArrowLeft class="size-4" /> Sebelumnya
                    </button>
                    <span class="text-xs text-neutral-400">
                        {{ currentPage }} / {{ totalPages }}
                    </span>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1 rounded-full border border-white/15 px-4 py-2 text-sm transition hover:bg-white/10 disabled:opacity-30"
                        :disabled="currentPage >= totalPages"
                        @click="goToPage(currentPage + 1)"
                    >
                        Berikutnya <ArrowRight class="size-4" />
                    </button>
                </div>
            </div>
        </main>

        <footer
            class="sticky bottom-0 z-30 border-t border-white/10 bg-neutral-950/95 backdrop-blur"
        >
            <div
                class="mx-auto flex w-full max-w-6xl items-center gap-3 px-3 py-3 sm:px-6"
            >
                <Link
                    v-if="previousChapter"
                    :href="`/read/${comic.slug}/${previousChapter.id}`"
                    class="inline-flex flex-1 items-center gap-2 rounded-xl border border-white/10 px-3 py-2 text-left transition hover:bg-white/10"
                >
                    <ChevronLeft class="size-4 shrink-0" />
                    <span class="min-w-0">
                        <span class="block text-[10px] text-neutral-400"
                            >Chapter sebelumnya</span
                        >
                        <span class="block truncate text-xs font-medium"
                            >Ch. {{ previousChapter.number }} ·
                            {{ previousChapter.title }}</span
                        >
                    </span>
                </Link>
                <div
                    v-else
                    class="flex-1 rounded-xl border border-white/5 px-3 py-2 text-xs text-neutral-600"
                >
                    Chapter pertama
                </div>

                <div class="hidden flex-col items-center px-2 sm:flex">
                    <UserAvatar
                        :name="comic.creator?.name ?? 'Kreator'"
                        :src="comic.creator?.avatar_url"
                        size="xs"
                    />
                    <span class="mt-1 text-[10px] text-neutral-400">{{
                        currentPage
                    }}</span>
                </div>

                <Link
                    v-if="nextChapter"
                    :href="`/read/${comic.slug}/${nextChapter.id}`"
                    class="inline-flex flex-1 items-center justify-end gap-2 rounded-xl border border-white/10 px-3 py-2 text-right transition hover:bg-white/10"
                >
                    <span class="min-w-0">
                        <span class="block text-[10px] text-neutral-400"
                            >Chapter berikutnya</span
                        >
                        <span class="block truncate text-xs font-medium"
                            >Ch. {{ nextChapter.number }} ·
                            {{ nextChapter.title }}</span
                        >
                    </span>
                    <ChevronRight class="size-4 shrink-0" />
                </Link>
                <Link
                    v-else
                    :href="`/comics/${comic.slug}`"
                    class="inline-flex flex-1 items-center justify-end gap-2 rounded-xl border border-white/10 px-3 py-2 text-right text-xs transition hover:bg-white/10"
                >
                    Selesai membaca
                    <ArrowRight class="size-4" />
                </Link>
            </div>
        </footer>
    </div>
</template>
