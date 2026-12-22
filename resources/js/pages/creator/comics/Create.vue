<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, ImagePlus, Images, Save, X } from '@lucide/vue';
import { computed, onBeforeUnmount, ref } from 'vue';
import CreatorNav from '@/components/CreatorNav.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import creator from '@/routes/creator';
import type { Category, Genre } from '@/types';

const props = defineProps<{
    categories: Category[];
    genres: Genre[];
    statuses: { value: string; label: string }[];
}>();

const coverPreview = ref<string | null>(null);
const coverInput = ref<HTMLInputElement | null>(null);
const firstPageInput = ref<HTMLInputElement | null>(null);

type PagePreview = { url: string; name: string };
const firstPagePreviews = ref<PagePreview[]>([]);

const form = useForm({
    title: '',
    synopsis: '',
    category_id: '' as number | string,
    genres: [] as number[],
    status: 'ongoing',
    is_published: false,
    cover: null as File | null,
    first_chapter_title: '',
    first_chapter_is_published: true,
    pages: [] as File[],
});

const selectedGenreCount = computed(() => form.genres.length);
const pageError = computed(
    () =>
        form.errors.pages ??
        Object.entries(form.errors).find(([key]) =>
            key.startsWith('pages.'),
        )?.[1] ??
        '',
);

function pickCover(event: Event): void {
    const file = (event.target as HTMLInputElement).files?.[0];

    if (!file) {
        return;
    }

    form.cover = file;
    coverPreview.value = URL.createObjectURL(file);
}

function clearCover(): void {
    if (coverPreview.value?.startsWith('blob:')) {
        URL.revokeObjectURL(coverPreview.value);
    }

    form.cover = null;
    coverPreview.value = null;

    if (coverInput.value) {
        coverInput.value.value = '';
    }
}

function pickFirstPages(event: Event): void {
    const files = Array.from((event.target as HTMLInputElement).files ?? []);

    firstPagePreviews.value.forEach((preview) =>
        URL.revokeObjectURL(preview.url),
    );

    form.pages = files;
    firstPagePreviews.value = files.map((file) => ({
        url: URL.createObjectURL(file),
        name: file.name,
    }));
}

function removeFirstPage(index: number): void {
    URL.revokeObjectURL(firstPagePreviews.value[index].url);
    firstPagePreviews.value.splice(index, 1);
    form.pages.splice(index, 1);

    if (firstPageInput.value) {
        firstPageInput.value.value = '';
    }
}

onBeforeUnmount(() => {
    if (coverPreview.value?.startsWith('blob:')) {
        URL.revokeObjectURL(coverPreview.value);
    }

    firstPagePreviews.value.forEach((preview) =>
        URL.revokeObjectURL(preview.url),
    );
});

