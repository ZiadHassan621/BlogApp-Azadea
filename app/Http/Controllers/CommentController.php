<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use App\Models\Post;
class CommentController extends Controller
{
    public function index($id)
    {
         $post = Post::find($id);
         

       if(!$post){
        return response()->json([
            'message' => 'Post not found'
        ],403);
       }

      return response()->json([
        'post' => $post->comments()->get()
      ],200);
    }

    public function store(Request $request , $id)
    {

        $post = Post::find($id);
        if(!$post){
            return response()->json([
                'message' => 'Post not found',
            ],403);
        }


        $attrs = $request->validate([
            'commnet' => 'required|string',
        ]);

        Comment::create([
           'user_id' => auth()->user()->id,
           'post_id' => $id,
           'commnet' => $attrs['commnet']
        ]);

        return response()->json([
            'message' => 'Comment created'
        ],200);
    }

    public function update(Request $request , $id)
    {
       $comment = Comment::find($id);

       if(!$comment){
        return response()->json([
            'message' => 'Comment not found'
        ],403);
       }

       if($comment->user_id != auth()->user()->id){
        return response()->json([
            'message' => 'Permission denied'
        ],403);  
       }

        $attrs = $request->validate([
            'commnet' => 'required|string'
        ]);

        $comment->update([
            'commnet' => $attrs['commnet']
        ]);

        return response()->json([
            'message' => 'Comment updated'
        ]);
    }


    public function destroy($id)
    {
       $comment = Comment::find($id);

       if(!$comment){
        return response()->json([
            'message' => 'Comment not found'
        ],403);
       }

       if($comment->user_id != auth()->user()->id){
        return response()->json([
            'message' => 'Permission denied'
        ],403);  
       }

        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted'
        ]);
    }
}
