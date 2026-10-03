<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\SchoolProfile;
use Illuminate\Http\Request;

class PostController extends Controller
{
    private function getProfile(): SchoolProfile
    {
        return SchoolProfile::first() ?? new SchoolProfile();
    }

    public function index(Request $request)
    {
        $profile = $this->getProfile();
        $query = Post::published()->with('user');

        if ($request->filled('category') && in_array($request->category, ['berita', 'pengumuman', 'artikel'])) {
            $query->where('category', $request->category);
        }

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->q . '%')
                  ->orWhere('content', 'like', '%' . $request->q . '%');
            });
        }

        $posts = $query->paginate(6)->withQueryString();
        $recentAnnouncements = Post::published()->where('category', 'pengumuman')->take(4)->get();

        return view('pages.berita.index', compact('profile', 'posts', 'recentAnnouncements'));
    }

    public function show(string $slug)
    {
        $profile = $this->getProfile();
        $post = Post::published()->where('slug', $slug)->with('user')->firstOrFail();
        $recentPosts = Post::published()->where('id', '!=', $post->id)->take(4)->get();

        return view('pages.berita.show', compact('profile', 'post', 'recentPosts'));
    }
}