function submit(): void {
    form.post(creator.comics.store.url(), {
        forceFormData: true,
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Komik Baru" />

    <CreatorNav />

    <div class="mx-auto w-full max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <Link
            :href="creator.comics.index.url()"
            class="mb-5 inline-flex items-center gap-1 text-sm font-medium text-muted-foreground transition hover:text-primary"
        >
            <ArrowLeft class="size-4" />
            Kembali ke komik saya
        </Link>

        <div class="mb-6">
            <h1 class="text-2xl font-black tracking-tight sm:text-3xl">
                Komik <span class="text-gradient">Baru</span>
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Isi detail komik dan pilih foto untuk chapter pertama sekaligus.
                Setiap chapter bisa memakai foto yang berbeda-beda.
            </p>
        </div>

        <form
            class="space-y-6 rounded-2xl border border-border/60 bg-card p-5 shadow-sm sm:p-6"
            @submit.prevent="submit"
        >
            <div class="grid gap-6 sm:grid-cols-[220px_1fr]">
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
                            alt="Pratinjau cover"
                            class="aspect-[2/3] w-full object-cover"
                        />
                        <button
                            v-else
                            type="button"
                            class="flex aspect-[2/3] w-full flex-col items-center justify-center gap-2 text-muted-foreground transition hover:bg-primary/5 hover:text-primary"
                            @click="coverInput?.click()"
                        >
                            <ImagePlus class="size-8" />
                            <span class="px-3 text-center text-xs">
                                Unggah cover (JPG, PNG, WEBP, maks 4 MB)
                            </span>
                        </button>

                        <button
                            v-if="coverPreview"
                            type="button"
                            class="absolute top-2 right-2 rounded-full bg-black/70 p-1.5 text-white"
                            @click="clearCover"
                        >
                            <X class="size-3.5" />
                        </button>
                    </div>
                    <input
                        ref="coverInput"
                        type="file"
                        accept="image/png,image/jpeg,image/webp"
                        class="hidden"
                        @change="pickCover"
                    />
                    <InputError class="mt-2" :message="form.errors.cover" />
                </div>

                <div class="space-y-5">
                    <div>
                        <label
                            for="title"
                            class="mb-1.5 block text-sm font-semibold"
                            >Judul komik</label
                        >
                        <input
                            id="title"
                            v-model="form.title"
                            type="text"
                            maxlength="150"
                            placeholder="Misal: Senja di Ujung Kota"
                            class="h-10 w-full rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-primary/50 focus:ring-3 focus:ring-primary/15"
                        />
                        <InputError class="mt-1" :message="form.errors.title" />
                    </div>

                    <div>
                        <label
                            for="synopsis"
                            class="mb-1.5 block text-sm font-semibold"
                            >Sinopsis</label
                        >
                        <textarea
                            id="synopsis"
                            v-model="form.synopsis"
                            rows="5"
                            maxlength="5000"
                            placeholder="Ceritakan garis besar komikmu..."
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
                                >Kategori</label
                            >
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
                                >Status</label
                            >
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
                <div class="mb-2 flex items-center justify-between">
                    <label class="text-sm font-semibold">Genre</label>
                    <span class="text-xs text-muted-foreground"
                        >{{ selectedGenreCount }}/6 dipilih</span
                    >
                </div>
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

            <section
                class="space-y-4 rounded-2xl border border-primary/20 bg-primary/5 p-4 sm:p-5"
            >
                <div class="flex items-start gap-3">
                    <Images class="mt-0.5 size-5 shrink-0 text-primary" />
                    <div>
                        <h2 class="text-sm font-bold">
                            Halaman chapter pertama
                            <span class="font-normal text-muted-foreground"
                                >(opsional)</span
                            >
                        </h2>
                        <p
                            class="mt-0.5 text-xs leading-relaxed text-muted-foreground"
                        >
                            Pilih beberapa foto sekaligus untuk chapter 1. Nanti
                            kamu bisa menambah chapter lain dengan foto yang
                            berbeda-beda.
                        </p>
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label
                            for="first_chapter_title"
                            class="mb-1.5 block text-xs font-semibold"
                            >Judul chapter</label
                        >
                        <input
                            id="first_chapter_title"
                            v-model="form.first_chapter_title"
                            type="text"
                            maxlength="150"
                            placeholder="Misal: Awal yang Tenang"
                            class="h-10 w-full rounded-xl border border-border bg-background px-3 text-sm outline-none focus:border-primary/50 focus:ring-3 focus:ring-primary/15"
                        />
                        <InputError
                            class="mt-1"
                            :message="form.errors.first_chapter_title"
                        />
                    </div>
                    <label
                        class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-border bg-background px-3 text-sm"
                    >
                        <input
                            v-model="form.first_chapter_is_published"
                            type="checkbox"
                            class="size-4 rounded border-border accent-violet-600"
                        />
                        <span>Terbitkan chapter ini</span>
                    </label>
                </div>

                <div>
                    <label
                        class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-dashed border-border bg-background px-4 py-3 text-sm text-muted-foreground transition hover:border-primary/40 hover:text-primary"
                    >
                        <ImagePlus class="size-4" />
                        Pilih foto halaman
                        <input
                            ref="firstPageInput"
                            type="file"
                            accept="image/png,image/jpeg,image/webp"
                            multiple
                            class="hidden"
                            @change="pickFirstPages"
                        />
                    </label>
                    <p class="mt-1.5 text-xs text-muted-foreground">
                        JPG, PNG, atau WEBP · maksimal 8 MB per foto · maksimal
                        40 foto
                    </p>
                    <InputError class="mt-1" :message="pageError" />
                </div>

                <div
                    v-if="firstPagePreviews.length"
                    class="grid grid-cols-3 gap-2 sm:grid-cols-5 lg:grid-cols-6"
                >
                    <div
                        v-for="(preview, index) in firstPagePreviews"
                        :key="`${preview.name}-${index}`"
                        class="group relative overflow-hidden rounded-lg border border-border bg-background"
                        :title="preview.name"
                    >
                        <img
                            :src="preview.url"
                            :alt="`Halaman ${index + 1}`"
                            class="aspect-[3/4] w-full object-cover"
                        />
                        <span
                            class="absolute bottom-1 left-1 rounded bg-black/60 px-1.5 text-[10px] font-bold text-white"
                        >
                            {{ index + 1 }}
                        </span>
                        <button
                            type="button"
                            class="absolute top-1 right-1 rounded-full bg-black/70 p-1 text-white transition hover:bg-destructive"
                            :aria-label="`Hapus ${preview.name}`"
                            @click="removeFirstPage(index)"
                        >
                            <X class="size-3" />
                        </button>
                    </div>
                </div>
            </section>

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
                        >Terbitkan sekarang</span
                    >
                    <span class="block text-xs text-muted-foreground">
                        Jika tidak dicentang, komik disimpan sebagai draft dan
                        tidak tampil di katalog.
                    </span>
                </span>
            </label>

            <div
                class="flex flex-wrap items-center justify-end gap-3 border-t border-border/50 pt-4"
            >
                <Button
                    as-child
                    variant="outline"
                    type="button"
                    class="rounded-full"
                >
                    <Link :href="creator.comics.index.url()">Batal</Link>
                </Button>
                <Button
                    type="submit"
                    class="rounded-full bg-gradient-to-r from-violet-600 to-pink-600 text-white"
                    :disabled="form.processing"
                >
                    <Save class="size-4" />
                    {{ form.processing ? 'Menyimpan...' : 'Simpan komik' }}
                </Button>
            </div>
        </form>
    </div>
</template>
