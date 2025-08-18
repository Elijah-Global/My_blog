<!-- In App.vue -->
<template>
  <div id="app">
    <Navbar v-if="showNavbar" />
    <router-view />
    <Footer />
  </div>
</template>

<script>
import Navbar from './components/Navbar.vue'
import Footer from './components/Footer.vue';

export default {
  name: 'App',
  components: {
    Navbar,
    Footer 
  },
  computed: {
    showNavbar() {
      // Hide navbar on landing page
      return this.$route.name !== 'Landing'
    }
  }
}
</script>
