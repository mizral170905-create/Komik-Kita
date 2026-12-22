<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    Bell,
    BookMarked,
    BookOpen,
    Compass,
    LayoutDashboard,
    LogOut,
    Menu,
    MessageSquare,
    PenTool,
    Search,
    Settings,
    Shield,
    UserRound,
    X,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import { Toaster } from '@/components/ui/sonner';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import UserAvatar from '@/components/UserAvatar.vue';
import { logout } from '@/routes';

const page = usePage();
const user = computed(() => page.props.auth.user);
const unread = computed(() => page.props.unreadNotifications ?? 0);
const search = ref('');
const mobileOpen = ref(false);

const navigation = [
    { title: 'Komik', href: '/comics', icon: BookOpen },
    { title: 'Komunitas', href: '/community', icon: MessageSquare },
    { title: 'Kreator', href: '/creators', icon: PenTool },
];

function submitSearch(): void {
    router.get('/comics', search.value ? { search: search.value } : {});
    mobileOpen.value = false;
}

function handleLogout(): void {
    router.flushAll();
}
</script>

<template>
    <div class="flex min-h-dvh flex-col bg-background">
        <header
            class="sticky top-0 z-40 border-b border-border/60 bg-background/80 backdrop-blur-xl"
        >
            <div
                class="mx-auto flex h-16 w-full max-w-7xl items-center gap-3 px-4 sm:gap-6 lg:px-8"
            >
                <Link
                    href="/"
                    class="flex shrink-0 items-center gap-2"
                    aria-label="KomikKita"
                >
                    <span
                        class="flex size-9 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-pink-500 text-white shadow-lg shadow-violet-500/25"
                    >
                        <BookOpen class="size-5" />
                    </span>
                    <span class="hidden flex-col leading-none sm:flex">
                        <span class="text-lg font-black tracking-tight">
                            Komik<span class="text-gradient">Kita</span>
                        </span>
                        <span class="text-[10px] text-muted-foreground"
                            >Baca, Berkarya, Berbagi</span
                        >
                    </span>
                </Link>

                <nav class="hidden items-center gap-1 md:flex">
                    <Link
                        v-for="item in navigation"
                        :key="item.href"
                        :href="item.href"
                        class="rounded-lg px-3 py-2 text-sm font-medium text-muted-foreground transition hover:bg-primary/5 hover:text-primary"
                        :class="{
                            'bg-primary/10 text-primary': page.url.startsWith(
                                item.href,
                            ),
                        }"
                    >
                        {{ item.title }}
                    </Link>
                </nav>

                <form
                    class="ml-auto hidden max-w-xs flex-1 items-center lg:flex"
                    @submit.prevent="submitSearch"
                >
                    <div class="relative w-full">
                        <Search
                            class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                        />
                        <input
                            v-model="search"
                            type="search"
                            placeholder="Cari komik atau kreator..."
                            class="h-9 w-full rounded-full border border-border bg-muted/50 pr-3 pl-9 text-sm outline-none transition focus:border-primary/50 focus:bg-background focus:ring-3 focus:ring-primary/15"
                        />
                    </div>
                </form>

                <div class="ml-auto flex items-center gap-1 lg:ml-0">
                    <template v-if="user">
                        <Link
                            href="/notifications"
                            class="relative inline-flex size-9 items-center justify-center rounded-full text-muted-foreground transition hover:bg-primary/10 hover:text-primary"
                            aria-label="Notifikasi"
                        >
                            <Bell class="size-5" />
                            <span
                                v-if="unread > 0"
                                class="absolute top-1 right-1 flex size-4 items-center justify-center rounded-full bg-pink-500 text-[9px] font-bold text-white"
                            >
                                {{ unread > 9 ? '9+' : unread }}
                            </span>
                        </Link>

                        <DropdownMenu>
                            <DropdownMenuTrigger
                                class="inline-flex items-center gap-2 rounded-full border border-border bg-card px-1.5 py-1 transition hover:border-primary/40"
                            >
                                <UserAvatar
                                    :name="user.name"
                                    :src="user.avatar_url ?? user.avatar"
                                    size="sm"
                                />
                                <span
                                    class="hidden max-w-24 truncate text-sm font-medium sm:block"
                                    >{{ user.name }}</span
                                >
                            </DropdownMenuTrigger>
                            <DropdownMenuContent align="end" class="w-60">
                                <DropdownMenuLabel class="font-normal">
                                    <p class="text-sm font-semibold">
                                        {{ user.name }}
                                    </p>
                                    <p class="text-xs text-muted-foreground">
                                        @{{ user.username }} ·
                                        {{
                                            user.role === 'admin'
                                                ? 'Admin'
                                                : user.role === 'creator'
                                                  ? 'Kreator'
                                                  : 'Pembaca'
                                        }}
                                    </p>
                                </DropdownMenuLabel>
                                <DropdownMenuSeparator />
                                <DropdownMenuItem as-child>
                                    <Link
                                        href="/dashboard"
                                        class="flex w-full items-center gap-2"
                                    >
                                        <LayoutDashboard class="size-4" />
                                        Dashboard
                                    </Link>
                                </DropdownMenuItem>
                                <DropdownMenuItem as-child>
                                    <Link
                                        href="/library"
                                        class="flex w-full items-center gap-2"
                                    >
                                        <BookMarked class="size-4" />
                                        Library saya
                                    </Link>
                                </DropdownMenuItem>
                                <DropdownMenuItem as-child>
                                    <Link
                                        :href="`/profile/${user.username}`"
                                        class="flex w-full items-center gap-2"
                                    >
                                        <UserRound class="size-4" />
                                        Profil publik
                                    </Link>
                                </DropdownMenuItem>
                                <DropdownMenuItem
                                    v-if="
                                        user.role === 'creator' ||
                                        user.role === 'admin'
                                    "
                                    as-child
                                >
                                    <Link
                                        href="/creator/dashboard"
                                        class="flex w-full items-center gap-2"
                                    >
                                        <PenTool class="size-4" />
                                        Studio kreator
                                    </Link>
                                </DropdownMenuItem>
                                <DropdownMenuItem
                                    v-if="user.role === 'admin'"
                                    as-child
                                >
                                    <Link
                                        href="/admin/dashboard"
                                        class="flex w-full items-center gap-2"
                                    >
                                        <Shield class="size-4" />
                                        Panel admin
                                    </Link>
                                </DropdownMenuItem>
                                <DropdownMenuSeparator />
                                <DropdownMenuItem as-child>
                                    <Link
                                        href="/settings/profile"
                                        class="flex w-full items-center gap-2"
                                    >
                                        <Settings class="size-4" />
                                        Pengaturan
                                    </Link>
                                </DropdownMenuItem>
                                <DropdownMenuItem as-child>
                                    <Link
                                        :href="logout()"
                                        as="button"
                                        class="flex w-full items-center gap-2 text-destructive"
                                        @click="handleLogout"
                                        data-test="logout-button"
                                    >
                                        <LogOut class="size-4" />
                                        Keluar
                                    </Link>
                                </DropdownMenuItem>
                            </DropdownMenuContent>
                        </DropdownMenu>
                    </template>

                    <template v-else>
                        <Link
                            href="/login"
                            class="hidden rounded-full px-4 py-2 text-sm font-medium text-muted-foreground transition hover:text-primary sm:block"
                            >Masuk</Link
                        >
                        <Link
                            href="/register"
                            class="rounded-full bg-gradient-to-r from-violet-600 to-pink-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-violet-600/25 transition hover:opacity-90"
                            >Daftar</Link
                        >
                    </template>

                    <button
                        type="button"
                        class="inline-flex size-9 items-center justify-center rounded-full text-muted-foreground hover:bg-primary/10 md:hidden"
                        aria-label="Buka menu"
                        @click="mobileOpen = !mobileOpen"
                    >
                        <X v-if="mobileOpen" class="size-5" />
                        <Menu v-else class="size-5" />
                    </button>
                </div>
            </div>

            <div
                v-if="mobileOpen"
                class="border-t border-border/60 px-4 py-4 md:hidden"
            >
                <form class="mb-3" @submit.prevent="submitSearch">
                    <div class="relative">
                        <Search
                            class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                        />
                        <input
                            v-model="search"
                            type="search"
                            placeholder="Cari komik..."
                            class="h-10 w-full rounded-full border border-border bg-muted/50 pr-3 pl-9 text-sm outline-none"
                        />
                    </div>
                </form>
                <nav class="grid gap-1">
                    <Link
                        v-for="item in navigation"
                        :key="item.href"
                        :href="item.href"
                        class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-primary/10"
                        @click="mobileOpen = false"
                    >
                        <component :is="item.icon" class="size-4" />
                        {{ item.title }}
                    </Link>
                    <Link
                        v-if="user"
                        href="/dashboard"
                        class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-primary/10"
                        @click="mobileOpen = false"
                    >
                        <Compass class="size-4" />
                        Dashboard
                    </Link>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            <slot />
        </main>

        <footer class="mt-16 border-t border-border/60 bg-muted/30">
            <div
                class="mx-auto grid w-full max-w-7xl gap-8 px-4 py-10 sm:grid-cols-2 lg:grid-cols-4 lg:px-8"
            >
                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <span
                            class="flex size-8 items-center justify-center rounded-lg bg-gradient-to-br from-violet-500 to-pink-500 text-white"
                        >
                            <BookOpen class="size-4" />
                        </span>
                        <span class="text-base font-black"
                            >Komik<span class="text-gradient">Kita</span></span
                        >
                    </div>
                    <p class="text-sm text-muted-foreground">
                        Baca, Berkarya, dan Berbagi Cerita. Rumah bagi komik
                        lokal Indonesia.
                    </p>
                </div>
                <div>
                    <h4 class="mb-3 text-sm font-semibold">Jelajahi</h4>
                    <ul class="space-y-2 text-sm text-muted-foreground">
                        <li>
                            <Link href="/comics" class="hover:text-primary"
                                >Katalog komik</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/comics?sort=latest"
                                class="hover:text-primary"
                                >Update terbaru</Link
                            >
                        </li>
                        <li>
                            <Link href="/creators" class="hover:text-primary"
                                >Kreator</Link
                            >
                        </li>
                    </ul>
                </div>
                <div>
                    <h4 class="mb-3 text-sm font-semibold">Komunitas</h4>
                    <ul class="space-y-2 text-sm text-muted-foreground">
                        <li>
                            <Link href="/community" class="hover:text-primary"
                                >Forum diskusi</Link
                            >
                        </li>
                        <li>
                            <Link href="/register" class="hover:text-primary"
                                >Jadi kreator</Link
                            >
                        </li>
                    </ul>
                </div>
                <div>
                    <h4 class="mb-3 text-sm font-semibold">Akun</h4>
                    <ul class="space-y-2 text-sm text-muted-foreground">
                        <li>
                            <Link href="/dashboard" class="hover:text-primary"
                                >Dashboard</Link
                            >
                        </li>
                        <li>
                            <Link href="/library" class="hover:text-primary"
                                >Library</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/settings/profile"
                                class="hover:text-primary"
                                >Pengaturan</Link
                            >
                        </li>
                    </ul>
                </div>
            </div>
            <div
                class="border-t border-border/60 py-4 text-center text-xs text-muted-foreground"
            >
                © {{ new Date().getFullYear() }} KomikKita. Dibuat untuk
                komunitas komik Indonesia.
            </div>
        </footer>

        <Toaster />
    </div>
</template>
