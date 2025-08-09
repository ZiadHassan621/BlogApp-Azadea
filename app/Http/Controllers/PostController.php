<?php

namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\Comment;
use App\Models\User;
use App\Models\Like;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::orderBy('created_at' , 'desc')->with('user:id,name,image')->get();
        
        if($posts->isEmpty()){
            return response()->json(['messsage' => 'There is no posts yet'] ,200);
        }
        return response()->json(['post' => $posts]);
    }

    public function show($id)
    {
       $post = Post::find($id);
       if(!$post){
        return response()->json([
            'message' => 'Post not found'
        ],403);
       }
       return response()->json([
        'post' => $post
       ],200);
    }

    public function store(Request $request)
    {
       //validate fields
       $attrs = $request->validate([
        'body' => 'required|string',
       ]);

       $image = $this->saveImage($request->image , 'posts');


       $post = Post::create([
        'body' => $attrs['body'],
        'user_id' => auth()->user()->id,
        'image' => $image
       ]);


       return response()->json([
        'message' => 'Post created',
        'post' => $post
       ],200);
    }



    public function update(Request $request, $id)
    {
        $post = Post::find($id);
        if(!$post)
        {
            return response()->json([
                'message' => 'Post not found',

            ],403);
        }

        if($post->user_id != auth()->user()->id){

            return response()->json([
                'messgae' => 'Permission denied'
            ],403);
        }
        


       //validate fields
       $attrs = $request->validate([
        'body' => 'required|string',
       ]);

     $post->update([
        'body' => $attrs['body'],
       ]);
                                      


       return response()->json([
        'message' => 'Post updated',
        'Post' => $post
       ],200);
    }


    public function destroy($id)
    {
       $post = Post::find($id);

       if(!$post){
        return response()->json([
            'message' => 'Post not found'
        ],422);
       }

       if($post->user_id != auth()->user()->id){
        return response()->json([
            'message' => 'Permission denied'
        ],403);
       }
      $post->comments()->delete();
      $post->likes()->delete();
      $post->delete();

       return response()->json([
        'message' => 'Post deleted',
       ],200);


            
    }
}
