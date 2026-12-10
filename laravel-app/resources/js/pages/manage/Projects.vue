<script setup lang="ts">
import { computed, ref } from 'vue';
import { FormKit } from '@formkit/vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';

type Project = {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
    image: string | null;
};

const props = defineProps<{ projects: Project[] }>();
const editingId = ref<number | null>(null);
const successMessage = ref('');
const imageInput = ref<HTMLInputElement | null>(null);
const imagePreview = ref<string | null>(null);
const isEditing = computed(() => editingId.value !== null);
const editingProject = computed(() => props.projects.find((project) => project.id === editingId.value) ?? null);
const projectTitle = computed({ get: () => form.title, set: (value: string) => { form.title = value; } });
const projectCategory = computed({ get: () => form.category, set: (value: string) => { form.category = value; } });
const projectUrl = computed({ get: () => form.project_url, set: (value: string) => { form.project_url = value; } });
const projectDescription = computed({ get: () => form.description, set: (value: string) => { form.description = value; } });
const formErrors = computed(() => Object.entries(form.errors).map(([field, message]) => ({ field, message })));
const isProcessing = computed(() => form.processing);
const breadcrumbs: BreadcrumbItem[] = [{ title: 'Manage Projects', href: '/manage/projects' }];
const form = useForm({ title: '', description: '', category: '', project_url: '', image: null as File | null });

function projectImageUrl(image: string | null): string | null {
    if (!image) return null;
    return image.startsWith('projects/') ? `/storage/${image}` : `/${image}`;
}

function chooseImage(event: Event): void {
    const file = (event.target as HTMLInputElement).files?.[0] ?? null;
    if (imagePreview.value) window.URL.revokeObjectURL(imagePreview.value);
    form.image = file;
    imagePreview.value = file ? window.URL.createObjectURL(file) : null;
}

function resetForm(): void {
    editingId.value = null;
    form.reset();
    form.clearErrors();
    if (imagePreview.value) window.URL.revokeObjectURL(imagePreview.value);
    imagePreview.value = null;
    if (imageInput.value) imageInput.value.value = '';
}

