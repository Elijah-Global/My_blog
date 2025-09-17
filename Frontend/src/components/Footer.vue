<template>
    <div>
 <footer class="bg-dark text-white py-4">
      <div class="container">
        <div class="row">
          <div class="col-md-4">
            <h5 class="mb-3">BlogSpace</h5>
            <p class="text-light">Empowering writers to share their voice with the world.</p>
          </div>
          <div class="col-md-4">
            <h5 class="mb-3">Quick Links</h5>
            <ul class="list-unstyled">
              <li v-if="isAuthenticated"><router-link to="/" class="text-light text-decoration-none">Home</router-link></li>
              <li v-if="!isAuthenticated"><router-link to="/landing" class="text-light text-decoration-none">Home</router-link></li>
              <li v-if="!isAuthenticated"><router-link to="/login" class="text-light text-decoration-none">Sign In</router-link></li>
              <li v-if="!isAuthenticated"><router-link to="/register" class="text-light text-decoration-none">Sign Up</router-link></li>
              <li v-if="isAuthenticated"><router-link to="/dashboard" class="text-light text-decoration-none">Dashboard</router-link></li>
            </ul>
          </div>
          <div class="col-md-4">
            <h5 class="mb-3">Connect</h5>
            <p class="text-light">© 2025 BlogSpace. All rights reserved.</p>
          </div>
        </div>
      </div>
    </footer>
    </div>
</template>

<script>
import { computed } from 'vue';
import { useAuthStore } from '../stores/auth';

export default {
  name: 'Footer',
  setup() {
    const authStore = useAuthStore();

    const isAuthenticated = computed(() => authStore.isAuthenticated);
    
    return {
      isAuthenticated,
    };
  },
}
</script>

<style scoped>
footer {
  margin-top: auto;
}
</style>