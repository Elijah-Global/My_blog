<!-- In App.vue -->
<template>
  <div id="app">
    <Navbar v-if="showNavbar" />
    <router-view />
  </div>
</template>

<script>
import Navbar from './components/Navbar.vue'

export default {
  name: 'App',
  components: {
    Navbar
  },
  computed: {
    showNavbar() {
      // Hide navbar on landing page
      return this.$route.name !== 'Landing'
    }
  }
}
</script>
