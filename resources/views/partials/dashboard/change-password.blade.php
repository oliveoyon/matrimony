@extends('layouts.dashboard')

@section('dashboard-content')
<div class="dashboard-section">
    <h3>Change Password</h3>

    @if(session('success'))
        <div style="background:#dcfce7;color:#166534;padding:10px;border-radius:8px;margin-bottom:12px;">
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div style="background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px;margin-bottom:12px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('dashboard.password.update') }}" style="max-width:520px;">
        @csrf
        @method('PUT')

        <div style="margin-bottom:12px;">
            <label for="current_password" style="display:block;margin-bottom:6px;">Current Password</label>
            <input type="password" id="current_password" name="current_password" class="form-input" required>
        </div>

        <div style="margin-bottom:12px;">
            <label for="password" style="display:block;margin-bottom:6px;">New Password</label>
            <input type="password" id="password" name="password" class="form-input" required>
        </div>

        <div style="margin-bottom:12px;">
            <label for="password_confirmation" style="display:block;margin-bottom:6px;">Confirm New Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" required>
        </div>

        <button type="submit" class="btn">Update Password</button>
    </form>
</div>
@endsection
