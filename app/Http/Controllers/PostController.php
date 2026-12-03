<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Post;
// use GuzzleHttp\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PostController extends Controller implements HasMiddleware
{

    public static function middleware()
    {
        return [
            new Middleware('auth', except: ['index'])
        ];
    }

    public function create()
    {
        return view('posts.create');
    }

    public function saved(PostRequest $request)
    {
        Post::create([
            'title' => $request->title,
            'name' => $request->name,
            'content' => $request->content,
            'img' => $request->file('img') ? $request->file('img')->store('images', 'public') : '/media/mountain.jpg'
        ]);

        return redirect(route('welcome'));
    }

    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }
}
