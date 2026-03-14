<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuccessStory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SuccessStoryController extends Controller
{
    public function index(): View
    {
        $stories = SuccessStory::latest()->paginate(20);

        return view('admin.success-stories.index', compact('stories'));
    }

    public function create(): View
    {
        return view('admin.success-stories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['slug'] = $this->buildUniqueSlug($data['title']);
        $data['published_at'] = $data['is_published'] ? ($data['published_at'] ?? now()) : null;

        if ($request->hasFile('feature_image')) {
            $data['feature_image'] = $request->file('feature_image')->store('success-stories/feature-images', 'public');
        }

        SuccessStory::create($data);

        return redirect()->route('admin.success-stories.index')
            ->with('success', 'Success story created successfully.');
    }

    public function edit(SuccessStory $successStory): View
    {
        return view('admin.success-stories.edit', compact('successStory'));
    }

    public function update(Request $request, SuccessStory $successStory): RedirectResponse
    {
        $data = $this->validateData($request, $successStory->id);
        $slugBase = Str::slug($data['title']);
        if ($slugBase !== $successStory->slug) {
            $data['slug'] = $this->buildUniqueSlug($data['title'], $successStory->id);
        }

        $data['published_at'] = $data['is_published']
            ? ($data['published_at'] ?? ($successStory->published_at ?? now()))
            : null;

        if ($request->hasFile('feature_image')) {
            $newImage = $request->file('feature_image')->store('success-stories/feature-images', 'public');
            if ($successStory->feature_image && Storage::disk('public')->exists($successStory->feature_image)) {
                Storage::disk('public')->delete($successStory->feature_image);
            }
            $data['feature_image'] = $newImage;
        }

        $successStory->update($data);

        return redirect()->route('admin.success-stories.index')
            ->with('success', 'Success story updated successfully.');
    }

    public function destroy(SuccessStory $successStory): RedirectResponse
    {
        if ($successStory->feature_image && Storage::disk('public')->exists($successStory->feature_image)) {
            Storage::disk('public')->delete($successStory->feature_image);
        }

        $successStory->delete();

        return back()->with('success', 'Success story deleted successfully.');
    }

    public function uploadEditorImage(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ]);

        $path = $request->file('file')->store('success-stories/content-images', 'public');

        return response()->json([
            'url' => Storage::url($path),
        ]);
    }

    private function validateData(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'excerpt' => ['nullable', 'string', 'max:800'],
            'content' => ['required', 'string'],
            'feature_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'location' => ['nullable', 'string', 'max:180'],
            'married_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'slug' => [
                'nullable',
                'string',
                Rule::unique('success_stories', 'slug')->ignore($id),
            ],
        ]) + [
            'is_published' => $request->boolean('is_published'),
        ];
    }

    private function buildUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;

        while (SuccessStory::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}

