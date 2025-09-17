<template>
  <button 
    @click="toggleLike" 
    :disabled="!isAuthenticated || loading"
    :class="['like-button', { 'liked': isLiked, 'disabled': !isAuthenticated }]"
    class="flex items-center space-x-1 px-3 py-1 rounded-full transition-colors"
  >
    <svg 
      
      :class="isLiked ? 'text-danger-500 fill-current' : 'text-gray-500'"
      fill="#ff0000" 
      stroke="currentColor" 
      viewBox="0 0 24 24"
    >
    
      <path 
        stroke-linecap="round" 
        stroke-linejoin="round" 
        stroke-width="1" 
        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"
      />
    </svg>
    <span class="text-danger font-medium">{{ likesCount }}</span>
  </button>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '../stores/auth'
import { likesService } from '../services/likes'

import { useCustomToast } from '../utils/toast'

export default {
  name: 'LikeButton',
  props: {
    postId: {
      type: Number,
      required: true
    },
    initialLikes: {
      type: Number,
      default: 0
    },
    initialIsLiked: {
      type: Boolean,
      default: false
    }
  },
  emits: ['like-toggled'],
  setup(props, { emit }) {
    const authStore = useAuthStore()
    const likesCount = ref(props.initialLikes)
    const isLiked = ref(props.initialIsLiked)
    const loading = ref(false)

    const isAuthenticated = computed(() => authStore.isAuthenticated)

    const toast = useCustomToast()

    const toggleLike = async () => {
      if (!isAuthenticated.value) {
        toast.warning('Please login to like posts')
        return
      }

      loading.value = true
      try {
        const response = await likesService.toggleLike(props.postId)
        likesCount.value = response.likes_count
        isLiked.value = response.is_liked
        emit('like-toggled', { likesCount: likesCount.value, isLiked: isLiked.value })
        toast.success(isLiked.value ? 'Post liked!' : 'Post unliked')
      } catch (error) {
        console.error('Error toggling like:', error)
        toast.error('Failed to update like status')
      } finally {
        loading.value = false
      }
    }

    const fetchLikesData = async () => {
      try {
        const response = await likesService.getLikesCount(props.postId)
        likesCount.value = response.likes_count
        isLiked.value = response.is_liked
      } catch (error) {
        console.error('Error fetching likes data:', error)
      }
    }

    onMounted(() => {
      if (props.initialLikes === 0 && props.initialIsLiked === false) {
        fetchLikesData()
      }
    })

    return {
      likesCount,
      isLiked,
      isAuthenticated,
      loading,
      toggleLike
    }
  }
}
</script>

<style scoped>
button{
  border: none;
  border-radius: 10px;
  display: flex;
  width: 50px;

}

</style>
