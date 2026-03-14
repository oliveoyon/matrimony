<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? ($generalSettings->name ?? 'Gulshan Marriage Media BD') }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('css')
</head>

<body id="page-top">
    <div class="topbar">
        <div class="container topbar-flex">
            <div>
                {{ $generalSettings->phone ?? '+880123456' }}
                @if (!empty($generalSettings?->phone2))
                    | {{ $generalSettings->phone2 }}
                @endif
                | {{ $generalSettings->email ?? 'info@matrimony.com' }}
            </div>
            <div>
                @auth
                    <a href="{{ route('dash') }}">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="logout-form" style="display:inline">
                        @csrf
                        <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">Logout</a>
                    </form>
                @else
                    <a href="{{ route('member-login.form') }}">Login</a>
                    <a href="{{ route('register.step1') }}">Register</a>
                @endauth
            </div>
        </div>
    </div>

    <header>
        <div class="container">
            <nav>
                <div class="logo gradient-text">
                    @if (!empty($generalSettings?->logo_url))
                        <img src="{{ $generalSettings->logo_url }}" alt="Logo" style="height:40px;vertical-align:middle;margin-right:8px;">
                    @endif
                    {{ $generalSettings->name ?? 'Gulshan Marriage Media BD' }}
                </div>
                <div class="menu-toggle">&#9776;</div>
                <ul class="menu">
                    <li><a href="{{ route('web.home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="{{ route('members') }}">Members</a></li>
                    <li><a href="{{ route('packages') }}">Packages</a></li>
                    <li><a href="{{ route('success') }}">Success</a></li>
                    <li><a href="{{ route('blogs') }}">Blogs</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    @yield('content')

    <footer class="site-footer">
        <div class="container">
            <div class="footer-brand-row">
                <a href="{{ route('web.home') }}" class="footer-brand">
                    @if (!empty($generalSettings?->logo_url))
                        <img src="{{ $generalSettings->logo_url }}" alt="Logo">
                    @endif
                    <span>{{ $generalSettings->name ?? 'Gulshan Marriage Media BD' }}</span>
                </a>
                <p class="footer-brand-text">
                    Trusted matrimony platform helping families and individuals find meaningful, long-term matches.
                </p>
            </div>

            <div class="footer-grid">
                <div>
                    <h3>Explore</h3>
                    <ul>
                        <li><a href="{{ route('web.home') }}">Home</a></li>
                        <li><a href="{{ route('members') }}">Members</a></li>
                        <li><a href="{{ route('success') }}">Success Stories</a></li>
                        <li><a href="{{ route('blogs') }}">Blogs</a></li>
                    </ul>
                </div>

                <div>
                    <h3>Membership</h3>
                    <ul>
                        <li><a href="{{ route('packages') }}">Packages</a></li>
                        <li><a href="{{ route('packages') }}">Plans & Benefits</a></li>
                        @auth
                            <li><a href="{{ route('dash') }}">Dashboard</a></li>
                        @else
                            <li><a href="{{ route('member-login.form') }}">Member Login</a></li>
                            <li><a href="{{ route('register.step1') }}">Create Profile</a></li>
                        @endauth
                    </ul>
                </div>

                <div>
                    <h3>Company</h3>
                    <ul>
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                        <li><a href="{{ route('blogs') }}">Help Articles</a></li>
                    </ul>
                </div>

                <div>
                    <h3>Contact</h3>
                    <ul>
                        <li>{{ $generalSettings->address ?? 'Dhaka, Bangladesh' }}</li>
                        <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $generalSettings->phone ?? '+880123456') }}">{{ $generalSettings->phone ?? '+880123456' }}</a></li>
                        @if (!empty($generalSettings?->phone2))
                            <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $generalSettings->phone2) }}">{{ $generalSettings->phone2 }}</a></li>
                        @endif
                        <li><a href="mailto:{{ $generalSettings->email ?? 'info@matrimony.com' }}">{{ $generalSettings->email ?? 'info@matrimony.com' }}</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-social">
                @if (!empty($generalSettings?->fb))
                    <a href="{{ $generalSettings->fb }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                @endif
                @if (!empty($generalSettings?->linkedin))
                    <a href="{{ $generalSettings->linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                @endif
                @if (!empty($generalSettings?->twitter))
                    <a href="{{ $generalSettings->twitter }}" target="_blank" rel="noopener" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
                @endif
                @if (!empty($generalSettings?->youtube))
                    <a href="{{ $generalSettings->youtube }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                @endif
                @if (!empty($generalSettings?->instagram))
                    <a href="{{ $generalSettings->instagram }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                @endif
                @if (!empty($generalSettings?->whatsapp))
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $generalSettings->whatsapp) }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                @endif
            </div>

            <div class="copy">
                <span>&copy; {{ date('Y') }} {{ $generalSettings->name ?? 'Modern Matrimony' }}. All rights reserved.</span>
                <a href="#page-top">Back to top</a>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('js')
    <script>
        const toggle = document.querySelector(".menu-toggle");
        const menu = document.querySelector(".menu");

        if (toggle && menu) {
            toggle.onclick = () => {
                menu.classList.toggle("active");
            };
        }

        document.querySelectorAll(".menu > li").forEach((li) => {
            li.addEventListener("click", function() {
                if (window.innerWidth < 992) {
                    this.classList.toggle("open");
                }
            });
        });
    </script>
</body>

</html>
