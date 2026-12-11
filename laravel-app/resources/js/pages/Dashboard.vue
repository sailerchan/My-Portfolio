<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';

type ProjectSummary = { id: number; title: string; category: string; created_at: string };
type MessageSummary = { id: number; name: string; email: string; message: string; read_at: string | null; created_at: string };

defineProps<{
    projectCount: number;
    unreadMessageCount: number;
    recentProjects: ProjectSummary[];
    recentMessages: MessageSummary[];
}>();

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Dashboard', href: '/dashboard' }];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head title="Dashboard" />
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <Heading title="Dashboard" description="A quick overview of your portfolio and recent messages." />

            <section class="grid gap-4 sm:grid-cols-2" aria-label="Portfolio summary">
                <article class="rounded-xl border border-sidebar-border/70 bg-card p-5 shadow-sm dark:border-sidebar-border">
                    <p class="text-sm text-muted-foreground">Portfolio projects</p>
                    <p class="mt-2 text-3xl font-semibold">{{ projectCount }}</p>
                    <Link href="/manage/projects" class="mt-4 inline-flex text-sm font-medium text-primary hover:underline">Manage projects <span aria-hidden="true">→</span></Link>
                </article>
                <article class="rounded-xl border border-sidebar-border/70 bg-card p-5 shadow-sm dark:border-sidebar-border">
                    <p class="text-sm text-muted-foreground">Unread contact messages</p>
                    <p class="mt-2 text-3xl font-semibold">{{ unreadMessageCount }}</p>
                    <Link href="/manage/messages" class="mt-4 inline-flex text-sm font-medium text-primary hover:underline">Open contact inbox <span aria-hidden="true">→</span></Link>
                </article>
            </section>

            <section class="grid gap-6 xl:grid-cols-2">
                <div class="rounded-xl border border-sidebar-border/70 bg-card p-5 shadow-sm dark:border-sidebar-border">
                    <div class="mb-4 flex items-center justify-between gap-3">
                        <div><h2 class="font-semibold">Recent projects</h2><p class="mt-1 text-sm text-muted-foreground">The latest work saved to your portfolio.</p></div>
                        <Link href="/manage/projects" class="text-sm font-medium text-primary hover:underline">View all</Link>
                    </div>
                    <ul v-if="recentProjects.length" class="divide-y divide-sidebar-border/70">
                        <li v-for="project in recentProjects" :key="project.id" class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                            <div class="min-w-0"><p class="truncate text-sm font-medium">{{ project.title }}</p><p class="mt-1 text-xs text-muted-foreground">{{ project.category }}</p></div>
                            <Link :href="`/manage/projects`" class="shrink-0 text-xs font-medium text-primary hover:underline">Manage</Link>
                        </li>
                    </ul>
                    <p v-else class="rounded-lg border border-dashed border-input p-5 text-center text-sm text-muted-foreground">No projects yet. Add your first project to get started.</p>
                </div>

                <div class="rounded-xl border border-sidebar-border/70 bg-card p-5 shadow-sm dark:border-sidebar-border">
                    <div class="mb-4 flex items-center justify-between gap-3">
                        <div><h2 class="font-semibold">Recent messages</h2><p class="mt-1 text-sm text-muted-foreground">Messages sent through your public contact form.</p></div>
                        <Link href="/manage/messages" class="text-sm font-medium text-primary hover:underline">View inbox</Link>
                    </div>
                    <ul v-if="recentMessages.length" class="divide-y divide-sidebar-border/70">
                        <li v-for="message in recentMessages" :key="message.id" class="flex items-start justify-between gap-3 py-3 first:pt-0 last:pb-0">
                            <div class="min-w-0"><p class="truncate text-sm font-medium">{{ message.name }} <span class="font-normal text-muted-foreground">· {{ message.email }}</span></p><p class="mt-1 line-clamp-2 text-xs text-muted-foreground">{{ message.message }}</p></div>
                            <span v-if="!message.read_at" class="shrink-0 rounded-full bg-primary/10 px-2 py-1 text-xs font-medium text-primary">Unread</span>
                        </li>
                    </ul>
                    <p v-else class="rounded-lg border border-dashed border-input p-5 text-center text-sm text-muted-foreground">No messages yet. New contact form messages will appear here.</p>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
