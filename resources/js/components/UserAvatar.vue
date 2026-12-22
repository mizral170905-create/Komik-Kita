<script setup lang="ts">
import { computed } from 'vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';

const props = withDefaults(
    defineProps<{
        name: string;
        src?: string | null;
        size?: 'xs' | 'sm' | 'md' | 'lg' | 'xl';
        class?: string;
    }>(),
    { size: 'md' },
);

const sizes = {
    xs: 'size-6 text-[10px]',
    sm: 'size-8 text-xs',
    md: 'size-10 text-sm',
    lg: 'size-14 text-lg',
    xl: 'size-20 text-2xl',
};

const initials = computed(() =>
    props.name
        .split(' ')
        .map((part) => part.charAt(0))
        .slice(0, 2)
        .join('')
        .toUpperCase(),
);
</script>

<template>
    <Avatar :class="[sizes[size], 'border border-primary/15', $props.class]">
        <AvatarImage v-if="src" :src="src" :alt="name" />
        <AvatarFallback
            class="bg-gradient-to-br from-violet-500/20 to-pink-500/20 font-bold text-primary"
        >
            {{ initials }}
        </AvatarFallback>
    </Avatar>
</template>
