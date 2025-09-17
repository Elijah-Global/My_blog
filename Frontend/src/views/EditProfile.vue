<template>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-header bg-info text-white">
            <h4 class="mb-0">Edit Profile</h4>
          </div>
          <div class="card-body">
            <form @submit.prevent="updateProfile">
              <div class="mb-3">
                <label>Name</label>
                <input v-model="form.name" type="text" class="form-control" required />
              </div>

              <div class="mb-3">
                <label>Email</label>
                <input v-model="form.email" type="email" class="form-control" required />
              </div>

              <div class="mb-3">
                <label>Bio</label>
                <textarea v-model="form.bio" class="form-control" rows="4"></textarea>
              </div>

              <div v-if="error" class="text-danger mb-3">{{ error }}</div>
              <div v-if="success" class="text-success mb-3">{{ success }}</div>

              <div class="d-grid">
                <button type="submit" class="btn btn-info">Update</button>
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
import { getProfile, updateProfile } from '../services/user';

export default {
  name: 'EditProfile',

  data() {
    return {
      form: {
        name: '',
        email: '',
        bio: '',
      },
      error: '',
      success: '',
    };
  },

  async created() {
    try {
      const user = await getProfile();
      this.form.name = user.name;
      this.form.email = user.email;
      this.form.bio = user.bio || '';
    } catch (err) {
      this.error = 'Failed to load profile.';
    }
  },

  methods: {
    async updateProfile() {
      this.error = '';
      this.success = '';

      try {
        await updateProfile(this.form);
        this.success = 'Profile updated successfully.';
      } catch (err) {
        this.error = 'Failed to update profile.';
      }
    },
  },
};
</script>
