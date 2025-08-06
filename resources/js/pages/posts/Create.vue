<script setup lang="ts">
import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { type BreadcrumbItem } from '@/types';
import AppLayout from '@/layouts/AppLayout.vue';

defineProps<{ socialAccounts: Array<any> }>()

const form = useForm({
  content: '',
  media_path: null,
  scheduled_at: '',
  platforms: []
})

function submit() {
  form.post('/posts')
}
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Posts',
        href: '/posts',
    },
    {
        title: 'Create',
        href: '/posts/create',
    }
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
    <div class="max-w-2xl mx-auto mt-10">
        <h1 class="text-xl font-bold mb-6">Create & Schedule Post</h1>

        <form @submit.prevent="submit" class="space-y-4">

        <textarea v-model="form.content" class="w-full p-2 border rounded" rows="5" placeholder="What's on your mind?" />

        <input type="file" @change="e => form.media_path = e.target.files[0]" />

        <input type="datetime-local" v-model="form.scheduled_at" class="w-full border p-2 rounded" />

        <div>
            <p class="font-medium mb-1">Choose Platforms:</p>
            <div v-for="account in socialAccounts" :key="account.id" class="flex items-center mb-2">
            <input type="checkbox" :value="account.id" v-model="form.platforms" />
            <span class="ml-2 capitalize">{{ account.provider }}</span>
            </div>
        </div>

        <button type="submit" :disabled="form.processing" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            {{ form.processing ? 'Submitting...' : 'Schedule Post' }}
        </button>

        </form>
    </div>
    </AppLayout>
</template>
