<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Likes;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class LikesController extends Controller
{
    /**
     * Toggle like/unlike for a post
     */
    public function toggleLike(Request $request, Post $post)
    {
        $user = Auth::user();
        
        // Check if user has already liked the post
        $like = Likes::where('user_id', $user->id)
                    ->where('post_id', $post->id)
                    ->first();
        
        if ($like) {
            // Unlike the post
            $like->delete();
            $message = 'Post unliked successfully';
        } else {
            // Like the post
            Likes::create([
                'user_id' => $user->id,
                'post_id' => $post->id
            ]);
            $message = 'Post liked successfully';
        }
        
        $likesCount = $post->likes()->count();
        
        return response()->json([
            'message' => $message,
            'likes_count' => $likesCount,
            'is_liked' => !$like
        ]);
    }
    
    /**
     * Get likes count for a post
     */
    public function getLikesCount(Post $post)
    {
        $likesCount = $post->likes()->count();
        $isLiked = false;
        
        if (Auth::check()) {
            $isLiked = $post->likes()->where('user_id', Auth::id())->exists();
        }
        
        return response()->json([
            'likes_count' => $likesCount,
            'is_liked' => $isLiked
        ]);
    }
}
