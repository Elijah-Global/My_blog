<template>
  <Teleport to="body">
    <div v-if="isOpen" class="modal-overlay" @click.self="closeModal">
      <div class="modal-container">
        <div class="modal-header">
          <h5 class="modal-title">Comments</h5>
          <button type="button" class="btn-close" @click="closeModal">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>
        <div class="modal-body">
          <CommentSection 
            :post-id="postId"
            @comment-count-updated="(count) => $emit('comment-count-updated', count)"
          />
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script>
import CommentSection from './CommentSection.vue'

export default {
  name: 'CommentsModal',
  components: {
    CommentSection
  },
  props: {
    isOpen: {
      type: Boolean,
      default: false
    },
    postId: {
      type: Number,
      required: true
    }
  },
  emits: ['close', 'comment-count-updated'],
  setup(props, { emit }) {
    const closeModal = () => {
      emit('close')
    }

    return {
      closeModal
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
  border-radius: 12px;
  max-width: 700px;
  width: 95%;
  max-height: 85vh;
  overflow: hidden;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
  animation: modal-slide-in 0.3s ease-out;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.25rem 1.75rem;
  background: #f8f9fa;
  border-bottom: 1px solid #e9ecef;
}

.modal-title {
  margin: 0;
  font-size: 1.35rem;
  font-weight: 600;
  color: #2d3748;
}

.btn-close {
  display: flex;
  align-items: center;
  justify-content: center;
  background: none;
  border: none;
  width: 32px;
  height: 32px;
  border-radius: 50%;
  cursor: pointer;
  color: #4a5568;
  transition: all 0.2s ease;
}

.btn-close:hover {
  background-color: #e2e8f0;
  color: #1a202c;
}

.modal-body {
  padding: 1.5rem;
  max-height: calc(85vh - 76px);
  overflow-y: auto;
  background: #ffffff;
}

@keyframes modal-slide-in {
  from {
    transform: translateY(-20px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

@media (max-width: 768px) {
  .modal-container {
    width: 95%;
    max-height: 90vh;
  }
}
</style>
