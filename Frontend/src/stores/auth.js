import { defineStore } from 'pinia';
import { auth } from '../services/api';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    isAuthenticated: !!localStorage.getItem('auth_token'),
  }),

  actions: {
    fetchUser() {
      // Instead of fetching user, just check token presence
      this.isAuthenticated = !!localStorage.getItem('auth_token');
      this.user = null; // No user info fetched
    },

    async logout() {
      try {
        await auth.logout();
        this.user = null;
        this.isAuthenticated = false;
      } catch (err) {
        console.error('Logout failed:', err);
      }
    },
  },
});
