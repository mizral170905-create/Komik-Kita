<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    ArrowLeft,
    BookOpen,
    Ghost,
    Moon,
    PenTool,
    Sparkles,
    Sun,
    Swords,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import { useAppearance } from '@/composables/useAppearance';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();

const page = usePage();
const name = computed(() => page.props.name ?? 'KomikKita');

const { resolvedAppearance, updateAppearance } = useAppearance();

function toggleAppearance(): void {
    updateAppearance(resolvedAppearance.value === 'dark' ? 'light' : 'dark');
}
</script>

<template>
    <div
        class="relative min-h-svh bg-background lg:grid lg:grid-cols-[1.05fr_1fr]"
    >
        <aside
            class="relative hidden overflow-hidden bg-[#0a0613] text-white lg:flex lg:flex-col"
        >
            <div
                class="absolute -top-40 -left-32 size-[38rem] rounded-full bg-violet-600/30 blur-3xl"
            />
            <div
                class="absolute top-1/4 -right-40 size-[34rem] rounded-full bg-fuchsia-600/25 blur-3xl"
            />
            <div
                class="absolute bottom-0 left-1/4 size-[26rem] rounded-full bg-pink-600/20 blur-3xl"
            />
            <div
                class="absolute inset-0 [background-image:linear-gradient(to_right,rgba(255,255,255,0.25)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.25)_1px,transparent_1px)] [mask-image:radial-gradient(ellipse_at_center,black,transparent_78%)] [background-size:56px_56px] opacity-[0.16]"
            />

            <div
                class="relative z-10 flex h-full flex-col gap-10 p-10 xl:p-14 2xl:p-16"
            >
                <div class="flex items-center justify-between">
                    <Link
                        :href="home()"
                        class="flex items-center gap-2.5"
                        aria-label="KomikKita"
                    >
                        <span
                            class="flex size-10 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-pink-500 text-white shadow-lg shadow-violet-950/40"
                        >
                            <BookOpen class="size-5" />
                        </span>
                        <span class="flex flex-col leading-none">
                            <span class="text-lg font-black tracking-tight">
                                Komik<span class="text-gradient">Kita</span>
                            </span>
                            <span class="text-[10px] text-white/50">
                                Baca, Berkarya, Berbagi
                            </span>
                        </span>
                    </Link>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/5 px-2.5 py-1 text-[10px] font-semibold tracking-wide text-white/70 uppercase"
                    >
                        <Sparkles class="size-3 text-pink-300" />
                        Komunitas lokal
                    </span>
                </div>

                <div class="space-y-4">
                    <h1
                        class="max-w-lg text-4xl leading-[1.08] font-black tracking-tight xl:text-5xl"
                    >
                        Baca. Berkarya.
                        <span class="text-gradient">Berbagi Cerita.</span>
                    </h1>
                    <p class="max-w-md text-sm leading-relaxed text-white/60">
                        Temukan komik lokal terbaik, ikuti kreator favoritmu,
                        dan bagikan ceritamu sendiri. Semua dalam satu komunitas
                        yang tumbuh bersama.
                    </p>
                </div>

                <div
                    class="relative h-52 w-full max-w-md select-none"
                    aria-hidden="true"
                >
                    <div
                        class="absolute top-2 left-0 flex aspect-[2/3] w-32 -rotate-6 flex-col justify-between overflow-hidden rounded-2xl border border-white/20 bg-gradient-to-br from-violet-600 via-purple-600 to-fuchsia-600 p-3.5 shadow-2xl shadow-violet-950/50 transition duration-500 hover:-translate-y-1 hover:rotate-0"
                    >
                        <span
                            class="text-[8px] font-semibold tracking-[0.2em] text-white/70 uppercase"
                            >Fantasi</span
                        >
                        <div class="space-y-1.5">
                            <p class="text-xs leading-tight font-black">
                                Langit Kota
                            </p>
                            <div class="h-0.5 w-7 rounded-full bg-white/60" />
                        </div>
                    </div>

                    <div
                        class="absolute top-0 left-24 z-10 flex aspect-[2/3] w-32 flex-col justify-between overflow-hidden rounded-2xl border border-white/20 bg-gradient-to-br from-amber-500 via-orange-600 to-rose-600 p-3.5 shadow-2xl shadow-orange-950/40 transition duration-500 hover:-translate-y-1"
                    >
                        <span
                            class="text-[8px] font-semibold tracking-[0.2em] text-white/70 uppercase"
                            >Aksi</span
                        >
                        <Swords class="size-7 text-white/80" />
                        <div class="space-y-1.5">
                            <p class="text-xs leading-tight font-black">
                                Pedang Senja
                            </p>
                            <div class="h-0.5 w-7 rounded-full bg-white/60" />
                        </div>
                    </div>

                    <div
                        class="absolute top-2 left-48 flex aspect-[2/3] w-32 rotate-6 flex-col justify-between overflow-hidden rounded-2xl border border-white/20 bg-gradient-to-br from-cyan-500 via-teal-600 to-emerald-600 p-3.5 shadow-2xl shadow-cyan-950/40 transition duration-500 hover:-translate-y-1 hover:rotate-0"
                    >
                        <span
                            class="text-[8px] font-semibold tracking-[0.2em] text-white/70 uppercase"
                            >Misteri</span
                        >
                        <Ghost class="size-7 text-white/80" />
                        <div class="space-y-1.5">
                            <p class="text-xs leading-tight font-black">
                                Hantu Perpustakaan
                            </p>
                            <div class="h-0.5 w-7 rounded-full bg-white/60" />
                        </div>
                    </div>
                </div>

                <ul class="grid gap-3 text-sm text-white/70">
                    <li class="flex items-center gap-3">
                        <span
                            class="flex size-8 shrink-0 items-center justify-center rounded-lg border border-white/10 bg-white/5"
                        >
                            <BookOpen class="size-4 text-violet-300" />
                        </span>
                        Ribuan halaman cerita dari kreator lokal
                    </li>
                    <li class="flex items-center gap-3">
                        <span
                            class="flex size-8 shrink-0 items-center justify-center rounded-lg border border-white/10 bg-white/5"
                        >
                            <PenTool class="size-4 text-pink-300" />
                        </span>
                        Studio kreator lengkap untuk menerbitkan karyamu
                    </li>
                    <li class="flex items-center gap-3">
                        <span
                            class="flex size-8 shrink-0 items-center justify-center rounded-lg border border-white/10 bg-white/5"
                        >
                            <Users class="size-4 text-cyan-300" />
                        </span>
                        Komunitas yang hidup, dari pembaca sampai kreator
                    </li>
                </ul>

                <div
                    class="mt-auto flex items-center justify-between text-xs text-white/40"
                >
                    <span>© {{ new Date().getFullYear() }} {{ name }}</span>
                    <Link
                        :href="home()"
                        class="inline-flex items-center gap-1 transition hover:text-white"
                    >
                        <ArrowLeft class="size-3" />
                        Kembali ke beranda
                    </Link>
                </div>
            </div>
        </aside>

        <main class="relative flex min-h-svh flex-col">
            <div
                class="pointer-events-none absolute inset-x-0 top-0 h-64 bg-gradient-to-b from-violet-500/10 via-fuchsia-500/5 to-transparent lg:hidden"
            />

            <div
                class="relative flex items-center justify-between px-5 py-5 sm:px-8 lg:hidden"
            >
                <Link
                    :href="home()"
                    class="flex items-center gap-2"
                    aria-label="KomikKita"
                >
                    <span
                        class="flex size-9 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-pink-500 text-white shadow-lg shadow-violet-500/25"
                    >
                        <BookOpen class="size-5" />
                    </span>
                    <span class="text-base font-black tracking-tight">
                        Komik<span class="text-gradient">Kita</span>
                    </span>
                </Link>
                <Link
                    :href="home()"
                    class="inline-flex items-center gap-1 text-xs font-medium text-muted-foreground transition hover:text-primary"
                >
                    <ArrowLeft class="size-3.5" />
                    Beranda
                </Link>
            </div>

            <div
                class="relative flex flex-1 items-center justify-center px-5 py-8 sm:px-8 lg:px-10 lg:py-16"
            >
                <div class="w-full max-w-md">
                    <div class="mb-7 space-y-2">
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-primary/20 bg-primary/8 px-2.5 py-1 text-[10px] font-bold tracking-[0.16em] text-primary uppercase"
                        >
                            {{ name }}
                        </span>
                        <h1
                            v-if="title"
                            class="text-3xl font-black tracking-tight sm:text-[2rem]"
                        >
                            {{ title }}
                        </h1>
                        <p
                            v-if="description"
                            class="text-sm leading-relaxed text-muted-foreground"
                        >
                            {{ description }}
                        </p>
                    </div>

                    <div
                        class="rounded-3xl border border-border/70 bg-card/80 p-6 shadow-[0_24px_80px_-32px_rgba(139,92,246,0.45)] backdrop-blur-sm sm:p-8"
                    >
                        <slot />
                    </div>

                    <div
                        class="mt-6 flex items-center justify-between gap-4 text-xs text-muted-foreground"
                    >
                        <p class="leading-relaxed">
                            Dengan melanjutkan, kamu menyetujui ketentuan
                            komunitas {{ name }}.
                        </p>
                        <button
                            type="button"
                            class="inline-flex size-9 shrink-0 items-center justify-center rounded-full border border-border bg-card text-muted-foreground transition hover:border-primary/40 hover:text-primary"
                            :aria-label="
                                resolvedAppearance === 'dark'
                                    ? 'Aktifkan mode terang'
                                    : 'Aktifkan mode gelap'
                            "
                            @click="toggleAppearance"
                        >
                            <Sun
                                v-if="resolvedAppearance === 'dark'"
                                class="size-4"
                            />
                            <Moon v-else class="size-4" />
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>
