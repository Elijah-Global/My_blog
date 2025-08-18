<template>
  <div class="landing-page">


    <!-- Hero Section -->
    <section class="hero bg-primary text-white py-5">
      <div class="container">
        <div class="row align-items-center min-vh-75">
          <div class="col-lg-6">
            <h1 class="display-4 fw-bold mb-4">Share Your Story with the World</h1>
            <p class="lead mb-4">
              Join thousands of writers and creators who share their thoughts, ideas, and experiences with a global audience.
            </p>
            <router-link to="/register" class="btn btn-warning btn-lg px-4 py-2">Get Started</router-link>
          </div>
          <div class="col-lg-6 text-center">
            <div class="display-1">📝</div>
          </div>
        </div>
      </div>
    </section>


    

    <!-- Features Section -->
    <section class="features py-5 bg-light">
      <div class="container">
        <h2 class="text-center mb-5">Why Choose BlogSpace?</h2>
        <div class="row g-4">
          <div class="col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm border-0">
              <div class="card-body text-center p-4">
                <div class="display-4 mb-3">✨</div>
                <h5 class="card-title">Easy Writing</h5>
                <p class="card-text text-muted">Intuitive editor with markdown support and real-time preview</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm border-0">
              <div class="card-body text-center p-4">
                <div class="display-4 mb-3">🌐</div>
                <h5 class="card-title">Global Reach</h5>
                <p class="card-text text-muted">Connect with readers from around the world</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm border-0">
              <div class="card-body text-center p-4">
                <div class="display-4 mb-3">💬</div>
                <h5 class="card-title">Engage Community</h5>
                <p class="card-text text-muted">Comments, likes, and discussions on every post</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm border-0">
              <div class="card-body text-center p-4">
                <div class="display-4 mb-3">📊</div>
                <h5 class="card-title">Analytics</h5>
                <p class="card-text text-muted">Track your post performance and audience engagement</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Recent Posts Section -->
    <section class="recent-posts py-5">
      <div class="container">
        <h2 class="text-center mb-5">Recent Posts</h2>
        <div v-if="loading" class="text-center">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
        </div>
        <div v-else-if="recentPosts.length === 0" class="text-center">
          <p class="text-muted">No posts available yet.</p>
        </div>
        <div v-else class="row g-4">
          <div 
            v-for="post in recentPosts" 
            :key="post.id" 
            class="col-md-6 col-lg-4"
          >
            <div class="card h-100 shadow-sm border-0">
              <img 
                v-if="post.image_url" 
                :src="post.image_url" 
                :alt="post.title"
                class="card-img-top"
                style="height: 200px; object-fit: cover;"
              >
              <div class="card-body">
                <h5 class="card-title">{{ post.title }}</h5>
                <p class="card-text text-muted small">
                  {{ post.body.substring(0, 100) }}...
                </p>
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <small class="text-muted">
                    {{ formatDate(post.created_at) }}
                  </small>
                  <!-- <router-link 
                    :to="`/posts/${post.id}`" 
                    class="btn btn-primary btn-sm"
                  >
                    Read More
                  </router-link> -->
                </div>
                <div class="d-flex justify-content-start gap-3">
                  <small class="text-muted d-flex align-items-center">
                    <i :class="['bi', post.is_liked ? 'bi-heart-fill text-danger' : 'bi-heart']" style="margin-right: 4px;"></i>
                    {{ post.likes_count || 0 }} likes
                  </small>
                  <small class="text-muted d-flex align-items-center">
                    <i class="bi bi-chat-dots" style="margin-right: 4px;"></i>
                    {{ post.comments_count || 0 }} comments
                  </small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
      <div class="container">
        <div class="row">
          <div class="col-md-4">
            <h5 class="mb-3">BlogSpace</h5>
            <p class="text-muted">Empowering writers to share their voice with the world.</p>
          </div>
          <div class="col-md-4">
            <h5 class="mb-3">Quick Links</h5>
            <ul class="list-unstyled">
              <li><router-link to="/Landing" class="text-muted text-decoration-none">Home</router-link></li>
              <li><router-link to="/login" class="text-muted text-decoration-none">Sign In</router-link></li>
              <li><router-link to="/register" class="text-muted text-decoration-none">Sign Up</router-link></li>
            </ul>
          </div>
          <div class="col-md-4">
            <h5 class="mb-3">Connect</h5>
            <p class="text-muted">© 2024 BlogSpace. All rights reserved.</p>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script>
import { getRecentPosts } from '@/services/posts';

export default {
  name: 'LandingPage',
  data() {
    return {
      recentPosts: [],
      loading: false,
    };
  },
  mounted() {
    this.fetchRecentPosts();
  },
  methods: {
    async fetchRecentPosts() {
      this.loading = true;
      try {
        const posts = await getRecentPosts();
        this.recentPosts = Array.isArray(posts) ? posts : [];
      } catch (error) {
        console.error('Error fetching recent posts:', error);
        this.recentPosts = [];
      } finally {
        this.loading = false;
      }
    },
    formatDate(dateString) {
      const date = new Date(dateString);
      return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
      });
    }
  }
}
</script>

<style scoped>
/* Minimal custom styles to complement Bootstrap */
.hero {
  min-height: 75vh;
  display: flex;
  align-items: center;
}

.landing-page {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}
.text-muted{
  color: #b4b4b4 !important;
}

/* Ensure footer stays at bottom */
footer {
  margin-top: auto;
}
</style>

