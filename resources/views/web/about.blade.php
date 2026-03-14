@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="about-hero">
    <div class="container">
        <h1 class="gradient-text">About Gulshan Marriage Media</h1>
        <p>Trusted & premium matrimonial service in Bangladesh helping thousands find their life partner.</p>
    </div>
</section>

<!-- ABOUT SECTION -->
<section class="section" style="background:#fff;">
    <div class="container">

        <div class="about-grid">

            <!-- LEFT TEXT -->
            <div>
                <h2 class="gradient-text">Who We Are</h2>
                <p>
                    Gulshan Marriage Media BD is a trusted matrimonial platform dedicated to helping individuals find their perfect life partner. 
                    We focus on secure, genuine and premium matchmaking services.
                </p>

                <p>
                    Our mission is to build meaningful connections through verified profiles, professional support and a respectful environment. 
                    We maintain privacy, quality and authenticity in every step.
                </p>

                <p>
                    Whether you are searching for a life partner for yourself or your family member, our experienced team ensures the best service and success rate.
                </p>

                <div class="about-stats">
                    <div class="stat">
                        <h3>5000+</h3>
                        <span>Registered Members</span>
                    </div>

                    <div class="stat">
                        <h3>1200+</h3>
                        <span>Successful Marriages</span>
                    </div>

                    <div class="stat">
                        <h3>10+</h3>
                        <span>Years Experience</span>
                    </div>
                </div>

                <a href="{{ route('members') }}" class="btn">Browse Members</a>
            </div>

            <!-- RIGHT IMAGE -->
            <div class="about-img">
                <img src="{{ asset('img/3.jpg') }}">
            </div>

        </div>

    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="section" style="background:#f5f7fb;">
    <div class="container">
        <h2 class="gradient-text text-center" style="font-size:32px;margin-bottom:40px;">
            Why Choose Us
        </h2>

        <div class="why-grid">

            <div class="why-card">
                <div class="icon">✔</div>
                <h4>Verified Profiles</h4>
                <p>All profiles are manually verified for authenticity and security.</p>
            </div>

            <div class="why-card">
                <div class="icon">❤</div>
                <h4>Privacy Protected</h4>
                <p>Your personal information is always safe and confidential.</p>
            </div>

            <div class="why-card">
                <div class="icon">👑</div>
                <h4>Premium Service</h4>
                <p>Dedicated support and premium matchmaking assistance.</p>
            </div>

            <div class="why-card">
                <div class="icon">🤝</div>
                <h4>Trusted Agency</h4>
                <p>Thousands of successful marriages and happy families.</p>
            </div>

        </div>
    </div>
</section>

<!-- TEAM -->
<section class="section" style="background:#fff;">
    <div class="container">
        <h2 class="gradient-text text-center" style="font-size:32px;margin-bottom:40px;">
            Meet Our Team
        </h2>

        <div class="team-grid">

            @for($i=1;$i<=4;$i++)
            <div class="team-card">
                <img src="https://randomuser.me/api/portraits/men/{{20+$i}}.jpg">
                <h4>Team Member {{ $i }}</h4>
                <span>Relationship Manager</span>
            </div>
            @endfor

        </div>
    </div>
</section>

@endsection


@push('css')
<style>

/* HERO */
.about-hero{
    background:linear-gradient(rgba(0,0,0,.65),rgba(0,0,0,.65)),
    url('{{ asset('img/5.jpg') }}');
    background-size:cover;
    background-position:center;
    padding:120px 0;
    color:#fff;
    text-align:center;
}
.about-hero h1{font-size:42px;margin-bottom:10px;}
.about-hero p{opacity:.9}

/* GRID */
.about-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:40px;
    align-items:center;
}

.about-img img{
    width:100%;
    border-radius:16px;
    box-shadow:0 15px 40px rgba(0,0,0,.15);
}

.about-grid p{
    color:#555;
    line-height:1.7;
    margin-bottom:14px;
}

/* STATS */
.about-stats{
    display:flex;
    gap:30px;
    margin:20px 0;
}
.stat h3{
    font-size:28px;
    background:linear-gradient(45deg,#16a34a,#0f766e);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}
.stat span{font-size:13px;color:#666}

/* WHY */
.why-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
}
.why-card{
    background:#fff;
    padding:30px;
    border-radius:14px;
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
    transition:.3s;
}
.why-card:hover{transform:translateY(-6px);}
.why-card .icon{
    font-size:26px;
    margin-bottom:12px;
    color:#16a34a;
}
.why-card h4{margin-bottom:6px;}
.why-card p{font-size:13px;color:#666}

/* TEAM */
.team-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
}
.team-card{
    background:#fff;
    padding:25px;
    text-align:center;
    border-radius:14px;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
}
.team-card img{
    width:100px;
    height:100px;
    border-radius:50%;
    object-fit:cover;
    margin-bottom:10px;
}
.team-card span{font-size:13px;color:#888}

/* MOBILE */
@media(max-width:992px){
    .about-grid{grid-template-columns:1fr;}
    .why-grid{grid-template-columns:repeat(2,1fr);}
    .team-grid{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:600px){
    .why-grid,.team-grid{grid-template-columns:1fr;}
}

</style>
@endpush
