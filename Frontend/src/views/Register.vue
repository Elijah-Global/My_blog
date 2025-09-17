<template>
  <div class="container py-5">
    <div class="row justify-content-center mt-5">
      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Register</h4>
          </div>
          <div class="card-body">
            <form @submit.prevent="handleRegister">
              <div class="mb-3">
                <label>Name</label>
                <input type="text" v-model="name" class="form-control" required />
              </div>

              <div class="mb-3">
                <label>Email</label>
                <input type="email" v-model="email" class="form-control" required />
              </div>

              <div class="mb-3">
                <label>Password</label>
                <input type="password" v-model="password" class="form-control" required />
              </div>

              <div class="mb-3">
                <label>Confirm Password</label>
                <input type="password" v-model="password_confirmation" class="form-control" required />
              </div>

              <div class="mb-3 text-danger" v-if="error">{{ error }}</div>

              <div class="d-grid">
                <button type="submit" class="btn btn-primary">Register</button>
              </div>
            </form>

            <p class="mt-3">
              Already have an account?
              <router-link to="/login">Login</router-link>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { useAuthStore } from '../stores/auth.js';
import {auth} from '../services/api'
import { useToast } from 'vue-toastification'

export default {
  name: 'Register',
  setup() {
    const toast = useToast()
    return { toast }
  },

  data() {
    return {
      name: '',
      email: '',
      password: '',
      password_confirmation: '',
      error: '',
    };
  },

  methods: {
    async handleRegister() {
      this.error = '';

      try {
        await auth.register({
          name: this.name,
          email: this.email,
          password: this.password,
          password_confirmation: this.password_confirmation,
        });

        this.toast.success("Registration successful! Please login to continue.");
        
        // Redirect to login
        this.$router.push('/login');
      } catch (err) {
        const errorMessage = err.response?.data?.message || 'Registration failed. Please try again.';
        this.toast.error(errorMessage);
        this.error = errorMessage;
        console.error(err);
      }
    },
  },
};
</script>
