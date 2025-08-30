<?php

namespace App\Http\Controllers\Post;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Requests\PostCreateRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Post;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class PostController
{

    public function index(Request $request): Response{
        return Inertia::render('Welcome', [
            'posts' => Post::with('user')->get(),
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            'laravelVersion' => Application::VERSION,
            'phpVersion' => PHP_VERSION,
        ]);

    }

    /**
     * Display the add post form.
     */
    public function add(Request $request): Response
    {
        return Inertia::render('Post/Create');
    }
    /**
     * Create post.
     */
    public function create(PostCreateRequest $request): RedirectResponse
    {
        $post = new Post();
        $post->fill($request->validated());
        $post->user_id =auth()->id();


        $post->save();

        return Redirect::route('welcome');
    }

}