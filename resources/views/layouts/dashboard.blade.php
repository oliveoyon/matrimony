@extends('layouts.app')

@section('content')
<section class="section">
    <div class="container">
        <div class="dashboard-layout">

            <!-- SIDEBAR -->
            @include('partials.dashboard.sidebar')

            <!-- MAIN CONTENT -->
            <div class="dashboard-main">
                @yield('dashboard-content')
            </div>

        </div>
    </div>
</section>
@endsection