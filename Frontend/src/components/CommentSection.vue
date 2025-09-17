<template>
  <div class="comment-section">
    <!-- Add Comment Form -->
    <div v-if="isAuthenticated" class="comment-form">
      <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
        <img 
          :src="currentUser?.avatar || '/src/images/default-avatar.png'" 
          alt="Your avatar" 
          style="width: 2.5rem; height: 2.5rem; border-radius: 50%; object-fit: cover;"
        />
       
        <div style="flex: 1;">
          <textarea
            v-model="newComment"
            placeholder="Write a comment..."
            rows="3"
            @keyup.enter="addComment"
          ></textarea>
          <div style="display: flex; justify-content: flex-end; margin-top: 0.75rem;">
            <button 
              @click="addComment"
              :disabled="!newComment.trim() || loading"
              style="
                background-color: #3b82f6;
                color: white;
                padding: 0.5rem 1rem;
                border-radius: 0.375rem;
                font-weight: 500;
                transition: background-color 0.2s;
              "
              :style="{
                opacity: (!newComment.trim() || loading) ? '0.5' : '1',
                cursor: (!newComment.trim() || loading) ? 'not-allowed' : 'pointer'
              }"
            >
              Post Comment
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Login prompt for non-authenticated users -->
    <div v-else style="
      margin-bottom: 1.5rem;
      padding: 1rem;
      background-color: #f9fafb;
      border-radius: 0.5rem;
      text-align: center;
      border: 1px solid #e5e7eb;
    ">
      <p style="color: #6b7280;">
        Please 
        <router-link 
          to="/login" 
          style="color: #3b82f6; text-decoration: none; font-weight: 500;"
          class="login-link"
        >
          login
        </router-link> 
        to leave a comment.
      </p>
    </div>

    <!-- Comments List -->
    <div class="space-y-4">
      <div v-if="loading && comments.length === 0" class="text-center py-4">
        <div class="loading-spinner"></div>
      </div>

      <div v-else-if="comments.length === 0" class="empty-state">
        No comments yet. Be the first to comment!
      </div>

      <div 
        v-for="comment in comments" 
        :key="comment.id" 
        class="comment"
      >
        <div class="comment-header">
          <div style="display: flex; align-items: center; gap: 0.75rem;">
            <img 
              :src="comment.user?.avatar || '/src/images/default-avatar.png'" 
              alt="User avatar" 
              style="width: 2.5rem; height: 2.5rem; border-radius: 50%; object-fit: cover;"
            />
            <div>
              <span class="comment-author">{{ comment.user?.name || 'Anonymous' }}</span>
              <span class="comment-time">{{ formatDate(comment.created_at) }}</span>
            </div>
          </div>
            
          <!-- Comment Actions -->
          <div v-if="canEditComment(comment)" class="comment-actions">
            <button 
              @click="startEdit(comment)"
              class="comment-action-btn edit-btn"
            >
              Edit
            </button>
            <button 
              @click="deleteComment(comment.id)"
              class="comment-action-btn delete-btn"
            >
              Delete
            </button>
          </div>
        </div>

        <!-- Edit Mode -->
        <div v-if="editingComment?.id === comment.id" class="mt-2">
          <textarea
            v-model="editingComment.content"
            class="w-full p-2 border rounded resize-none focus:ring-2 focus:ring-blue-500"
            rows="3"
          ></textarea>
          <div class="mt-2 flex space-x-2">
            <button 
              @click="updateComment"
              :disabled="!editingComment.content.trim()"
              class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 disabled:opacity-50"
            >
              Save
            </button>
            <button 
              @click="cancelEdit"
              class="px-3 py-1 bg-gray-300 text-gray-700 rounded hover:bg-gray-400"
            >
              Cancel
            </button>
          </div>
        </div>

        <!-- Display Mode -->
        <p v-else class="comment-content">{{ comment.content }}</p>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '../stores/auth'
import { commentsService } from '../services/comments'
import { useCustomToast } from '../utils/toast'

