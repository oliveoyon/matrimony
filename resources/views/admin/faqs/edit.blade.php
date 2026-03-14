@extends('layouts.admin')

@php
    $title = 'Edit FAQ';
    $header = 'Edit FAQ';
@endphp

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">Edit FAQ</h3>
        </div>
        <form action="{{ route('admin.faqs.update', $faq) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.faqs._form')
        </form>
    </div>
@endsection

