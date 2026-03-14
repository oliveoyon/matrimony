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
        <div class="form-group col-md-5">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $testimonial->name ?? '') }}" required>
        </div>
        <div class="form-group col-md-4">
            <label for="subtitle">Subtitle</label>
            <input type="text" id="subtitle" name="subtitle" class="form-control" value="{{ old('subtitle', $testimonial->subtitle ?? '') }}" placeholder="Married 2025 / Dhaka">
        </div>
        <div class="form-group col-md-3">
            <label for="sort_order">Sort Order</label>
            <input type="number" min="0" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group col-md-9">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="4" class="form-control" required>{{ old('message', $testimonial->message ?? '') }}</textarea>
        </div>
        <div class="form-group col-md-3">
            <label for="photo">Photo</label>
            <input type="file" id="photo" name="photo" class="form-control-file" accept=".jpg,.jpeg,.png,.webp">
            @if (!empty($testimonial?->photo_url))
                <div class="mt-2">
                    <img src="{{ $testimonial->photo_url }}" alt="Photo" style="height:70px;width:70px;border-radius:50%;object-fit:cover;">
                </div>
            @endif
            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" value="1" id="is_active" name="is_active" {{ old('is_active', $testimonial->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Active</label>
            </div>
        </div>
    </div>
</div>

<div class="card-footer">
    <button type="submit" class="btn btn-primary">{{ isset($testimonial) ? 'Update' : 'Save' }}</button>
    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">Back</a>
</div>

