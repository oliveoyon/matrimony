@extends('layouts.app')

@section('content')

<section class="section">
    <div class="container">

        <!-- DASHBOARD HERO -->
        <div class="dashboard-hero">
            <h1 class="gradient-text">Welcome, Jane Doe</h1>
            <p>Member ID: #M12345 | Joined: Jan 2026</p>
        </div>

        <!-- DASHBOARD LAYOUT -->
        <div class="dashboard-layout">

            <!-- SIDEBAR -->
            <aside class="dashboard-sidebar">
                <div class="sidebar-card profile-card">
                    <img src="https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e" alt="Profile" class="sidebar-profile-img">
                    <h3>Jane Doe</h3>
                    <p>Age: 26 | Dhaka, Bangladesh</p>
                    <span class="premium-badge">Premium</span>
                </div>

                <div class="sidebar-card">
                    <h3>Dashboard Menu</h3>
                    <ul class="dashboard-links soft-links">
                        <li><a href="#">Dashboard</a></li>
                        <li><a href="#">Purchase History</a></li>
                        <li><a href="#">Gallery</a></li>
                        <li><a href="#">Shortlist</a></li>
                        <li><a href="#">My Interest</a></li>
                        <li><a href="#">Interest Request</a></li>
                        <li><a href="#">Ignored Lists</a></li>
                        <li><a href="#">Messages</a></li>
                        <li><a href="#">Support Tickets</a></li>
                        <li><a href="#">Profile Settings</a></li>
                        <li><a href="#">Change Password</a></li>
                    </ul>
                </div>
            </aside>

            <!-- MAIN CONTENT -->
            <div class="dashboard-main">

                <!-- QUICK STATS -->
                <div class="dashboard-cards">
                    <div class="card stat-card soft-card">
                        <h3>New Matches</h3>
                        <p>12</p>
                    </div>
                    <div class="card stat-card soft-card">
                        <h3>Messages</h3>
                        <p>5</p>
                    </div>
                    <div class="card stat-card soft-card">
                        <h3>Profile Views</h3>
                        <p>78</p>
                    </div>
                    <div class="card stat-card soft-card">
                        <h3>Favorites</h3>
                        <p>8</p>
                    </div>
                </div>

                <!-- RECENT ACTIVITY -->
                <div class="dashboard-section">
                    <h3>Recent Activity</h3>
                    <ul class="activity-list">
                        <li><a href="#">You received a message from John Doe</a> <span>2h ago</span></li>
                        <li><a href="#">Your profile was viewed by Sarah Khan</a> <span>5h ago</span></li>
                        <li><a href="#">New match suggestion: Omar Ali</a> <span>1d ago</span></li>
                    </ul>
                </div>

                <!-- SUGGESTED MATCHES -->
                <div class="dashboard-section">
                    <h3>Suggested Matches</h3>
                    <div class="members">
                        @for($i=0; $i<4; $i++)
                        <div class="member-card">
                            <div class="member-img">
                                <img src="https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e" alt="Member">
                                <div class="online"></div>
                            </div>
                            <div class="member-info">
                                <h4>John Smith</h4>
                                <p>Age: 27 | Dhaka</p>
                                <div class="member-btns">
                                    <a href="#" class="btn btn-outline">View</a>
                                    <a href="#" class="btn btn-outline">Message</a>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection
