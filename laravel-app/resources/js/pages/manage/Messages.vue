<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';

type ContactMessage = {
    id: number;
    name: string;
    email: string;
    message: string;
    read_at: string | null;
    created_at: string;
};

const props = defineProps<{ messages: ContactMessage[] }>();
const successMessage = ref('');
const breadcrumbs: BreadcrumbItem[] = [{ title: 'Contact Inbox', href: '/manage/messages' }];
const unreadCount = computed(() => props.messages.filter((message) => message.read_at === null).length);

function markAsRead(message: ContactMessage): void {
    router.patch(`/manage/messages/${message.id}/read`, {}, {
        preserveScroll: true,
        onSuccess: () => { successMessage.value = 'Message marked as read.'; },
    });
}
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head title="Contact Inbox" />
        <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4 md:p-6">
            <Heading title="Contact inbox" description="Messages sent from your public portfolio contact form." />
            <p v-if="successMessage" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ successMessage }}</p>
            <p class="text-sm text-muted-foreground">{{ unreadCount }} unread {{ unreadCount === 1 ? 'message' : 'messages' }} · {{ props.messages.length }} total</p>
            <section v-if="props.messages.length" class="space-y-4" aria-label="Contact messages">
                <article v-for="message in props.messages" :key="message.id" class="rounded-xl border border-sidebar-border/70 bg-card p-5 shadow-sm dark:border-sidebar-border">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2"><h2 class="text-base font-semibold">{{ message.name }}</h2><span v-if="!message.read_at" class="rounded-full bg-primary/10 px-2.5 py-0.5 text-xs font-medium text-primary">Unread</span><span v-else class="rounded-full bg-muted px-2.5 py-0.5 text-xs text-muted-foreground">Read</span></div>
                            <a :href="`mailto:${message.email}`" class="mt-1 block break-all text-sm text-primary hover:underline">{{ message.email }}</a>
                            <time class="mt-1 block text-xs text-muted-foreground" :datetime="message.created_at">{{ new Date(message.created_at).toLocaleString() }}</time>
                        </div>
                        <button v-if="!message.read_at" type="button" class="rounded-lg border border-input px-3 py-2 text-sm font-medium transition hover:bg-muted" @click="markAsRead(message)">Mark as read</button>
                    </div>
                    <p class="mt-4 whitespace-pre-wrap break-words text-sm leading-6">{{ message.message }}</p>
                </article>
            </section>
            <p v-else class="rounded-xl border border-dashed border-input p-10 text-center text-sm text-muted-foreground">No messages yet. Messages from your public contact form will appear here.</p>
        </div>
    </AppLayout>
</template>
