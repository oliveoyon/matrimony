@php
    $publishedAtValue = old('published_at');
    if (!$publishedAtValue && isset($successStory) && $successStory->published_at) {
        $publishedAtValue = $successStory->published_at->format('Y-m-d\TH:i');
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
            <label for="title">Story Title</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $successStory->title ?? '') }}" required>
        </div>
        <div class="form-group col-md-4">
            <label for="feature_image">Feature Image</label>
            <input type="file" id="feature_image" name="feature_image" class="form-control-file" accept=".jpg,.jpeg,.png,.webp">
            @if (!empty($successStory?->feature_image_url))
                <div class="mt-2">
                    <img src="{{ $successStory->feature_image_url }}" alt="Feature image" style="height:60px;">
                </div>
            @endif
        </div>
    </div>

    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="location">Location</label>
            <input type="text" id="location" name="location" class="form-control" value="{{ old('location', $successStory->location ?? '') }}" placeholder="Dhaka, Bangladesh">
        </div>
        <div class="form-group col-md-3">
            <label for="married_at">Married Date</label>
            <input type="date" id="married_at" name="married_at" class="form-control" value="{{ old('married_at', isset($successStory) && $successStory->married_at ? $successStory->married_at->format('Y-m-d') : '') }}">
        </div>
        <div class="form-group col-md-3">
            <label for="published_at">Publish Date</label>
            <input type="datetime-local" id="published_at" name="published_at" class="form-control" value="{{ $publishedAtValue }}">
            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" value="1" id="is_published" name="is_published" {{ old('is_published', $successStory->is_published ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_published">Published</label>
            </div>
        </div>
    </div>

    <div class="form-group">
        <label for="excerpt">Short Excerpt</label>
        <textarea name="excerpt" id="excerpt" rows="3" class="form-control" placeholder="Short summary for cards/listing...">{{ old('excerpt', $successStory->excerpt ?? '') }}</textarea>
    </div>

    <div class="form-group">
        <label for="content">Story Content</label>
        <textarea name="content" id="content" class="form-control summernote" rows="10" required>{{ old('content', $successStory->content ?? '') }}</textarea>
    </div>
</div>

<div class="card-footer">
    <button type="submit" class="btn btn-primary">{{ isset($successStory) ? 'Update' : 'Save' }}</button>
    <a href="{{ route('admin.success-stories.index') }}" class="btn btn-secondary">Back</a>
</div>

