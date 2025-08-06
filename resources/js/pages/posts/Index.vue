<script setup lang="ts">
import { Link, Head } from '@inertiajs/vue3'
import { type BreadcrumbItem } from '@/types';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';

interface ScheduledPost {
  id: number;
  social_account_id: number;
  status: string;
  sent_at: string | null;
  error_message: string | null;
  // Assuming you want to include the social account data in the view:
  socialAccount?: {
    id: number;
    provider: string;
  }
}

interface Post {
  id: number;
  content: string;
  media_path: string | null;
  scheduled_at: string | null;
  created_at: string;
  scheduledPosts?: ScheduledPost[];
}

const props = defineProps<{
  posts: Post[]
}>()

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Posts',
        href: '/posts',
    }
];

</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
  <div class="container mx-auto p-6">
    <Head title="My Posts" />

    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold">My Posts</h1>
      <!-- <Button :href="route('posts.create')">Create Post</Button> -->
      <Link
          :href="route('posts.create')"
          method="get"
          as="button">Create Post</Link>
    </div>

    <div v-if="posts.length > 0">
      <div
        v-for="post in posts"
        :key="post.id"
        class="border rounded p-4 mb-4 shadow-sm"
      >
        <div class="mb-2">
          <strong>Posted on:</strong> {{ new Date(post.created_at).toLocaleString() }}
        </div>
        <div class="mb-4">
          <p class="text-lg">{{ post.content }}</p>
        </div>

        <!-- Display media if available -->
        <div v-if="post.media_path" class="mb-4">
          <img :src="`/storage/${post.media_path}`" alt="Post media" class="max-w-xs rounded" />
        </div>

        <div class="mb-2">
          <strong>Scheduled At:</strong>
          <span v-if="post.scheduled_at">{{ new Date(post.scheduled_at).toLocaleString() }}</span>
          <span v-else>Not Scheduled</span>
        </div>

        <!-- Scheduled Posts details -->
        <div v-if="post.scheduledPosts && post.scheduledPosts.length" class="mt-4">
          <h3 class="font-semibold mb-2">Scheduled on Platforms:</h3>
          <ul>
            <li v-for="scheduled in post.scheduledPosts" :key="scheduled.id" class="mb-1">
              <span class="capitalize font-medium">
                {{ scheduled.socialAccount ? scheduled.socialAccount.provider : 'Unknown Platform' }}
              </span>
              - Status: <span class="italic">{{ scheduled.status }}</span>
              <span v-if="scheduled.sent_at"> (Sent at: {{ new Date(scheduled.sent_at).toLocaleString() }})</span>
              <span v-if="scheduled.error_message" class="text-red-500">
                (Error: {{ scheduled.error_message }})
              </span>
            </li>
          </ul>
        </div>

      </div>
    </div>
    <div v-else>
      <p>You don't have any posts yet. <Link href="/posts/create" class="text-blue-600">Create one now!</Link></p>
    </div>
  </div>
    </AppLayout>
</template>

<style scoped>
.container {
  max-width: 800px;
}
</style>
