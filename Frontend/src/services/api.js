import axios from 'axios';

const api = axios.create({
  baseURL: 'http://127.0.0.1:8000/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  }
});

// Add token to requests if available
api.interceptors.request.use(
  (config) => {
    // Use the provided active access token
    const token = localStorage.getItem('auth_token') || '31|8U9KJVnGFX8Wgin69hZv5rRE4HYLuKwyZkyWzomv8ebd19eb';
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

// Handle token expiration
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('auth_token');
      // window.location.href = '/landing';
    }
    return Promise.reject(error);
  }
);

// Authentication endpoints
export const auth = {
  register: async (userData) => {
    const response = await api.post('/register', userData);
    return response;
  },
  login: async (credentials) => {
    const response = await api.post('/login', credentials);
    if (response.data.token) {
      localStorage.setItem('auth_token', response.data.token);
    }
    return response;
  },
  logout: () => {
    localStorage.removeItem('auth_token');
    return api.post('/logout');
  },
  getUser: () => {
    return api.get('/user');
  }
};

export default api;
