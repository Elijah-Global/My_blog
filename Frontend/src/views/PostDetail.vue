<template>
  <div class="container py-5">
    <div v-if="loading" class="text-center">Loading...</div>

    <div v-else-if="post" class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow-sm">
          <div class="card-body">
            <h2 class="card-title">{{ post.title }}</h2>
            <p class="text-muted small">
              By {{ post.author?.name || 'Unknown' }} • {{ formattedDate }}
            </p>
            <p class="card-text" v-html="post.body"></p>

            <div v-if="post.tags?.length" class="mt-3">
              <strong>Tags:</strong>
              <span v-for="tag in post.tags" :key="tag" class="badge bg-secondary me-1">
                {{ tag }}
              </span>
            </div>
          </div>

          <div class="card-footer text-end">
            <router-link to="/blog" class="btn btn-outline-primary btn-sm">
              ← Back to Blog
            </router-link>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="text-danger text-center">Post not found.</div>
  </div>
</template>

<script>
import { getPost } from '../services/posts';

export default {
  name: 'PostDetails',

  data() {
    return {
      post: null,
      loading: true,
    };
  },

  computed: {
    formattedDate() {
      return this.post
        ? new Date(this.post.created_at).toLocaleDateString()
        : '';
    },
  },

  async created() {
    const postId = this.$route.params.id;

    try {
      this.post = await getPost(postId);
    } catch (error) {
      console.error('Error loading post:', error);
    } finally {
      this.loading = false;
    }
  },
};
</script>