export default {
  name: 'CommentSection',
  
  props: {
    postId: {
      type: Number,
      required: true
    }
  },
  emits: ['comment-count-updated'],
  setup(props, { emit }) {
    const toast = useCustomToast()
    const authStore = useAuthStore()
    const comments = ref([])
    const newComment = ref('')
    const loading = ref(false)
    const editingComment = ref(null)

    const isAuthenticated = computed(() => authStore.isAuthenticated)
    const currentUser = computed(() => authStore.user)

    const fetchComments = async () => {
      loading.value = true
      try {
        const response = await commentsService.getComments(props.postId)
        comments.value = response.comments || response
        emit('comment-count-updated', comments.value.length)
      } catch (error) {
        console.error('Error fetching comments:', error)
      } finally {
        loading.value = false
      }
    }

    const addComment = async () => {
      if (!newComment.value.trim()) return

      loading.value = true
      try {
        const response = await commentsService.addComment(props.postId, newComment.value)
        comments.value.unshift(response.comment || response)
        newComment.value = ''
        emit('comment-count-updated', comments.value.length)
        toast.success('Comment added successfully!')
      } catch (error) {
        console.error('Error adding comment:', error)
        toast.error('Failed to add comment. Please try again.')
      } finally {
        loading.value = false
      }
    }

    const startEdit = (comment) => {
      editingComment.value = { ...comment }
    }

    const cancelEdit = () => {
      editingComment.value = null
    }

    const updateComment = async () => {
      if (!editingComment.value || !editingComment.value.content.trim()) return

      loading.value = true
      try {
        const response = await commentsService.updateComment(
          editingComment.value.id, 
          editingComment.value.content
        )
        
        const index = comments.value.findIndex(c => c.id === editingComment.value.id)
        if (index !== -1) {
          comments.value[index] = response.comment || response
        }
        
        editingComment.value = null
        toast.success('Comment updated successfully!')
      } catch (error) {
        console.error('Error updating comment:', error)
        toast.error('Failed to update comment. Please try again.')
      } finally {
        loading.value = false
      }
    }

    const deleteComment = async (commentId) => {
      if (!confirm('Are you sure you want to delete this comment?')) return

      loading.value = true
      try {
        await commentsService.deleteComment(commentId)
        comments.value = comments.value.filter(c => c.id !== commentId)
        emit('comment-count-updated', comments.value.length)
        toast.success('Comment deleted successfully!')
      } catch (error) {
        console.error('Error deleting comment:', error)
        toast.error('Failed to delete comment. Please try again.')
      } finally {
        loading.value = false
      }
    }

    const canEditComment = (comment) => {
      return currentUser.value && comment.user_id === currentUser.value.id
    }

    const formatDate = (dateString) => {
      return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      })
    }

    onMounted(() => {
      fetchComments()
    })

    return {
      comments,
      newComment,
      loading,
      editingComment,
      isAuthenticated,
      currentUser,
      addComment,
      startEdit,
      cancelEdit,
      updateComment,
      deleteComment,
      canEditComment,
      formatDate
    }
  }
}
</script>

<style scoped>
.comment-section {
  margin-bottom: 1.5rem;
}

/* Comment Form Styles */
textarea {
  transition: all 0.2s ease-in-out;
  border: 1px solid #e2e8f0;
  border-radius: 0.5rem;
  padding: 0.75rem;
  width: 100%;
  min-height: 80px;
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

textarea:focus {
  outline: none;
  border-color: #60a5fa;
  box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.1);
}

/* Comment List Styles */
.comment {
  transition: all 0.2s ease-in-out;
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  margin-bottom: 1rem;
  padding: 1rem;
}

.comment:hover {
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.comment-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 0.5rem;
}

.comment-author {
  font-weight: 500;
  color: #1f2937;
}

.comment-time {
  font-size: 0.875rem;
  color: #6b7280;
}

.comment-content {
  color: #4b5563;
  line-height: 1.5;
  word-break: break-word;
  margin-top: 0.5rem;
}

.comment-actions {
  margin-top: 0.75rem;
  display: flex;
  gap: 1rem;
  align-items: center;
}

.comment-action-btn {
  font-size: 0.875rem;
  font-weight: 500;
  transition: color 0.2s ease-in-out;
  background: none;
  border: none;
  padding: 0;
  cursor: pointer;
}

.edit-btn {
  color: #2563eb;
}

.edit-btn:hover {
  color: #1d4ed8;
}

.delete-btn {
  color: #dc2626;
}

.delete-btn:hover {
  color: #b91c1c;
}

/* Loading State */
.loading-spinner {
  border: 2px solid #e5e7eb;
  border-top: 2px solid #3b82f6;
  border-radius: 50%;
  width: 2rem;
  height: 2rem;
  animation: spin 1s linear infinite;
  margin: 2rem auto;
}

@keyframes spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

/* Empty State */
.empty-state {
  text-align: center;
  padding: 2rem;
  color: #6b7280;
  background-color: #f9fafb;
  border-radius: 0.5rem;
  border: 2px dashed #e5e7eb;
  margin: 1rem 0;
}

/* Login Link */
.login-link:hover {
  text-decoration: underline !important;
}
</style>
