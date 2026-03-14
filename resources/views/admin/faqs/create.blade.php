@extends('layouts.admin')

@php
    $title = 'Create FAQ';
    $header = 'Create FAQ';
@endphp

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">New FAQ</h3>
        </div>
        <form action="{{ route('admin.faqs.store') }}" method="POST">
            @csrf
            @include('admin.faqs._form')
        </form>
    </div>
@endsection

