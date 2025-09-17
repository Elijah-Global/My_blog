<template>
  <div class="container py-5">
    <div class="row justify-content-center mt-5">
      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Login</h4>
          </div>
          <div class="card-body">
            <form @submit.prevent="handleLogin">
              <div class="mb-3">
                <label>Email</label>
                <input type="email" v-model="email" class="form-control" required />
              </div>

              <div class="mb-3">
                <label>Password</label>
                <input type="password" v-model="password" class="form-control" required />
              </div>

              <div class="mb-3 text-danger" v-if="error">{{ error }}</div>
              <div class="mb-3 text-success" v-if="success">{{ success }}</div>

              <div class="d-grid">
                <button type="submit" class="btn btn-primary">Login</button>
              </div>
            </form>

            <p class="mt-3">
              Don't have an account?
              <router-link to="/register">Register</router-link>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth.js';
import { auth } from '../services/api';
import { useCustomToast } from '../utils/toast';

export default {
  name: 'Login',
  
  setup() {
    const toast = useCustomToast();
    return { toast };
  },

  data() {
    return {
      email: '',
      password: '',
      error: '',
      success: '',
    };
  },

  created() {
    if (this.$route.query.registered === 'true') {
      this.toast.success('Registration successful! Please log in with your credentials.');
    }
  },

  methods: {
    async handleLogin() {
      this.error = '';

      try {
        await auth.login({ email: this.email, password: this.password });
        const authStore = useAuthStore();
        await authStore.fetchUser();
        this.toast.success('Successfully logged in!');
        this.$router.push('/');
      } catch (err) {
        const errorMessage = err.response?.data?.message || 'Invalid email or password.';
        this.error = errorMessage;
        this.toast.error(errorMessage);
        console.error(err);
      }
    },
  },
};
</script>
