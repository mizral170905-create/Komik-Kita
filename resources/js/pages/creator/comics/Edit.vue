<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowUpRight,
    Check,
    Eye,
    EyeOff,
    ImagePlus,
    Layers,
    Pencil,
    Plus,
    Save,
    Trash2,
    Upload,
    X,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import CreatorNav from '@/components/CreatorNav.vue';
import EmptyState from '@/components/EmptyState.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import creator from '@/routes/creator';
import type { Category, Comic, ComicPage, Genre } from '@/types';

const props = defineProps<{
    comic: Comic & {
        chapters: (NonNullable<Comic['chapters']>[number] & {
            pages: ComicPage[];
            pages_count: number;
        })[];
    };
    categories: Category[];
    genres: Genre[];
    statuses: { value: string; label: string }[];
}>();

const coverPreview = ref<string | null>(props.comic.cover_url ?? null);
const coverInput = ref<HTMLInputElement | null>(null);

const form = useForm({
    title: props.comic.title,
    synopsis: props.comic.synopsis,
    category_id: (props.comic.category_id ?? '') as number | string,
    genres: (props.comic.genres ?? []).map((genre) => genre.id),
    status: props.comic.status,
    is_published: props.comic.is_published,
    cover: null as File | null,
});

const chapters = computed(() =>
    [...(props.comic.chapters ?? [])].sort((a, b) => b.number - a.number),
);

const nextChapterNumber = computed(
    () =>
        (props.comic.chapters ?? []).reduce(
            (max, item) => Math.max(max, item.number),
            0,
        ) + 1,
);

const chapterForm = useForm({
    number: nextChapterNumber.value,
    title: '',
    is_published: true,
    pages: [] as File[],
});

const chapterPageInput = ref<HTMLInputElement | null>(null);

const editingId = ref<number | null>(null);
const editForm = useForm({
    number: 1,
    title: '',
    is_published: true,
});
const chapterErrors = ref<Record<string, string>>({});

function pickCover(event: Event): void {
    const file = (event.target as HTMLInputElement).files?.[0];

    if (!file) {
        return;
    }

    form.cover = file;
    coverPreview.value = URL.createObjectURL(file);
}

function clearCover(): void {
    form.cover = null;
    coverPreview.value = props.comic.cover_url ?? null;

    if (coverInput.value) {
        coverInput.value.value = '';
    }
}

function saveComic(): void {
    form.patch(creator.comics.update.url({ comic: props.comic.slug }), {
        forceFormData: true,
        preserveScroll: true,
    });
}

function pickChapterPages(event: Event): void {
    chapterForm.pages = Array.from(
        (event.target as HTMLInputElement).files ?? [],
    );
}

function clearChapterPages(): void {
    chapterForm.pages = [];

    if (chapterPageInput.value) {
        chapterPageInput.value.value = '';
    }
}

function submitChapter(): void {
    chapterForm.post(creator.chapters.store.url({ comic: props.comic.slug }), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            chapterForm.reset('title', 'pages');
            chapterForm.number = nextChapterNumber.value;
            chapterForm.is_published = true;
            clearChapterPages();
        },
    });
}

function startEditChapter(
    chapter: NonNullable<Comic['chapters']>[number],
): void {
    editingId.value = chapter.id;
    editForm.number = chapter.number;
    editForm.title = chapter.title;
    editForm.is_published = chapter.is_published ?? false;
    editForm.clearErrors();
    chapterErrors.value = {};
}

function cancelEditChapter(): void {
    editingId.value = null;
    editForm.reset();
}

function saveChapter(chapter: NonNullable<Comic['chapters']>[number]): void {
    editForm.patch(
        creator.chapters.update.url({
            comic: props.comic.slug,
            chapter: chapter.id,
        }),
        {
            preserveScroll: true,
            onSuccess: () => {
                editingId.value = null;
            },
            onError: (errors) => {
                chapterErrors.value = errors;
            },
        },
    );
}

function removeChapter(chapter: NonNullable<Comic['chapters']>[number]): void {
    if (
        !confirm(
            `Hapus chapter ${chapter.number}? Semua halaman di dalamnya ikut terhapus.`,
        )
    ) {
        return;
    }

    router.delete(
        creator.chapters.destroy.url({
            comic: props.comic.slug,
            chapter: chapter.id,
        }),
        { preserveScroll: true },
    );
}

