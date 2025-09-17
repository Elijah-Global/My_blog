<template>
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mt-5 mb-4">
      <h2 class="mb-0">Latest Posts</h2>
    </div>

    <!-- Categories Filter -->
    <div class="mb-4">
      <div class="row align-items-center">
        <div class="col-md-6">
          <label for="categoryFilter" class="form-label fw-bold">Filter by Category:</label>
          <select 
            id="categoryFilter" 
            class="form-select" 
            v-model="selectedCategory"
            @change="filterPosts"
          >
            <option value="">All Categories</option>
            <option 
              v-for="category in categories" 
              :key="category.id" 
              :value="category.id"
            >
              {{ category.name }}
            </option>
          </select>
        </div>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="text-center py-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>

    <!-- Posts Grid -->
    <div v-else-if="posts.length > 0" class="row">
      <div 
        v-for="post in posts" 
        :key="post.id" 
        class="col-md-6 col-lg-4 mb-4"
      >
        <PostCard :post="post" />
      </div>
    </div>

    <!-- No Posts State -->
    <div v-else class="text-center py-5">
      <div class="mb-4">
        <i class="bi bi-journal-x" style="font-size: 4rem; color: #ccc;"></i>
      </div>
      <h5 class="text-muted mb-3">No posts found</h5>
      <p class="text-muted mb-4">
        {{ selectedCategory ? 'No posts in this category yet.' : 'No posts available at the moment.' }}
      </p>
    </div>
  </div>
</template>

<script>
import { getCategories } from '../services/category';
import { getPosts } from '../services/posts';
import PostCard from '../components/PostCard.vue';

export default {
  name: 'Home',
  components: {
    PostCard,
  },
  data() {
    return {
      posts: [],
      categories: [],
      selectedCategory: '',
      loading: false,
    };
  },
  async created() {
    await this.fetchCategories();
    await this.fetchPosts();
  },
  methods: {
    async fetchCategories() {
      try {
        this.categories = await getCategories();
      } catch (error) {
        console.error('Error fetching categories:', error);
      }
    },
    async fetchPosts() {
      this.loading = true;
      try {
        const params = {};
        if (this.selectedCategory) {
          params.category_id = this.selectedCategory;
        }
        
        const posts = await getPosts(params);
        this.posts = Array.isArray(posts) ? posts : [];
      } catch (error) {
        console.error('Error fetching posts:', error);
        this.posts = [];
      } finally {
        this.loading = false;
      }
    },
    async filterPosts() {
      await this.fetchPosts();
    },
  },
};
</script>

<style scoped>
@media (max-width: 768px) {
  .d-flex.justify-content-between {
    flex-direction: column;
    align-items: stretch !important;
  }
}
</style>