function editProject(project: Project): void {
    editingId.value = project.id;
    form.title = project.title;
    form.description = project.description;
    form.category = project.category;
    form.project_url = project.project_url ?? '';
    form.image = null;
    if (imagePreview.value) window.URL.revokeObjectURL(imagePreview.value);
    imagePreview.value = null;
    form.clearErrors();
    successMessage.value = '';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function saveProject(): void {
    successMessage.value = '';
    const onSuccess = (): void => {
        successMessage.value = isEditing.value ? 'Project updated.' : 'Project added.';
        resetForm();
    };

    const endpoint = editingId.value !== null ? `/manage/projects/${editingId.value}` : '/manage/projects';
    form.transform((data) => editingId.value !== null ? { ...data, _method: 'put' } : data)
        .post(endpoint, { preserveScroll: true, onSuccess });
}

function deleteProject(project: Project): void {
    if (window.confirm(`Delete “${project.title}” from your portfolio?`)) {
        router.delete(`/manage/projects/${project.id}`, {
            preserveScroll: true,
            onSuccess: () => { successMessage.value = 'Project deleted.'; },
        });
    }
}
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head title="Manage Projects" />
        <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4 md:p-6">
            <Heading title="Manage projects" description="Add, edit, or remove the work shown on your public portfolio." />
            <p v-if="successMessage" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ successMessage }}</p>

            <section class="rounded-xl border border-sidebar-border/70 bg-card p-5 shadow-sm dark:border-sidebar-border">
                <h2 class="mb-1 text-lg font-semibold">{{ isEditing ? 'Edit project' : 'Add a project' }}</h2>
                <p class="mb-5 text-sm text-muted-foreground">Changes are saved to your database and appear on the public page.</p>
                <FormKit type="form" :actions="false" @submit="saveProject">
                    <div class="grid gap-4 md:grid-cols-2">
                        <FormKit v-model="projectTitle" name="title" label="Project title" placeholder="e.g. BCWD Online Portal" validation="required|length:1,120" :validation-messages="{ required: 'Please enter a project title.' }" />
                        <FormKit v-model="projectCategory" name="category" label="Category" placeholder="e.g. UI/UX Design" validation="required|length:1,80" :validation-messages="{ required: 'Please enter a category.' }" />
                        <FormKit v-model="projectUrl" name="project_url" label="Project link (optional)" placeholder="https://example.com" validation="?url" />
                        <div class="md:col-span-2"><label for="project-image" class="mb-1.5 block text-sm font-medium">Project photo (optional)</label><input id="project-image" ref="imageInput" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-input bg-background px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-muted file:px-3 file:py-1.5 file:text-sm file:font-medium" @change="chooseImage"><p class="mt-1 text-xs text-muted-foreground">JPG, PNG, or WebP, up to 5 MB. {{ isEditing ? 'Choose a new photo to replace the current one.' : '' }}</p><img v-if="isEditing && !imagePreview && projectImageUrl(editingProject?.image ?? null)" :src="projectImageUrl(editingProject?.image ?? null) ?? ''" alt="Current project photo" class="mt-3 h-24 w-24 rounded-lg object-cover"><img v-else-if="imagePreview" :src="imagePreview" alt="Selected project photo preview" class="mt-3 h-24 w-24 rounded-lg object-cover"></div>
                        <div class="md:col-span-2"><FormKit v-model="projectDescription" name="description" type="textarea" label="Description" placeholder="What did you create?" :rows="4" validation="required|length:1,2000" :validation-messages="{ required: 'Please add a short description.' }" /></div>
                    </div>
                    <div v-if="formErrors.length" class="mt-3 space-y-1 text-sm text-destructive" role="alert"><p v-for="error in formErrors" :key="error.field">{{ error.message }}</p></div>
                    <div class="mt-5 flex flex-wrap gap-3"><button type="submit" class="rounded-lg bg-primary px-5 py-2.5 text-sm font-semibold text-primary-foreground shadow-sm transition hover:opacity-90 disabled:opacity-60" :disabled="isProcessing">{{ isProcessing ? 'Saving…' : (isEditing ? 'Save changes' : 'Add project') }}</button><button v-if="isEditing" type="button" class="rounded-lg border border-input px-5 py-2.5 text-sm font-medium transition hover:bg-muted" @click="resetForm">Cancel edit</button></div>
                </FormKit>
            </section>

            <section class="space-y-4">
                <div><h2 class="text-lg font-semibold">Saved projects</h2><p class="text-sm text-muted-foreground">{{ props.projects.length }} {{ props.projects.length === 1 ? 'project' : 'projects' }} on your public page</p></div>
                <div v-if="props.projects.length" class="grid gap-4 lg:grid-cols-2">
                    <article v-for="project in props.projects" :key="project.id" class="flex gap-4 rounded-xl border border-sidebar-border/70 bg-card p-4 shadow-sm dark:border-sidebar-border">
                        <img v-if="projectImageUrl(project.image)" :src="projectImageUrl(project.image) ?? ''" alt="" class="h-24 w-24 shrink-0 rounded-lg object-cover">
                        <div class="min-w-0 flex-1"><p class="text-xs font-semibold uppercase tracking-wide text-primary">{{ project.category }}</p><h3 class="mt-1 truncate font-semibold">{{ project.title }}</h3><p class="mt-1 line-clamp-2 text-sm text-muted-foreground">{{ project.description }}</p><p v-if="project.project_url" class="mt-2 truncate text-xs text-muted-foreground">{{ project.project_url }}</p><div class="mt-4 flex gap-2"><button type="button" class="rounded-md border border-input px-3 py-1.5 text-sm font-medium hover:bg-muted" @click="editProject(project)">Edit</button><button type="button" class="rounded-md border border-destructive/30 px-3 py-1.5 text-sm font-medium text-destructive hover:bg-destructive/5" @click="deleteProject(project)">Delete</button></div></div>
                    </article>
                </div>
                <p v-else class="rounded-xl border border-dashed border-input p-8 text-center text-sm text-muted-foreground">No projects yet. Add your first project above.</p>
            </section>
        </div>
    </AppLayout>
</template>
