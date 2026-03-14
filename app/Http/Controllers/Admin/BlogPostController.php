<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function index(): View
    {
        $posts = BlogPost::with(['category', 'tags'])->latest()->paginate(20);

        return view('admin.blog.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.blog.posts.create', [
            'categories' => BlogCategory::orderBy('name')->get(),
            'tags' => BlogTag::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['slug'] = $this->buildUniqueSlug($data['title']);
        $data['published_at'] = $data['is_published'] ? ($data['published_at'] ?? now()) : null;

        if ($request->hasFile('feature_image')) {
            $data['feature_image'] = $request->file('feature_image')->store('blog/feature-images', 'public');
        }

        $tagIds = $data['tags'] ?? [];
        unset($data['tags']);

        $post = BlogPost::create($data);
        $post->tags()->sync($tagIds);

        return redirect()->route('admin.blog-posts.index')->with('success', 'Blog post created successfully.');
    }

    public function edit(BlogPost $blogPost): View
    {
        return view('admin.blog.posts.edit', [
            'blogPost' => $blogPost->load('tags'),
            'categories' => BlogCategory::orderBy('name')->get(),
            'tags' => BlogTag::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, BlogPost $blogPost): RedirectResponse
    {
        $data = $this->validateData($request, $blogPost->id);
        $slugBase = Str::slug($data['title']);
        if ($slugBase !== $blogPost->slug) {
            $data['slug'] = $this->buildUniqueSlug($data['title'], $blogPost->id);
        }

        $data['published_at'] = $data['is_published'] ? ($data['published_at'] ?? ($blogPost->published_at ?? now())) : null;

        if ($request->hasFile('feature_image')) {
            $newImage = $request->file('feature_image')->store('blog/feature-images', 'public');
            if ($blogPost->feature_image && Storage::disk('public')->exists($blogPost->feature_image)) {
                Storage::disk('public')->delete($blogPost->feature_image);
            }
            $data['feature_image'] = $newImage;
        }

        $tagIds = $data['tags'] ?? [];
        unset($data['tags']);

        $blogPost->update($data);
        $blogPost->tags()->sync($tagIds);

        return redirect()->route('admin.blog-posts.index')->with('success', 'Blog post updated successfully.');
    }

    public function destroy(BlogPost $blogPost): RedirectResponse
    {
        if ($blogPost->feature_image && Storage::disk('public')->exists($blogPost->feature_image)) {
            Storage::disk('public')->delete($blogPost->feature_image);
        }

        $blogPost->tags()->detach();
        $blogPost->delete();

        return back()->with('success', 'Blog post deleted successfully.');
    }

    public function uploadEditorImage(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ]);

        $path = $request->file('file')->store('blog/content-images', 'public');

        return response()->json([
            'url' => Storage::url($path),
        ]);
    }

    private function validateData(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'category_id' => ['required', Rule::exists('blog_categories', 'id')],
            'title' => ['required', 'string', 'max:200'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'content' => ['required', 'string'],
            'feature_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'tags' => ['nullable', 'array'],
            'tags.*' => [Rule::exists('blog_tags', 'id')],
        ]) + [
            'is_published' => $request->boolean('is_published'),
        ];
    }

    private function buildUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;

        while (BlogPost::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