function uploadPages(
    chapter: NonNullable<Comic['chapters']>[number],
    event: Event,
): void {
    const input = event.target as HTMLInputElement;
    const files = Array.from(input.files ?? []);

    if (!files.length) {
        return;
    }

    router.post(
        creator.pages.store.url({
            comic: props.comic.slug,
            chapter: chapter.id,
        }),
        { pages: files },
        {
            forceFormData: true,
            preserveScroll: true,
            onFinish: () => {
                input.value = '';
            },
        },
    );
}

function removePage(
    chapter: NonNullable<Comic['chapters']>[number],
    page: ComicPage,
): void {
    if (!confirm(`Hapus halaman ${page.page_number}?`)) {
        return;
    }

    router.delete(
        creator.pages.destroy.url({
            comic: props.comic.slug,
            chapter: chapter.id,
            page: page.id,
        }),
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head :title="`Kelola ${comic.title}`" />

    <CreatorNav />

    <div class="mx-auto w-full max-w-5xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
        <div>
            <Link
                :href="creator.comics.index.url()"
                class="mb-4 inline-flex items-center gap-1 text-sm font-medium text-muted-foreground transition hover:text-primary"
            >
                <ArrowLeft class="size-4" />
                Kembali ke komik saya
            </Link>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-black tracking-tight sm:text-3xl">
                        {{ comic.title }}
                    </h1>
                    <span
                        class="rounded-full px-2.5 py-0.5 text-[10px] font-bold"
                        :class="
                            comic.is_published
                                ? 'bg-emerald-500/15 text-emerald-600'
                                : 'bg-amber-500/15 text-amber-600'
                        "
                    >
                        {{ comic.is_published ? 'PUBLISHED' : 'DRAFT' }}
                    </span>
                </div>
                <Button
                    v-if="comic.is_published"
                    as-child
                    variant="outline"
                    class="rounded-full"
                >
                    <a :href="`/comics/${comic.slug}`" target="_blank">
                        <ArrowUpRight class="size-4" />
                        Lihat publik
                    </a>
                </Button>
            </div>
        </div>

        <form
            class="space-y-6 rounded-2xl border border-border/60 bg-card p-5 shadow-sm sm:p-6"
            @submit.prevent="saveComic"
        >
            <h2 class="flex items-center gap-2 text-lg font-bold">
                <Pencil class="size-4 text-primary" />
                Detail komik
            </h2>

            <div class="grid gap-6 sm:grid-cols-[200px_1fr]">
                <div>
                    <label class="mb-2 block text-sm font-semibold"
                        >Cover</label
                    >
                    <div
                        class="relative overflow-hidden rounded-2xl border-2 border-dashed border-border bg-muted/40"
                    >
                        <img
                            v-if="coverPreview"
                            :src="coverPreview"
                            alt="Cover komik"
                            class="aspect-[2/3] w-full object-cover"
                        />
                        <button
                            v-else
                            type="button"
                            class="flex aspect-[2/3] w-full flex-col items-center justify-center gap-2 text-muted-foreground transition hover:bg-primary/5 hover:text-primary"
                            @click="coverInput?.click()"
                        >
                            <ImagePlus class="size-8" />
                            <span class="text-xs">Unggah cover</span>
                        </button>

                        <button
                            v-if="coverPreview"
                            type="button"
                            class="absolute top-2 right-2 rounded-full bg-black/70 p-1.5 text-white"
                            title="Ganti cover"
                            @click="coverInput?.click()"
                        >
                            <ImagePlus class="size-3.5" />
                        </button>
                    </div>
                    <input
                        ref="coverInput"
                        type="file"
                        accept="image/png,image/jpeg,image/webp"
                        class="hidden"
                        @change="pickCover"
                    />
                    <button
                        v-if="form.cover"
                        type="button"
                        class="mt-2 inline-flex items-center gap-1 text-xs text-muted-foreground hover:text-destructive"
                        @click="clearCover"
                    >
                        <X class="size-3" />
                        Batalkan cover baru
                    </button>
                    <InputError class="mt-1" :message="form.errors.cover" />
                </div>

                <div class="space-y-5">
                    <div>
                        <label
                            for="title"
                            class="mb-1.5 block text-sm font-semibold"
                        >
                            Judul komik
                        </label>
                        <input
                            id="title"
                            v-model="form.title"
                            type="text"
                            maxlength="150"
                            class="h-10 w-full rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-primary/50 focus:ring-3 focus:ring-primary/15"
                        />
                        <InputError class="mt-1" :message="form.errors.title" />
                    </div>

                    <div>
                        <label
                            for="synopsis"
                            class="mb-1.5 block text-sm font-semibold"
                        >
                            Sinopsis
                        </label>
                        <textarea
                            id="synopsis"
                            v-model="form.synopsis"
                            rows="4"
                            maxlength="5000"
                            class="w-full resize-none rounded-xl border border-border bg-background px-3 py-2 text-sm outline-none focus:border-primary/50 focus:ring-3 focus:ring-primary/15"
                        />
                        <InputError
                            class="mt-1"
                            :message="form.errors.synopsis"
                        />
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label
                                for="category"
                                class="mb-1.5 block text-sm font-semibold"
                            >
                                Kategori
                            </label>
                            <select
                                id="category"
                                v-model="form.category_id"
                                class="h-10 w-full rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-primary/50"
                            >
                                <option value="">Tanpa kategori</option>
                                <option
                                    v-for="category in categories"
                                    :key="category.id"
                                    :value="category.id"
                                >
                                    {{ category.name }}
                                </option>
                            </select>
                            <InputError
                                class="mt-1"
                                :message="form.errors.category_id"
                            />
                        </div>

                        <div>
                            <label
                                for="status"
                                class="mb-1.5 block text-sm font-semibold"
                            >
                                Status
                            </label>
                            <select
                                id="status"
                                v-model="form.status"
                                class="h-10 w-full rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-primary/50"
                            >
                                <option
                                    v-for="status in statuses"
                                    :key="status.value"
                                    :value="status.value"
                                >
                                    {{ status.label }}
                                </option>
                            </select>
                            <InputError
                                class="mt-1"
                                :message="form.errors.status"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold">Genre</label>
                <div class="flex flex-wrap gap-2">
                    <label
                        v-for="genre in genres"
                        :key="genre.id"
                        class="cursor-pointer"
                    >
                        <input
                            v-model="form.genres"
                            type="checkbox"
                            :value="genre.id"
                            class="peer sr-only"
                        />
                        <span
                            class="inline-flex rounded-full border border-border px-3 py-1.5 text-sm font-medium text-muted-foreground transition peer-checked:border-primary/50 peer-checked:bg-primary/10 peer-checked:text-primary hover:border-primary/40"
                        >
                            {{ genre.name }}
                        </span>
                    </label>
                </div>
                <InputError class="mt-1" :message="form.errors.genres" />
            </div>

            <label
                class="flex cursor-pointer items-start gap-3 rounded-xl border border-border bg-muted/30 p-4"
            >
                <input
                    v-model="form.is_published"
                    type="checkbox"
                    class="mt-0.5 size-4 rounded border-border accent-violet-600"
                />
                <span>
                    <span class="block text-sm font-semibold"
                        >Tampilkan di katalog</span
                    >
                    <span class="block text-xs text-muted-foreground">
                        Nonaktifkan untuk menyembunyikan komik kembali sebagai
                        draft.
                    </span>
                </span>
            </label>

            <div class="flex justify-end border-t border-border/50 pt-4">
                <Button
                    type="submit"
                    class="rounded-full bg-gradient-to-r from-violet-600 to-pink-600 text-white"
                    :disabled="form.processing"
                >
                    <Save class="size-4" />
                    {{ form.processing ? 'Menyimpan...' : 'Simpan perubahan' }}
                </Button>
            </div>
        </form>

        <section class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="flex items-center gap-2 text-lg font-bold">
                    <Layers class="size-5 text-primary" />
                    Chapter
                    <span class="text-sm font-normal text-muted-foreground">
                        ({{ comic.chapters?.length ?? 0 }})
                    </span>
                </h2>
            </div>

            <div v-if="chapters.length" class="space-y-3">
                <div
                    v-for="chapter in chapters"
                    :key="chapter.id"
                    class="overflow-hidden rounded-2xl border border-border/60 bg-card"
                >
                    <div class="flex flex-wrap items-center gap-3 p-4">
                        <span
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-sm font-bold text-primary"
                        >
                            {{ chapter.number }}
                        </span>

                        <div
                            v-if="editingId !== chapter.id"
                            class="min-w-0 flex-1"
                        >
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="truncate font-semibold">
                                    {{ chapter.title }}
                                </p>
                                <span
                                    class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-bold"
                                    :class="
                                        chapter.is_published
                                            ? 'bg-emerald-500/15 text-emerald-600'
                                            : 'bg-amber-500/15 text-amber-600'
                                    "
                                >
                                    <Eye
                                        v-if="chapter.is_published"
                                        class="size-3"
                                    />
                                    <EyeOff v-else class="size-3" />
                                    {{
                                        chapter.is_published
                                            ? 'TERBIT'
                                            : 'DRAFT'
                                    }}
                                </span>
                            </div>
                            <p class="text-xs text-muted-foreground">
                                {{ chapter.pages?.length ?? 0 }} halaman
                            </p>
                        </div>

                        <div v-else class="min-w-0 flex-1 space-y-2">
                            <div class="flex flex-wrap gap-2">
                                <input
                                    v-model.number="editForm.number"
                                    type="number"
                                    min="1"
                                    class="h-9 w-20 rounded-lg border border-border bg-background px-2 text-sm"
                                />
                                <input
                                    v-model="editForm.title"
                                    type="text"
                                    maxlength="150"
                                    class="h-9 min-w-40 flex-1 rounded-lg border border-border bg-background px-2 text-sm"
                                />
                                <label
                                    class="inline-flex items-center gap-2 rounded-lg border border-border px-3 text-xs font-medium"
                                >
                                    <input
                                        v-model="editForm.is_published"
                                        type="checkbox"
                                        class="size-3.5 accent-violet-600"
                                    />
                                    Terbit
                                </label>
                            </div>
                            <p
                                v-if="
                                    chapterErrors.number || chapterErrors.title
                                "
                                class="text-xs text-destructive"
                            >
                                {{
                                    chapterErrors.number || chapterErrors.title
                                }}
                            </p>
                        </div>

                        <div class="flex items-center gap-1">
                            <template v-if="editingId === chapter.id">
                                <Button
                                    size="icon-sm"
                                    class="rounded-lg"
                                    @click="saveChapter(chapter)"
                                >
                                    <Check class="size-3.5" />
                                </Button>
                                <Button
                                    size="icon-sm"
                                    variant="ghost"
                                    class="rounded-lg"
                                    @click="cancelEditChapter"
                                >
                                    <X class="size-3.5" />
                                </Button>
                            </template>
                            <template v-else>
                                <Button
                                    size="icon-sm"
                                    variant="ghost"
                                    class="rounded-lg"
                                    title="Ubah chapter"
                                    @click="startEditChapter(chapter)"
                                >
                                    <Pencil class="size-3.5" />
                                </Button>
                                <Button
                                    size="icon-sm"
                                    variant="ghost"
                                    class="rounded-lg text-destructive hover:bg-destructive/10"
                                    title="Hapus chapter"
                                    @click="removeChapter(chapter)"
                                >
                                    <Trash2 class="size-3.5" />
                                </Button>
                            </template>
                        </div>
                    </div>

                    <div class="border-t border-border/50 bg-muted/20 p-4">
                        <div
                            class="mb-3 flex flex-wrap items-center justify-between gap-2"
                        >
                            <p
                                class="text-xs font-semibold tracking-wide text-muted-foreground uppercase"
                            >
                                Halaman
                            </p>
                            <label
                                class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-border bg-card px-2.5 py-1.5 text-xs font-medium transition hover:border-primary/40 hover:text-primary"
                            >
                                <Upload class="size-3.5" />
                                Tambah foto
                                <input
                                    type="file"
                                    accept="image/png,image/jpeg,image/webp"
                                    multiple
                                    class="hidden"
                                    @change="uploadPages(chapter, $event)"
                                />
                            </label>
                        </div>
                        <p class="mb-3 text-xs text-muted-foreground">
                            Bisa pilih banyak foto sekaligus. Tiap chapter bisa
                            memakai foto yang berbeda-beda.
                        </p>

                        <div
                            v-if="chapter.pages?.length"
                            class="grid grid-cols-3 gap-2 sm:grid-cols-5 md:grid-cols-6"
                        >
                            <div
                                v-for="page in chapter.pages"
                                :key="page.id"
                                class="group relative overflow-hidden rounded-lg border border-border bg-card"
                            >
                                <img
                                    :src="page.image_url"
                                    :alt="`Halaman ${page.page_number}`"
                                    class="aspect-[3/4] w-full object-cover"
                                />
                                <span
                                    class="absolute bottom-1 left-1 rounded bg-black/60 px-1.5 text-[10px] font-bold text-white"
                                >
                                    {{ page.page_number }}
                                </span>
                                <button
                                    type="button"
                                    class="absolute top-1 right-1 rounded-full bg-black/70 p-1 text-white opacity-0 transition group-hover:opacity-100 hover:bg-destructive"
                                    @click="removePage(chapter, page)"
                                >
                                    <Trash2 class="size-3" />
                                </button>
                            </div>
                        </div>
                        <p v-else class="text-xs text-muted-foreground">
                            Belum ada halaman. Unggah gambar untuk chapter ini.
                        </p>
                    </div>
                </div>
            </div>

            <EmptyState
                v-else
                title="Belum ada chapter"
                description="Tambahkan chapter pertama melalui formulir di bawah."
            >
                <template #icon>
                    <Layers class="size-6" />
                </template>
            </EmptyState>
        </section>

        <form
            class="space-y-4 rounded-2xl border border-border/60 bg-card p-5 shadow-sm"
            @submit.prevent="submitChapter"
        >
            <h2 class="flex items-center gap-2 text-lg font-bold">
                <Plus class="size-5 text-primary" />
                Tambah chapter
            </h2>

            <div class="grid gap-4 sm:grid-cols-[100px_1fr]">
                <div>
                    <label class="mb-1.5 block text-sm font-semibold"
                        >Nomor</label
                    >
                    <input
                        v-model.number="chapterForm.number"
                        type="number"
                        min="1"
                        max="9999"
                        class="h-10 w-full rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-primary/50"
                    />
                    <InputError
                        class="mt-1"
                        :message="chapterForm.errors.number"
                    />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-semibold"
                        >Judul chapter</label
                    >
                    <input
                        v-model="chapterForm.title"
                        type="text"
                        maxlength="150"
                        placeholder="Misal: Awal yang baru"
                        class="h-10 w-full rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-primary/50 focus:ring-3 focus:ring-primary/15"
                    />
                    <InputError
                        class="mt-1"
                        :message="chapterForm.errors.title"
                    />
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold"
                    >Foto chapter (opsional)</label
                >
                <div class="flex flex-wrap items-center gap-3">
                    <label
                        class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-dashed border-border bg-muted/30 px-4 py-3 text-sm text-muted-foreground transition hover:border-primary/40 hover:text-primary"
                    >
                        <ImagePlus class="size-4" />
                        Pilih foto halaman
                        <input
                            ref="chapterPageInput"
                            type="file"
                            accept="image/png,image/jpeg,image/webp"
                            multiple
                            class="hidden"
                            @change="pickChapterPages"
                        />
                    </label>
                    <span v-if="chapterForm.pages.length" class="text-sm">
                        {{ chapterForm.pages.length }} file dipilih
                        <button
                            type="button"
                            class="ml-1 text-xs text-destructive hover:underline"
                            @click="clearChapterPages"
                        >
                            batal
                        </button>
                    </span>
                </div>
                <p class="mt-1.5 text-xs text-muted-foreground">
                    Pilih beberapa foto untuk chapter ini. Chapter berikutnya
                    bisa memakai foto yang berbeda.
                </p>
                <InputError class="mt-1" :message="chapterForm.errors.pages" />
            </div>

            <label class="flex cursor-pointer items-start gap-3">
                <input
                    v-model="chapterForm.is_published"
                    type="checkbox"
                    class="mt-0.5 size-4 rounded border-border accent-violet-600"
                />
                <span class="text-sm">
                    <span class="block font-semibold"
                        >Terbitkan chapter ini</span
                    >
                    <span class="block text-xs text-muted-foreground">
                        Chapter draft tidak bisa dibaca publik sampai
                        diterbitkan.
                    </span>
                </span>
            </label>

            <div class="flex justify-end border-t border-border/50 pt-4">
                <Button
                    type="submit"
                    class="rounded-full"
                    :disabled="chapterForm.processing"
                >
                    <Plus class="size-4" />
                    {{
                        chapterForm.processing
                            ? 'Menambahkan...'
                            : 'Tambah chapter'
                    }}
                </Button>
            </div>
        </form>
    </div>
</template>
