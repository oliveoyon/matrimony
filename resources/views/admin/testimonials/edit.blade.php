@extends('layouts.admin')

@php
    $title = 'Edit Testimonial';
    $header = 'Edit Testimonial';
@endphp

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">Edit Testimonial</h3>
        </div>
        <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.testimonials._form')
        </form>
    </div>
@endsection

