<template>
  <Teleport to="body">
    <div v-if="isOpen" class="modal-overlay" @click.self="closeModal">
      <div class="modal-container">
        <div class="modal-header">
          <h5 class="modal-title">{{ post.title }}</h5>
          <button type="button" class="btn-close" @click="closeModal">
            <i class="bi bi-x-lg"></i>
          </button>
          
        </div>
        <div class="modal-body">
          <div v-if="post.image_url" class="mb-3">
            <img :src="post.image_url" class="img-fluid rounded" alt="Post Image" />
          </div>
          <div class="post-content">
            <p class="post-description">{{ post.body }}</p>
            <div class="post-meta mt-3">
              <small class="text-muted">
                By <strong>{{ post.author?.name || 'Unknown' }}</strong> • 
                {{ formattedDate }}
              </small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script>
import { computed } from 'vue'

export default {
  name: 'PostDetailsModal',
  
  props: {
    isOpen: {
      type: Boolean,
      default: false
    },
    post: {
      type: Object,
      required: true
    }
  },
  
  emits: ['close'],
  
  setup(props, { emit }) {
    const closeModal = () => {
      emit('close')
    }

    const formattedDate = computed(() => {
      if (!props.post.created_at) return 'Unknown date'
      return new Date(props.post.created_at).toLocaleDateString(undefined, {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
      })
    })

    return {
      closeModal,
      formattedDate
    }
  }
}
</script>

<style scoped>
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.modal-container {
  background: white;
  border-radius: 8px;
  max-width: 700px;
  width: 90%;
  max-height: 80vh;
  overflow: hidden;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 1.5rem;
  border-bottom: 1px solid #e0e0e0;
}

.modal-title {
  margin: 0;
  font-size: 1.5rem;
  font-weight: 600;
  color: #333;
}

.btn-close {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: #666;
}

.btn-close:hover {
  color: #000;
}

.modal-body {
  padding: 1.5rem;
  max-height: calc(80vh - 60px);
  overflow-y: auto;
}

.post-description {
  font-size: 1.1rem;
  line-height: 1.6;
  color: #333;
  white-space: pre-wrap;
}

.post-meta {
  padding-top: 1rem;
  border-top: 1px solid #eee;
}

@media (max-width: 768px) {
  .modal-container {
    width: 95%;
    max-height: 90vh;
    margin: 1rem;
  }
  
  .modal-title {
    font-size: 1.25rem;
  }
}
</style>
