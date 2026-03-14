@extends('layouts.admin')

@php
    $title = 'Create Testimonial';
    $header = 'Create Testimonial';
@endphp

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">New Testimonial</h3>
        </div>
        <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.testimonials._form')
        </form>
    </div>
@endsection

