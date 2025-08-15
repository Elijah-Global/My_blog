import api from './api'

export const likesService = {
  /**
   * Toggle like/unlike for a post
   * @param {number} postId - The ID of the post to like/unlike
   * @returns {Promise} - Promise resolving to the response data
   */
  async toggleLike(postId) {
    try {
      const response = await api.post(`/posts/${postId}/like`)
      return response.data
    } catch (error) {
      console.error('Error toggling like:', error)
      throw error
    }
  },

  /**
   * Get likes count and like status for a post
   * @param {number} postId - The ID of the post
   * @returns {Promise} - Promise resolving to the likes data
   */
  async getLikesCount(postId) {
    try {
      const response = await api.get(`/posts/${postId}/likes`)
      return response.data
    } catch (error) {
      console.error('Error fetching likes data:', error)
      throw error
    }
  }
}
