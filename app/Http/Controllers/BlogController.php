<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        return $this->listing($request);
    }

    public function category(Request $request, string $category): View
    {
        $categoryName = BlogPost::query()
            ->where('is_published', true)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->first(fn (string $name) => Str::slug($name) === $category);

        abort_unless($categoryName, 404);

        return $this->listing($request, $categoryName);
    }

    private function listing(Request $request, ?string $selectedCategory = null): View
    {
        $categories = BlogPost::query()
            ->where('is_published', true)
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $baseQuery = BlogPost::query()
            ->where('is_published', true)
            ->when(filled($selectedCategory), fn ($query) => $query->where('category', $selectedCategory))
            ->orderByDesc('published_at')
            ->orderByDesc('created_at');

        $featuredPost = (clone $baseQuery)->first();
        $posts = $featuredPost
            ? $baseQuery->whereKeyNot($featuredPost->getKey())->paginate(9)->withQueryString()
            : $baseQuery->paginate(9)->withQueryString();

        return view('blog.index', compact('categories', 'featuredPost', 'posts', 'selectedCategory'));
    }

    public function show(string $category, string $slug): View
    {
        $post = BlogPost::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        abort_unless(Str::slug((string) $post->category) === $category, 404);

        $relatedPosts = BlogPost::query()
            ->where('is_published', true)
            ->where('id', '!=', $post->id)
            ->when($post->category, fn ($query) => $query->where('category', $post->category))
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('blog.show', compact('post', 'relatedPosts'));
    }
}
