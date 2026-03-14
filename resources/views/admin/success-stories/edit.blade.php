@extends('layouts.admin')

@php
    $title = 'Edit Success Story';
    $header = 'Edit Success Story';
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs4.min.css">
@endpush

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">Edit Story</h3>
        </div>
        <form action="{{ route('admin.success-stories.update', $successStory) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.success-stories._form')
        </form>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs4.min.js"></script>
    <script>
        $(function() {
            $('.summernote').summernote({
                height: 320,
                callbacks: {
                    onImageUpload: function(files) {
                        uploadEditorImage(files[0], $(this));
                    }
                }
            });
        });

        function uploadEditorImage(file, $editor) {
            const formData = new FormData();
            formData.append('file', file);
            formData.append('_token', @json(csrf_token()));

            $.ajax({
                url: @json(route('admin.success-stories.editor-image')),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $editor.summernote('insertImage', response.url);
                },
                error: function() {
                    alert('Image upload failed.');
                }
            });
        }
    </script>
@endpush

