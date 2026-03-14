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
        <div class="form-group col-md-9">
            <label for="question">Question</label>
            <input type="text" id="question" name="question" class="form-control" value="{{ old('question', $faq->question ?? '') }}" required>
        </div>
        <div class="form-group col-md-3">
            <label for="sort_order">Sort Order</label>
            <input type="number" min="0" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $faq->sort_order ?? 0) }}">
            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" value="1" id="is_active" name="is_active" {{ old('is_active', $faq->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Active</label>
            </div>
        </div>
    </div>

    <div class="form-group">
        <label for="answer">Answer</label>
        <textarea id="answer" name="answer" rows="6" class="form-control" required>{{ old('answer', $faq->answer ?? '') }}</textarea>
    </div>
</div>

<div class="card-footer">
    <button type="submit" class="btn btn-primary">{{ isset($faq) ? 'Update' : 'Save' }}</button>
    <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">Back</a>
</div>

