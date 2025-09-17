<template>
  <div class="card h-100 shadow-sm">
    <img v-if="post.image_url" height="250" :src="post.image_url" class="card-img-top" alt="Post Image" />
    <div class="card-body">
      <h5 class="card-title text-primary">{{ post.title }}</h5>
      <p class="card-text text-muted">{{ truncatedBody }}</p>
      
      <!-- Read More Button - Only show if text is truncated -->
      <button 
        v-if="shouldShowReadMore" 
        type="button" 
        class="btn btn-sm btn-outline-primary mt-2 mb-3"
        @click="openPostModal"
      >
        Read More
      </button>
      
      <!-- Like and Comment Stats -->
      <div class="d-flex justify-content-between align-items-center mb-3">
        <LikeButton 
          :post-id="post.id" 
          :initial-likes="post.likes_count || 0"
          :initial-is-liked="post.is_liked || false"
          @like-toggled="onLikeToggled"
        />
        <div class="text-muted" @click="openCommentsModal" style="cursor: pointer;">
          <i class="bi bi-chat-dots"></i> {{ post.comments_count || 0 }} comments
        </div>
      </div>
    </div>
    <div class="card-footer text-muted small">
      <div class="d-flex justify-content-between align-items-center">
        <span>
          By <strong>{{ post.author?.name || 'Unknown' }}</strong> • {{ formattedDate }}
        </span>
      </div>
    </div>
    
    <!-- Post Details Modal -->
    <PostDetailsModal 
      :is-open="showPostModal" 
      :post="post" 
      @close="closePostModal" 
    />
    
    <!-- Comments Modal -->
    <CommentsModal 
      :is-open="showCommentsModal" 
      :post-id="post.id" 
      @close="closeCommentsModal"
      @comment-count-updated="updateCommentCount" 
    />
  </div>
</template>

<script>
import LikeButton from './LikeButton.vue'
import CommentsModal from './CommentsModal.vue'
import PostDetailsModal from './PostDetailsModal.vue'
import { useCustomToast } from '../utils/toast'

export default {
  name: 'PostCard',

  setup() {
    const toast = useCustomToast()
    return { toast }
  },
  
  components: {
    LikeButton,
    CommentsModal,
    PostDetailsModal
  },

  props: {
    post: {
      type: Object,
      required: true,
    },
  },

  data() {
    return {
      showCommentsModal: false,
      showPostModal: false
    }
  },

  methods: {
    onLikeToggled(data) {
      // Emit the event to parent component if needed
      this.$emit('like-updated', {
        postId: this.post.id,
        likesCount: data.likesCount,
        isLiked: data.isLiked
      })
    },
    
    openCommentsModal() {
      this.showCommentsModal = true
    },
    
    closeCommentsModal() {
      this.showCommentsModal = false
    },

    updateCommentCount(count) {
      this.post.comments_count = count;
    },
    
    openPostModal() {
      this.showPostModal = true
    },
    
    closePostModal() {
      this.showPostModal = false
    }
  },

  computed: {
    truncatedBody() {
      const body = this.post.body || '';
      return body.length > 200 ? body.slice(0, 50) + '...' : body;
    },

    shouldShowReadMore() {
      const body = this.post.body || '';
      return body.length > 100;
    },

    formattedDate() {
      if (!this.post.created_at) return 'Unknown date';
      return new Date(this.post.created_at).toLocaleDateString(undefined, {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
      });
    },
  },
};
</script>
