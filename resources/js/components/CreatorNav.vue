<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { LayoutDashboard, List, PlusCircle, Shield } from '@lucide/vue';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth.user);

const items = computed(() => [
    { title: 'Ringkasan', href: '/creator/dashboard', icon: LayoutDashboard },
    { title: 'Komik saya', href: '/creator/comics', icon: List },
    { title: 'Komik baru', href: '/creator/comics/create', icon: PlusCircle },
]);
</script>

<template>
    <div class="border-b border-border/60 bg-card/60">
        <div
            class="mx-auto flex w-full max-w-7xl flex-wrap items-center gap-2 px-4 py-3 sm:px-6 lg:px-8"
        >
            <span
                class="mr-2 inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-violet-600 to-pink-600 px-3 py-1 text-[10px] font-bold tracking-wider text-white uppercase"
            >
                Studio Kreator
            </span>
            <Link
                v-for="item in items"
                :key="item.href"
                :href="item.href"
                class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium transition"
                :class="
                    page.url === item.href
                        ? 'bg-primary/10 text-primary'
                        : 'text-muted-foreground hover:bg-primary/5 hover:text-primary'
                "
            >
                <component :is="item.icon" class="size-4" />
                {{ item.title }}
            </Link>
            <Link
                v-if="user.role === 'admin'"
                href="/admin/dashboard"
                class="ml-auto inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-muted-foreground transition hover:bg-primary/5 hover:text-primary"
            >
                <Shield class="size-4" />
                Panel admin
            </Link>
        </div>
    </div>
</template>
