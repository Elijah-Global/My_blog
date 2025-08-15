<template>
  <div class="container py-5">
    <div class="row">
      <div class="col-md-4">
        <div class="card shadow-sm mb-4">
          <div class="card-body text-center">
            <h4>{{ user.name }}</h4>
            <p class="text-muted">{{ user.email }}</p>
            <p v-if="user.bio">{{ user.bio }}</p>

            <router-link to="/edit-profile" class="btn btn-sm btn-outline-primary">
              Edit Profile
            </router-link>
          </div>
        </div>
      </div>

      <div class="col-md-8">
        <h5>Your Posts</h5>
        <div v-if="posts.length">
          <div class="row g-3">
            <div class="col-md-6" v-for="post in posts" :key="post.id">
              <PostCard :post="post" />
            </div>
          </div>
        </div>
        <div v-else class="text-muted mt-3">
          You haven't written any posts yet.
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api from '../services/api';
import { useAuthStore } from '../store/auth';
import PostCard from '../components/PostCard.vue';

export default {
  name: 'Profile',
  components: { PostCard },

  data() {
    return {
      user: {},
      posts: [],
    };
  },

  async created() {
    const auth = useAuthStore();

    try {
      this.user = auth.user;

      const response = await api.get(`/users/${this.user.id}/posts`);
      this.posts = response.data;
    } catch (err) {
      console.error('Failed to fetch profile data:', err);
    }
  },
};
</script>
