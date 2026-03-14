@php
    $selectedTags = old('tags', isset($blogPost) ? $blogPost->tags->pluck('id')->all() : []);
    $publishedAtValue = old('published_at');
    if (!$publishedAtValue && isset($blogPost) && $blogPost->published_at) {
        $publishedAtValue = $blogPost->published_at->format('Y-m-d\TH:i');
    }
@endphp

<div class="card-body">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-row">
        <div class="form-group col-md-8">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $blogPost->title ?? '') }}" required>
        </div>
        <div class="form-group col-md-4">
            <label for="category_id">Category</label>
            <select name="category_id" id="category_id" class="form-control" required>
                <option value="">Select category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) old('category_id', $blogPost->category_id ?? '') === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group col-md-8">
            <label for="tags">Tags</label>
            <select name="tags[]" id="tags" class="form-control" multiple size="5">
                @foreach ($tags as $tag)
                    <option value="{{ $tag->id }}" {{ in_array($tag->id, $selectedTags) ? 'selected' : '' }}>
                        {{ $tag->name }}
                    </option>
                @endforeach
            </select>
            <small class="text-muted">Hold Ctrl/Cmd to select multiple tags.</small>
        </div>
        <div class="form-group col-md-4">
            <label for="feature_image">Feature Image</label>
            <input type="file" id="feature_image" name="feature_image" class="form-control-file" accept=".jpg,.jpeg,.png,.webp">
            @if (!empty($blogPost?->feature_image_url))
                <div class="mt-2">
                    <img src="{{ $blogPost->feature_image_url }}" alt="Feature image" style="height:60px;">
                </div>
            @endif
        </div>
    </div>

    <div class="form-row">
        <div class="form-group col-md-9">
            <label for="excerpt">Excerpt</label>
            <textarea name="excerpt" id="excerpt" rows="3" class="form-control">{{ old('excerpt', $blogPost->excerpt ?? '') }}</textarea>
        </div>
        <div class="form-group col-md-3">
            <label for="published_at">Publish Date</label>
            <input type="datetime-local" id="published_at" name="published_at" class="form-control" value="{{ $publishedAtValue }}">
            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" value="1" id="is_published" name="is_published" {{ old('is_published', $blogPost->is_published ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_published">Published</label>
            </div>
        </div>
    </div>

    <div class="form-group">
        <label for="content">Content</label>
        <textarea name="content" id="content" class="form-control summernote" rows="10" required>{{ old('content', $blogPost->content ?? '') }}</textarea>
    </div>
</div>

<div class="card-footer">
    <button type="submit" class="btn btn-primary">{{ isset($blogPost) ? 'Update' : 'Save' }}</button>
    <a href="{{ route('admin.blog-posts.index') }}" class="btn btn-secondary">Back</a>
</div>
