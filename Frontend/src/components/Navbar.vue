<template>
  <nav class="navbar navbar-expand-lg fixed navbar-light bg-light shadow-sm">
    <div class="container">
      <router-link class="navbar-brand fw-bold text-primary fs-3" v-if="isAuthenticated" to="/">ElijahBlog</router-link>
      <router-link class="navbar-brand fw-bold text-primary fs-3" v-if="!isAuthenticated" to="/landing">ElijahBlog</router-link>

      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <!-- <li class="nav-item" v-if="isAuthenticated">
            <router-link class="nav-link" to="/">Homepage</router-link>
          </li> -->
          <li class="nav-item" v-if="isAuthenticated">
            <router-link class="nav-link" to="/dashboard">Dashboard</router-link>
          </li>
          <!-- <li class="nav-item" v-if="isAuthenticated">
            <router-link class="nav-link" to="/create-post">Create Post</router-link>
          </li> -->
          <!-- <li class="nav-item" v-if="isAuthenticated">
            <router-link class="nav-link" to="/categories">Categories</router-link>
          </li> -->
        </ul>

        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="border rounded" v-if="!isAuthenticated">
            <router-link class="nav-link  hoverr   " to="/login">Sign In</router-link>
          </li>
          <li class="border rounded mx-2 navv bg-primary " v-if="!isAuthenticated">
            <router-link class="nav-link text" to="/register">Sign Up</router-link>
          </li>
          <li class="nav-item" v-if="isAuthenticated">
            <button class="btn btn-outline-danger" @click="logout">Logout</button>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</template>

<script>
import { useAuthStore } from '../stores/auth';
import { computed } from 'vue';
import { useCustomToast } from '../utils/toast';

export default {
  name: 'Navbar',
  setup() {
    const authStore = useAuthStore();
    const toast = useCustomToast();

    const isAuthenticated = computed(() => authStore.isAuthenticated);

    const logout = async () => {
      try {
        await authStore.logout();
        toast.success('Successfully logged out!');
        window.location.href = '/login';
      } catch (error) {
        toast.error('An error occurred while logging out');
      }
    };

    return {
      isAuthenticated,
      logout,
    };
  },
};
</script>

<style scoped>
.navbar-brand {
  cursor: pointer;
}
.text{
  color: #fff !important;
}
.hoverr{
  transition: all .5s;
}
.hoverr:hover {
  background-color: rgb(13, 109, 252);
  color:#fff  !important;
  border-radius: 6px;
}
.fixed{
  position: fixed !important;
  width: 100%;
  z-index: 200;
}
</style>
