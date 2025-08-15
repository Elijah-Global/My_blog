// src/services/posts.js

import axios from 'axios';
import api from '@/services/api';

// Create a separate instance for public routes
const publicApi = axios.create({
  baseURL: 'http://127.0.0.1:8000/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  }
});

export async function getRecentPosts() {
  try {
    const response = await api.get('/posts', {
      params: { 
        recent: true,
        include: 'likes_count,comments_count,is_liked'
      }
    });
    return response.data;
  } catch (error) {
    console.error('Error fetching recent posts:', error);
    throw error;
  }
}

export async function createPost(data) {
  const formData = new FormData();
  formData.append('title', data.title);
  formData.append('body', data.body);
  if (data.category_id) formData.append('category_id', data.category_id);
  if (data.tags) formData.append('tags', data.tags);
  if (data.image) formData.append('image', data.image);

  const response = await api.post('/posts', formData, {
    headers: {
      'Content-Type': 'multipart/form-data',
    },
  });
  return response.data;
}

export async function getPosts(params = {}) {
  try {
    const response = await publicApi.get('/posts', { params });
    return response.data;
  } catch (error) {
    console.error('Error fetching posts:', error);
    throw error;
  }
}

export async function publishPost(id) {
  const response = await api.put(`/posts/${id}/publish`);
  return response.data;
}

export async function unpublishPost(id) {
  const response = await api.put(`/posts/${id}/unpublish`);
  return response.data;
}

export async function deletePost(id) {
  const response = await api.delete(`/posts/${id}`);
  return response.data;
}
