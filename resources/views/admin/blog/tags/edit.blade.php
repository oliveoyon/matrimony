@extends('layouts.admin')

@php
    $title = 'Edit Tag';
    $header = 'Edit Tag';
@endphp

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">Edit Tag</h3>
        </div>
        <form action="{{ route('admin.blog-tags.update', $blogTag) }}" method="POST">
            @csrf
            @method('PUT')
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

                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $blogTag->name) }}" required>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.blog-tags.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
