<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller implements HasMiddleware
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
        // return Todo's with user info
        return Todo::with("user")->get();
     }

    public function todobyuser()
    {
        //print_r(Auth::user());
        $user_id = $fields['user_id'] = Auth::user()->id; 
        return Todo::with('user')->where('user_id',$user_id)->orderBy('completed', 'ASC')->orderBy('priority', 'ASC')->get();
        
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // print_r($request);

        $fields = $request->validate([
            'title' => 'required|max:255',
            'description' => 'string',
            'priority' => 'integer|min:1|max:5',
            'completed' => 'boolean'
          ]);

        $fields['user_id'] = Auth::user()->id; 
        // print_r($fields);

        // Get the currently authenticated user...
        // $user = Auth::user();
        // Get the currently authenticated user's ID...
        // $id = Auth::id();
        // $user_id = Auth::user()->id; 
        // echo "user_id: $id \n";

        // Put in database
        //$todo = $request->user()->todos()->create($fields);
        $todo = Todo::create($fields);
  
        // return ['todo'=> $todo, 'user' => $todo->user];
        return $todo->load('user');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        //
        return $todo;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Todo $todo)
    {
       // Check policy modify, $user is passed via Sanctum
        Gate::authorize('modify',$todo);

        $fields = $request->validate([
            'title' => 'required|max:255',
            'description' => 'string',
            'priority' => 'integer|min:1|max:5',
            'completed' => 'boolean'
        ]);
        // Put in database
        $todo->update($fields);
        // return ['todo'=> $todo, 'user' => $todo->user];
        return $todo->load('user');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        // Check policy modify, $user is passed
        Gate::authorize('modify',$todo);
        
        $todo->delete();
        return [ 'message' => 'The todo item was deleted'];
    }
}
