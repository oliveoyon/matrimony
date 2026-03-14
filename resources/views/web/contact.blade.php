@extends('layouts.app')

@section('content')
<section class="section">
    <div class="container">
        <div class="page-header text-center" style="margin-bottom:50px;">
            <h1 class="gradient-text" style="font-size:36px;">Contact Us</h1>
            <p class="sub-text" style="font-size:16px; color:#555; max-width:640px; margin:0 auto;">
                Reach us through phone, WhatsApp, email, or social channels. We are here to assist you.
            </p>
        </div>

        <div class="contact-grid">
            <div class="contact-left">
                <div class="contact-card modern-card">
                    <h3>Office 1</h3>
                    <p><i class="fas fa-map-marker-alt"></i> {{ $generalSettings->address ?? 'Dhaka, Bangladesh' }}</p>
                    <p><i class="fas fa-phone"></i> {{ $generalSettings->phone ?? '+880123456' }}</p>
                    <p><i class="fas fa-envelope"></i> {{ $generalSettings->email ?? 'info@matrimony.com' }}</p>

                    @if (!empty($generalSettings?->whatsapp))
                        <p>
                            <i class="fab fa-whatsapp"></i>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $generalSettings->whatsapp) }}" target="_blank" rel="noopener">
                                {{ $generalSettings->whatsapp }}
                            </a>
                        </p>
                    @endif

                    @if (!empty($generalSettings?->linkedin))
                        <p><i class="fab fa-linkedin"></i> <a href="{{ $generalSettings->linkedin }}" target="_blank" rel="noopener">LinkedIn</a></p>
                    @endif

                    @if (!empty($generalSettings?->fb))
                        <p><i class="fab fa-facebook"></i> <a href="{{ $generalSettings->fb }}" target="_blank" rel="noopener">Facebook</a></p>
                    @endif

                    @if (!empty($generalSettings?->twitter))
                        <p><i class="fab fa-twitter"></i> <a href="{{ $generalSettings->twitter }}" target="_blank" rel="noopener">Twitter</a></p>
                    @endif
                </div>

                <div class="contact-card modern-card">
                    <h3>Office 2</h3>
                    <p><i class="fas fa-map-marker-alt"></i> {{ $generalSettings->address ?? 'Dhaka, Bangladesh' }}</p>
                    <p><i class="fas fa-phone"></i> {{ $generalSettings->phone2 ?? ($generalSettings->phone ?? '+880123456') }}</p>
                    <p><i class="fas fa-envelope"></i> {{ $generalSettings->email ?? 'info@matrimony.com' }}</p>

                    @if (!empty($generalSettings?->whatsapp))
                        <p>
                            <i class="fab fa-whatsapp"></i>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $generalSettings->whatsapp) }}" target="_blank" rel="noopener">
                                {{ $generalSettings->whatsapp }}
                            </a>
                        </p>
                    @endif

                    @if (!empty($generalSettings?->linkedin))
                        <p><i class="fab fa-linkedin"></i> <a href="{{ $generalSettings->linkedin }}" target="_blank" rel="noopener">LinkedIn</a></p>
                    @endif

                    @if (!empty($generalSettings?->fb))
                        <p><i class="fab fa-facebook"></i> <a href="{{ $generalSettings->fb }}" target="_blank" rel="noopener">Facebook</a></p>
                    @endif
                </div>
            </div>

            <div class="contact-right">
                <div class="contact-card modern-card">
                    <h3>Send Us a Message</h3>
                    @if (session('success'))
                        <div style="background:#dcfce7;color:#166534;padding:10px;border-radius:8px;margin-bottom:12px;border:1px solid #bbf7d0;">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div style="background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px;margin-bottom:12px;border:1px solid #fecaca;">
                            <ul style="margin:0;padding-left:18px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.query.store') }}" method="POST">
                        @csrf
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Your Name" required>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Your Email" required>
                        <div class="contact-form-grid">
                            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Your Phone Number" required>
                            <input type="number" name="age" value="{{ old('age') }}" placeholder="Your Age" min="18" max="100" required>
                        </div>
                        <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Subject" required>
                        <textarea name="message" rows="5" placeholder="Your Message" required>{{ old('message') }}</textarea>
                        <button type="submit" class="btn">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .contact-form-grid {
        display: grid;
        grid-template-columns: 1fr 160px;
        gap: 15px;
    }

    @media(max-width: 640px) {
        .contact-form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush
