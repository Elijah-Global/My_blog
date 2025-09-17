import { createRouter, createWebHistory } from 'vue-router';
import Home from '../views/Home.vue';
import Login from '../views/Login.vue';
import Register from '../views/Register.vue';
import Dashboard from '../views/Dashboard.vue';
import CreatePost from '../views/CreatePost.vue';
import Landing from '../views/Landing.vue';

const routes = [
  { path: '/', component: Home },
  { path: '/login', component: Login },
  { path: '/landing', component: Landing},
  { path: '/register', component: Register },
  { path: '/dashboard', component: Dashboard },
  { path: '/posts/create', component: CreatePost },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;
