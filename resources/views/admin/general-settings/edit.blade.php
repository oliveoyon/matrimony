@extends('layouts.admin')

@php
    $title = 'General Settings';
    $header = 'General Settings';
@endphp

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">Website Information</h3>
        </div>

        <form action="{{ route('admin.general-settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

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
                    <div class="form-group col-md-6">
                        <label for="name">Website Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $setting->name ?? '') }}" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $setting->email ?? '') }}" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="phone">Phone 1 <span class="text-danger">*</span></label>
                        <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $setting->phone ?? '') }}" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="phone2">Phone 2</label>
                        <input type="text" id="phone2" name="phone2" class="form-control @error('phone2') is-invalid @enderror"
                            value="{{ old('phone2', $setting->phone2 ?? '') }}">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="whatsapp">WhatsApp</label>
                        <input type="text" id="whatsapp" name="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror"
                            value="{{ old('whatsapp', $setting->whatsapp ?? '') }}">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="logo">Logo</label>
                        <input type="file" id="logo" name="logo" class="form-control-file @error('logo') is-invalid @enderror"
                            accept=".jpg,.jpeg,.png,.webp,.svg">
                        @if (!empty($setting?->logo_url))
                            <div class="mt-2">
                                <img src="{{ $setting->logo_url }}" alt="Current logo" style="height: 55px;">
                            </div>
                        @endif
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="fb">Facebook URL</label>
                        <input type="url" id="fb" name="fb" class="form-control @error('fb') is-invalid @enderror"
                            value="{{ old('fb', $setting->fb ?? '') }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="linkedin">LinkedIn URL</label>
                        <input type="url" id="linkedin" name="linkedin" class="form-control @error('linkedin') is-invalid @enderror"
                            value="{{ old('linkedin', $setting->linkedin ?? '') }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="twitter">Twitter URL</label>
                        <input type="url" id="twitter" name="twitter" class="form-control @error('twitter') is-invalid @enderror"
                            value="{{ old('twitter', $setting->twitter ?? '') }}">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="youtube">YouTube URL</label>
                        <input type="url" id="youtube" name="youtube" class="form-control @error('youtube') is-invalid @enderror"
                            value="{{ old('youtube', $setting->youtube ?? '') }}">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="instagram">Instagram URL</label>
                        <input type="url" id="instagram" name="instagram" class="form-control @error('instagram') is-invalid @enderror"
                            value="{{ old('instagram', $setting->instagram ?? '') }}">
                    </div>
                </div>

                <div class="form-group mb-0">
                    <label for="address">Address <span class="text-danger">*</span></label>
                    <textarea id="address" name="address" rows="4"
                        class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $setting->address ?? '') }}</textarea>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Update Settings</button>
            </div>
        </form>
    </div>
@endsection
