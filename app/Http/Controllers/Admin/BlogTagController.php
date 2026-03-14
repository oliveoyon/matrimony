<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogTag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogTagController extends Controller
{
    public function index(): View
    {
        $tags = BlogTag::latest()->paginate(20);

        return view('admin.blog.tags.index', compact('tags'));
    }

    public function create(): View
    {
        return view('admin.blog.tags.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['slug'] = $this->buildUniqueSlug($data['name']);
        BlogTag::create($data);

        return redirect()->route('admin.blog-tags.index')->with('success', 'Tag created successfully.');
    }

    public function edit(BlogTag $blogTag): View
    {
        return view('admin.blog.tags.edit', compact('blogTag'));
    }

    public function update(Request $request, BlogTag $blogTag): RedirectResponse
    {
        $data = $this->validateData($request, $blogTag->id);
        $slugBase = Str::slug($data['name']);
        if ($slugBase !== $blogTag->slug) {
            $data['slug'] = $this->buildUniqueSlug($data['name'], $blogTag->id);
        }

        $blogTag->update($data);

        return redirect()->route('admin.blog-tags.index')->with('success', 'Tag updated successfully.');
    }

    public function destroy(BlogTag $blogTag): RedirectResponse
    {
        if ($blogTag->posts()->exists()) {
            return back()->with('error', 'Cannot delete tag that is assigned to posts.');
        }

        $blogTag->delete();

        return back()->with('success', 'Tag deleted successfully.');
    }

    private function validateData(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('blog_tags', 'name')->ignore($id),
            ],
        ]);
    }

    private function buildUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;

        while (BlogTag::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
