@extends('layouts.admin')

@php
    $title = 'Create Category';
    $header = 'Create Category';
@endphp

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">New Category</h3>
        </div>
        <form action="{{ route('admin.blog-categories.store') }}" method="POST">
            @csrf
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
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route('admin.blog-categories.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
