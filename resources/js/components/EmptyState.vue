<script setup lang="ts">
import { BookOpen } from '@lucide/vue';

withDefaults(
    defineProps<{
        title: string;
        description?: string;
    }>(),
    { description: '' },
);
</script>

<template>
    <div
        class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-border bg-muted/30 px-6 py-14 text-center"
    >
        <div
            class="mb-4 flex size-12 items-center justify-center rounded-2xl bg-primary/10 text-primary"
        >
            <slot name="icon">
                <BookOpen class="size-6" />
            </slot>
        </div>
        <h3 class="text-base font-semibold">{{ title }}</h3>
        <p v-if="description" class="mt-1 max-w-sm text-sm text-muted-foreground">
            {{ description }}
        </p>
        <div v-if="$slots.default" class="mt-4">
            <slot />
        </div>
    </div>
</template>
