<template>
  <div class="container py-5">
    <div class="row justify-content-center mt-5">
      <div class="col-md-8">
        <div class="card shadow-sm">
          <div class="card-header bg-success text-white">
            <h4 class="mb-0">Create New Post</h4>
          </div>
   
          <div class="card-body">
            <form @submit.prevent="submitPost">
              <div class="mb-3">
                <label>Title</label>
                <input v-model="form.title" type="text" class="form-control" required />
              </div>

              <div class="mb-3">
                <label>Body</label>
                <textarea v-model="form.body" class="form-control" rows="6" required></textarea>
              </div>

              <div class="mb-3">
                <label>Category</label>
                <select v-model="form.category_id" class="form-select">
                  <option disabled value="">Select Category</option>
                  <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                    {{ cat.name }}
                  </option>
                </select>
              </div>

              <div class="mb-3">
                <label>Tags (comma-separated)</label>
                <input v-model="form.tags" type="text" class="form-control" />
              </div>

              <div class="mb-3">
                <label>Image</label>
                <input type="file" @change="handleImageUpload" accept="image/*" class="form-control" />
              </div>

              <div class="text-danger mb-3" v-if="error">{{ error }}</div>
              <div class="text-success mb-3" v-if="success">{{ success }}</div>

              <div class="d-grid">
                <button type="submit" class="btn btn-success">Publish</button>
              </div>
            </form>

            <router-link to="/dashboard" class="btn btn-link mt-3">← Back to Dashboard</router-link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { createPost } from '../services/posts.js';
import { getCategories } from '../services/category.js';
import { useCustomToast } from '../utils/toast';

export default {
  name: 'CreatePost',

  setup() {
    const toast = useCustomToast();
    return { toast };
  },

  data() {
    return {
      form: {
        title: '',
        body: '',
        category_id: '',
        tags: '',
        image: null,
      },
      categories: [],
      error: '',
      success: '',
      loadingCategories: false,
    };
  },

  async created() {
    this.loadingCategories = true;
    try {
      this.categories = await getCategories();
      console.log('Categories loaded successfully:', this.categories);
    } catch (err) {
      console.error('Error loading categories:', err);
      this.error = 'Failed to load categories. Please try again.';
    } finally {
      this.loadingCategories = false;
    }
  },

    methods: {
      handleImageUpload(event) {
        const file = event.target.files[0];
        this.form.image = file;
      },

      async submitPost() {
        this.error = '';
        this.success = '';

        try {
          await createPost(this.form);
          this.toast.success('Post created successfully!');
          this.$router.push('/dashboard');
          this.form = { title: '', body: '', category_id: '', tags: '', image: null };
        } catch (err) {
          const errorMessage = err.response?.data?.message || 'Failed to create post. Please try again.';
          this.error = errorMessage;
          this.toast.error(errorMessage);
        }
      },
    },
};
</script>
