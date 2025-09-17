<template>
  <div class="container py-5">
    <!-- Top Section: User Profile + Quick Actions -->
    <div class="row mt-5 mb-4">
      <div class="col-12">
        <div class="card shadow-sm mb-3">
          <div class="card-body">
            <div class="row align-items-center">
              <!-- User Profile -->
              <div class="col-md-8">
                <div class="d-flex align-items-center">
                  <!-- Avatar with initials -->
                  <div class="avatar-circle me-3">
                    <span class="avatar-text">{{ userInitials }}</span>
                  </div>
                  <div>
                    <h5 class="mb-1">{{ user?.name }}</h5>
                    <p class="text-muted mb-2">{{ user?.email }}</p>
                    <button class="btn btn-primary btn-sm" @click="openEditModal">
                      <i class="bi bi-pencil"></i> Edit Profile
                    </button>
                  </div>
                </div>
              </div>
              
              <!-- Quick Actions -->
              <div class="col-md-4">
                <h6 class="mb-2">Quick Actions</h6>
                <div class="d-grid gap-2">
                  <router-link to="/posts/create" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-pencil-square"></i> Write Post
                  </router-link>
                  <button class="btn btn-outline-primary btn-sm" @click="openEditModal">
                    <i class="bi bi-person"></i> Edit Profile
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="row">
      <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h2 class="mb-0">Welcome, {{ user?.name }}</h2>
          <router-link to="/posts/create" class="btn btn-success btn-lg">
            <i class="bi bi-plus-circle"></i> Create New Post
          </router-link>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
          <div class="col-md-3">
            <div class="card text-center">
              <div class="card-body">
                <h5 class="card-title">{{ posts.length }}</h5>
                <p class="card-text">Total Posts</p>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card text-center">
              <div class="card-body">
                <h5 class="card-title">{{ publishedPosts.length }}</h5>
                <p class="card-text">Published</p>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card text-center">
              <div class="card-body">
                <h5 class="card-title">{{ draftPosts.length }}</h5>
                <p class="card-text">Drafts</p>
              </div>
            </div>
          </div>
          <!-- <div class="col-md-3">
            <div class="card text-center">
              <div class="card-body">
                <h5 class="card-title">{{ totalViews }}</h5>
                <p class="card-text">Total Views</p>
              </div>
            </div>
          </div> -->
        </div>

        <!-- Posts Section -->
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4>Your Posts</h4>
          <div>
            <button class="btn btn-sm btn-outline-secondary me-2" @click="filterPosts('all')" :class="{ active: currentFilter === 'all' }">
              All
            </button>
            <button class="btn btn-sm btn-outline-success me-2" @click="filterPosts('published')" :class="{ active: currentFilter === 'published' }">
              Published
            </button>
            <button class="btn btn-sm btn-outline-warning" @click="filterPosts('draft')" :class="{ active: currentFilter === 'draft' }">
              Drafts
            </button>
          </div>
        </div>

        <!-- Posts List Layout with Actions -->
        <div v-if="filteredPosts.length" class="row">
          <div class="col-12">
            <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <!-- <th>Views</th> -->
                    <th>Created</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="post in filteredPosts" :key="post.id">
                    <td>
                      <div class="d-flex align-items-center">
                        <img v-if="post.image_url" :src="post.image_url" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;" alt="Post">
                        <div>
                          <h6 class="mb-0">{{ post.title }}</h6>
                          <small class="text-muted">{{ truncatedBody(post.body) }}</small>
                        </div>
                      </div>
                    </td>
                    <td>
                      <span :class="['badge', post.post_status === 'published' ? 'bg-success' : 'bg-warning']">
                        {{ post.post_status === 'published' ? 'Published' : 'Draft' }}
                      </span>
                    </td>
                    <!-- <td>{{ post.views || 0 }}</td> -->
                    <td>{{ formattedDate(post.created_at) }}</td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-secondary btn-sm" @click="openEditPostModal(post)">
                          <i class="bi bi-pencil"></i> Edit
                        </button>
                        <button v-if="post.post_status === 'draft'" class="btn btn-outline-success btn-sm" @click="handlePublish(post.id)">
                          <i class="bi bi-check-circle"></i> Publish
                        </button>
                        <button class="btn btn-outline-danger btn-sm" @click="handleDelete(post.id)">
                          <i class="bi bi-trash"></i> Delete
                        </button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div v-else class="text-center py-5">
          <div class="mb-4">
            <i class="bi bi-journal-plus" style="font-size: 4rem; color: #ccc;"></i>
          </div>
          <h5 class="text-muted mb-3">No posts found</h5>
          <p class="text-muted mb-4">Start sharing your thoughts with the world!</p>
          <router-link to="/posts/create" class="btn btn-success btn-lg">
            <i class="bi bi-plus-circle"></i> Create Your First Post
          </router-link>
        </div>
      </div>
    </div>

    <!-- Edit Profile Modal (Vue-based) -->
    <div v-if="showEditModal" class="modal-overlay" @click="closeEditModal">
      <div class="modal-dialog" @click.stop>
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Edit Profile</h5>
            <button type="button" class="btn-close" @click="closeEditModal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form @submit.prevent="updateProfile">
              <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input 
                  type="text" 
                  class="form-control" 
                  id="name" 
                  v-model="editForm.name" 
                  required
                >
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input 
                  type="email" 
                  class="form-control" 
                  id="email" 
                  v-model="editForm.email" 
                  required
                >
              </div>
              <div class="text-danger" v-if="editError">{{ editError }}</div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="closeEditModal">Cancel</button>
            <button type="button" class="btn btn-primary" @click="updateProfile" :disabled="isUpdating">
              <span v-if="isUpdating" class="spinner-border spinner-border-sm me-1"></span>
              {{ isUpdating ? 'Updating...' : 'Save Changes' }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Edit Post Modal -->
    <div v-if="showEditPostModal" class="modal-overlay" @click="closeEditPostModal">
      <div class="modal-dialog modal-lg" @click.stop>
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Edit Post</h5>
            <button type="button" class="btn-close" @click="closeEditPostModal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form @submit.prevent="updatePost">
              <div class="mb-3">
                <label for="postTitle" class="form-label">Title</label>
                <input 
                  type="text" 
                  class="form-control" 
                  id="postTitle" 
                  v-model="editPostForm.title" 
                  required
                >
              </div>
              <div class="mb-3">
                <label for="postBody" class="form-label">Content</label>
                <textarea 
                  class="form-control" 
                  id="postBody" 
                  v-model="editPostForm.body" 
                  rows="6"
                  required
                ></textarea>
              </div>
              <div class="mb-3">
                <label for="postCategory" class="form-label">Category</label>
                <select class="form-select" id="postCategory" v-model="editPostForm.category_id">
                  <option value="">Select a category</option>
                  <option v-for="category in categories" :key="category.id" :value="category.id">
                    {{ category.name }}
                  </option>
                </select>
              </div>
              <div class="mb-3">
                <label for="postTags" class="form-label">Tags (comma separated)</label>
                <input 
                  type="text" 
                  class="form-control" 
                  id="postTags" 
                  v-model="editPostForm.tags"
                  placeholder="e.g. technology, web, programming"
                >
              </div>
              <div class="text-danger" v-if="editPostError">{{ editPostError }}</div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="closeEditPostModal">Cancel</button>
            <button type="button" class="btn btn-primary" @click="updatePost" :disabled="isUpdatingPost">
              <span v-if="isUpdatingPost" class="spinner-border spinner-border-sm me-1"></span>
              {{ isUpdatingPost ? 'Updating...' : 'Save Changes' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { useAuthStore } from '../stores/auth.js';
import api from '../services/api';
import { publishPost, deletePost } from '../services/posts.js';

export default {
  name: 'Dashboard',
  data() {
    return {
      user: null,
      posts: [],
      categories: [],
      filteredPosts: [],
      currentFilter: 'all',
      editForm: {
        name: '',
        email: ''
      },
      editError: '',
      isUpdating: false,
      showEditModal: false,
      showEditPostModal: false,
      editPostForm: {
        id: null,
        title: '',
        body: '',
        category_id: '',
        tags: ''
      },
      editPostError: '',
      isUpdatingPost: false
    };
  },

  computed: {
    userInitials() {
      if (!this.user?.name) return '';
      const parts = this.user.name.split(' ');
      return parts.map(part => part.charAt(0).toUpperCase()).join('').slice(0, 2);
    },

    publishedPosts() {
      return this.posts.filter(post => post.post_status === 'published');
    },

    draftPosts() {
      return this.posts.filter(post => post.post_status === 'draft');
    },

    totalViews() {
      return this.posts.reduce((total, post) => total + (post.views || 0), 0);
    }
  },

  async created() {
    await this.fetchUser();
    await this.fetchPosts();
    await this.fetchCategories();
  },

  methods: {
    async fetchUser() {
      try {
        const response = await api.get('/user');
        this.user = response.data;
        this.editForm.name = this.user.name;
        this.editForm.email = this.user.email;
      } catch (err) {
        console.error('Failed to fetch user:', err);
      }
    },

    async fetchPosts() {
      try {
        const response = await api.get('user/posts');
        this.posts = response.data;
        this.filteredPosts = this.posts;
      } catch (err) {
        console.error('Failed to fetch posts:', err);
      }
    },

    async fetchCategories() {
      try {
        const response = await api.get('/categories');
        this.categories = response.data;
      } catch (err) {
        console.error('Failed to fetch categories:', err);
      }
    },

    openEditModal() {
      this.editForm.name = this.user?.name || '';
      this.editForm.email = this.user?.email || '';
      this.editError = '';
      this.showEditModal = true;
    },

    closeEditModal() {
      this.showEditModal = false;
      this.editError = '';
    },

    async updateProfile() {
      this.isUpdating = true;
      this.editError = '';

      try {
        const response = await api.put('/user/profile', this.editForm);
        this.user = response.data;
        this.closeEditModal();
        alert('Profile updated successfully!');
      } catch (err) {
        if (err.response?.data?.message) {
          this.editError = err.response.data.message;
        } else {
          this.editError = 'Failed to update profile. Please try again.';
        }
      } finally {
        this.isUpdating = false;
      }
    },

    openEditPostModal(post) {
      this.editPostForm = {
        id: post.id,
        title: post.title,
        body: post.body,
        category_id: post.category_id || '',
        tags: post.tags ? post.tags.map(tag => tag.name).join(', ') : ''
      };
      this.editPostError = '';
      this.showEditPostModal = true;
    },

    closeEditPostModal() {
      this.showEditPostModal = false;
      this.editPostError = '';
      this.editPostForm = {
        id: null,
        title: '',
        body: '',
        category_id: '',
        tags: ''
      };
    },

    async updatePost() {
      this.isUpdatingPost = true;
      this.editPostError = '';

      try {
        const formData = new FormData();
        formData.append('title', this.editPostForm.title);
        formData.append('body', this.editPostForm.body);
        if (this.editPostForm.category_id) {
          formData.append('category_id', this.editPostForm.category_id);
        }
        if (this.editPostForm.tags) {
          formData.append('tags', this.editPostForm.tags);
        }
        // Add method spoofing for Laravel
        formData.append('_method', 'PUT');

        await api.post(`/posts/${this.editPostForm.id}`, formData, {
          headers: {
            'Content-Type': 'multipart/form-data',
          },
        });

        this.closeEditPostModal();
        await this.fetchPosts();
        alert('Post updated successfully!');
      } catch (err) {
        if (err.response?.data?.message) {
          this.editPostError = err.response.data.message;
        } else {
          this.editPostError = 'Failed to update post. Please try again.';
        }
      } finally {
        this.isUpdatingPost = false;
      }
    },

    filterPosts(filter) {
      this.currentFilter = filter;
      if (filter === 'all') {
        this.filteredPosts = this.posts;
      } else if (filter === 'published') {
        this.filteredPosts = this.publishedPosts;
      } else if (filter === 'draft') {
        this.filteredPosts = this.draftPosts;
      }
    },

    truncatedBody(body) {
      const text = body || '';
      return text.length > 50 ? text.slice(0, 50) + '...' : text;
    },

    formattedDate(date) {
      if (!date) return 'Unknown date';
      return new Date(date).toLocaleDateString(undefined, {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
      });
    },

    async handlePublish(postId) {
      try {
        await publishPost(postId);
        await this.fetchPosts();
      } catch (err) {
        console.error('Failed to publish post:', err);
        alert('Failed to publish post. Please try again.');
      }
    },

    async handleDelete(postId) {
      if (confirm('Are you sure you want to delete this post?')) {
        try {
          await deletePost(postId);
          await this.fetchPosts();
        } catch (err) {
          console.error('Failed to delete post:', err);
          alert('Failed to delete post. Please try again.');
        }
      }
    },
  },
};
</script>

<style scoped>
.avatar-circle {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  background-color: #007bff;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 24px;
  font-weight: bold;
  flex-shrink: 0;
}

.avatar-text {
  font-size: 28px;
  font-weight: bold;
}

.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1050;
}

.modal-dialog {
  background: white;
  border-radius: 0.5rem;
  max-width: 500px;
  width: 90%;
  max-height: 90vh;
  overflow-y: auto;
}

.modal-dialog.modal-lg {
  max-width: 800px;
}

.modal-content {
  border: none;
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem;
  border-bottom: 1px solid #dee2e6;
}

.modal-body {
  padding: 1rem;
}

.modal-footer {
  display: flex;
  justify-content: flex-end;
  gap: 0.5rem;
  padding: 1rem;
  border-top: 1px solid #dee2e6;
}

.btn-close {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
}

@media (max-width: 768px) {
  .col-md-8, .col-md-4 {
    margin-bottom: 1rem;
  }
  
  .d-flex {
    flex-direction: column;
    text-align: center;
  }
  
  .avatar-circle {
    margin: 0 auto 1rem auto;
  }
  
  .d-flex.justify-content-between {
    flex-direction: column;
    align-items: stretch !important;
  }
  
  .btn-lg {
    margin-top: 1rem;
  }
}

.btn-group .btn {
  font-size: 0.8rem;
  padding: 0.25rem 0.5rem;
}

.table th {
  border-top: none;
  font-weight: 600;
}

.badge {
  font-size: 0.75rem;
}

.btn.active {
  background-color: #0d6efd;
  color: white;
}
</style>
