<?php

namespace App\Http\Controllers;

use App\Models\Post;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller implements HasMiddleware
{
    public static function middleware() 
    {
        return [
            new Middleware('auth:sanctum', except: ['index','show'])
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Post::with('user')->latest()->get();
        // latest: sort based on creation date, with user info
        //return Post::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'title' => 'required|max:255',
            "body" => 'required'
        ]);

        // Get the currently authenticated user...
        $user = Auth::user();

        // Get the currently authenticated user's ID...
        $id = Auth::id();

        print_r($user);
        //$user_id = Auth::user()->id; 
        echo "user_id: $id \n";

        // Put in database
        $post = $request->user()->posts()->create($fields);
        // return both: user and post, 
        // want $post bevat nog geen user, komt er wel in bij de aanroep $post->user (bij-effect)
        // For getting the post with the user you can just use: return $post->load('user');
        return ['post'=> $post, 'user' => $post->user];
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
        // return $post;
        // For getting the post with the user you can just use: return $post->load('user');
        return ['post'=> $post, 'user' => $post->user];
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        
        // Check policy modify, $user is passed via Sanctum
        Gate::authorize('modify',$post);

        $fields = $request->validate([
            'title' => 'required|max:255',
            "body" => 'required'
        ]);
        // Put in database
        $post->update($fields);
        // return $post;
        return ['post'=> $post, 'user' => $post->user];
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        // Check policy modify, $user is passed
        Gate::authorize('modify',$post);
        
        $post->delete();
        return [ 'message' => 'The post was deleted'];
    }
}
