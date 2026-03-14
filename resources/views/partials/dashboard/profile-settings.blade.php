@extends('layouts.dashboard')

@section('dashboard-content')
<div class="dashboard-section">
    <h3>Profile Settings</h3>
    @if(session('success'))
        <div style="background:#dcfce7;color:#166534;padding:10px;border-radius:8px;margin-bottom:12px;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div style="background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px;margin-bottom:12px;">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('dashboard.settings.update') }}" style="max-width:700px;">
        @csrf
        @method('PUT')

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div>
                <label>Name</label>
                <input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
            </div>
            <div>
                <label>Phone</label>
                <input type="text" name="phone" class="form-input" value="{{ old('phone', $user->phone) }}" required>
            </div>
            <div>
                <label>Profession</label>
                <input type="text" name="profession" class="form-input" value="{{ old('profession', $user->profile?->profession) }}">
            </div>
            <div>
                <label>City</label>
                <input type="text" name="city" class="form-input" value="{{ old('city', $user->presentAddress?->city) }}">
            </div>
            <div>
                <label>Country</label>
                <input type="text" name="country" class="form-input" value="{{ old('country', $user->presentAddress?->country) }}">
            </div>
            <div style="grid-column:1/-1;">
                <label>About Me</label>
                <textarea name="about_me" rows="4" class="form-input">{{ old('about_me', $user->profile?->about_me) }}</textarea>
            </div>
        </div>

        <button type="submit" class="btn" style="margin-top:12px;">Update Profile</button>
    </form>
</div>
@endsection
