<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of all published posts.
     */
    public function index(Request $request)
    {
        try {
            $query = Post::with(['author', 'category', 'tags', 'likes', 'comments']);
            
            // Filter by category if provided
            if ($request->has('category_id')) {
                $query->where('category_id', $request->category_id);
            }
            
            $query->where('post_status', 'published')
                  ->withCount(['likes', 'comments'])
                  ->orderBy('created_at', 'desc');
            
            // Get latest 6 posts if recent flag is set, otherwise get all
            $posts = $request->has('recent') 
                ? $query->take(6)->get() 
                : $query->get();
            
            // Transform posts to include full image URLs and truncate body
            $posts->transform(function ($post) {
                $userId = Auth::id();
                return [
                    'id' => $post->id,
                    'title' => $post->title,
                    'body' => $post->body,
                    'image_url' => $post->image_url,
                    'created_at' => $post->created_at,
                    'author' => $post->author,
                    'category' => $post->category,
                    'tags' => $post->tags,
                    'likes_count' => $post->likes_count,
                    'comments_count' => $post->comments_count,
                    'is_liked' => $userId ? $post->isLikedBy($userId) : false
                ];
            });
            
            return response()->json($posts);
        } catch (\Exception $e) {
            Log::error('Error fetching posts: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to fetch posts'], 500);
        }
    }

    /**
     * Display a listing of the authenticated user's posts.
     */
    public function userPosts(Request $request)
    {
        $user = Auth::user();
        $query = Post::with('author', 'category', 'tags')
            ->where('user_id', $user->id);

        // Filter by status if provided and not empty
        if ($request->has('status') && $request->status !== '') {
            $query->where('post_status', $request->status);
        }

        $posts = $query->latest()->get();
        
        // Transform posts to include full image URLs
        $posts->each(function ($post) {
            $post->image_url = $post->image_url;
        });

        return response()->json($posts);
    }

    /**
     * Display the specified post.
     */
    public function show($id)
    {
        try {
            $post = Post::with('author', 'category', 'tags', 'comments.user')->findOrFail($id);
            
            // Check if post is published or belongs to authenticated user
            if ($post->post_status !== 'published' && $post->user_id !== Auth::id()) {
                return response()->json([
                    'message' => 'Post not found or not accessible'
                ], 404);
            }

            // Add full image URL
            $post->image_url = $post->image_url;

            return response()->json($post);
        } catch (\Exception $e) {
            Log::error('Error fetching post: ' . $e->getMessage());
            return response()->json([
                'message' => 'Post not found'
            ], 404);
        }
    }

    /**
     * Store a newly created post in storage.
     */
    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'title' => 'required|string|max:255',
                'body' => 'required|string',
                'category_id' => 'nullable|exists:categories,id',
                'tags' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $post = Post::create([
                'title' => $data['title'],
                'body' => $data['body'],
                'user_id' => Auth::id(),
                'category_id' => $data['category_id'] ?? null,
                'image' => $this->handleImageUpload($request),
                'post_status' => 'draft',
            ]);

            if (isset($data['tags']) && $data['tags']) {
                $tagIds = $this->syncTagsFromString($data['tags']);
                $post->tags()->sync($tagIds);
            }

            return response()->json([
                'message' => 'Post created successfully',
                'post' => $post->load('category', 'tags', 'author')
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error creating post: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error creating post',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified post in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $post = Post::where('user_id', Auth::id())->findOrFail($id);

            $data = $request->validate([
                'title' => 'sometimes|required|string|max:255',
                'body' => 'sometimes|required|string',
                'category_id' => 'nullable|exists:categories,id',
                'tags' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'post_status' => 'sometimes|in:draft,published,archived',
            ]);

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($post->image) {
                    Storage::disk('public')->delete($post->image);
                }
                $data['image'] = $this->handleImageUpload($request);
            }

            $post->update($data);

            // Handle tags
            if (isset($data['tags'])) {
                $tagIds = $this->syncTagsFromString($data['tags']);
                $post->tags()->sync($tagIds);
            }

            return response()->json([
                'message' => 'Post updated successfully',
                'post' => $post->load('category', 'tags', 'author')
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error updating post: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error updating post',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified post from storage.
     */
    public function destroy($id)
    {
        try {
            $post = Post::where('user_id', Auth::id())->findOrFail($id);
            
            // Delete associated image
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            
            $post->delete();

            return response()->json([
                'message' => 'Post deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error deleting post: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error deleting post',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Publish the specified post.
     */
    public function publish($id)
    {
        // dd($id);
        try {
            $post = Post::where('user_id', Auth::id())->findOrFail($id);
            
            if ($post->post_status === 'published') {
                return response()->json([
                    'message' => 'Post is already published'
                ], 400);
            }

            $post->update(['post_status' => 'published']);
            return response()->json([
                'message' => 'Post published successfully',
                'post' => $post->load('category', 'tags', 'author')
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error publishing post',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle image upload for posts.
     */
    private function handleImageUpload(Request $request)
    {
        if ($request->hasFile('image')) {
            return $request->file('image')->store('posts', 'public');
        }
        return null;
    }

    /**
     * Sync tags from string input.
     */
    private function syncTagsFromString($tagString)
    {
        $names = array_filter(array_map('trim', explode(',', $tagString)));
        $tagIds = [];

        foreach ($names as $name) {
            $tag = Tag::firstOrCreate(['name' => $name]);
            $tagIds[] = $tag->id;
        }

        return $tagIds;
    }
}
