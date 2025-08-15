import api from './api';

export const commentsService = {
  // Get all comments for a post
  async getComments(postId) {
    try {
      const response = await api.get(`/posts/${postId}/comments`);
      return response.data;
    } catch (error) {
      console.error('Error fetching comments:', error);
      throw error;
    }
  },

  // Create a new comment
  async addComment(postId, content) {
    try {
      const response = await api.post(`/posts/${postId}/comments`, {
        content: content
      });
      return response.data;
    } catch (error) {
      console.error('Error creating comment:', error);
      throw error;
    }
  },

  // Update a comment
  async updateComment(commentId, content) {
    try {
      const response = await api.put(`/comments/${commentId}`, {
        content: content
      });
      return response.data;
    } catch (error) {
      console.error('Error updating comment:', error);
      throw error;
    }
  },

  // Delete a comment
  async deleteComment(commentId) {
    try {
      const response = await api.delete(`/comments/${commentId}`);
      return response.data;
    } catch (error) {
      console.error('Error deleting comment:', error);
      throw error;
    }
  }
};
