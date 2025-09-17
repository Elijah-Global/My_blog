<template>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow-sm">
          <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">Edit Post</h4>
          </div>
          <div class="card-body">
            <form @submit.prevent="updatePost">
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

              <div class="text-danger mb-3" v-if="error">{{ error }}</div>
              <div class="text-success mb-3" v-if="success">{{ success }}</div>

              <div class="d-grid">
                <button type="submit" class="btn btn-warning text-white">Update Post</button>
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
import { getPost, updatePost } from '../services/posts';
import { getCategories } from '../services/category';

export default {
  name: 'EditPost',

  data() {
    return {
      form: {
        title: '',
        body: '',
        category_id: '',
        tags: '',
      },
      categories: [],
      error: '',
      success: '',
    };
  },

  async created() {
    const postId = this.$route.params.id;

    try {
      const post = await getPost(postId);
      this.form.title = post.title;
      this.form.body = post.body;
      this.form.category_id = post.category_id;
      this.form.tags = post.tags?.join(', ') || '';

      this.categories = await getCategories();
    } catch (err) {
      this.error = 'Failed to load post or categories.';
    }
  },

  methods: {
    async updatePost() {
      this.error = '';
      this.success = '';

      try {
        const updatedData = {
          ...this.form,
          tags: this.form.tags.split(',').map(tag => tag.trim()),
        };

        await updatePost(this.$route.params.id, updatedData);
        this.success = 'Post updated successfully.';
      } catch (err) {
        this.error = 'Failed to update post.';
      }
    },
  },
};
</script>
