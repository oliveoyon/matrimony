@extends('layouts.admin')

@php
    $title = 'Contact Queries';
    $header = 'Contact Queries';
@endphp

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">Submitted Messages</h3>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Age</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th width="130">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($queries as $query)
                            <tr>
                                <td>{{ $query->created_at?->format('d M Y, h:i A') }}</td>
                                <td>{{ $query->name }}</td>
                                <td>{{ $query->email }}</td>
                                <td>{{ $query->phone ?: '-' }}</td>
                                <td>{{ $query->age ?: '-' }}</td>
                                <td>{{ $query->subject }}</td>
                                <td style="max-width:280px; white-space:pre-wrap;">{{ $query->message }}</td>
                                <td>
                                    @if ($query->is_read)
                                        <span class="badge badge-success">Read</span>
                                    @else
                                        <span class="badge badge-warning">Unread</span>
                                    @endif
                                </td>
                                <td>
                                    @if (! $query->is_read)
                                        <form method="POST" action="{{ route('admin.contact-queries.read', $query) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-primary">Mark Read</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">No contact queries yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $queries->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
@endsection
