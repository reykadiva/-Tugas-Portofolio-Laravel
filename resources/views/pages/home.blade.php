@extends('layouts.frontend')

@section('content')
<div class="container page-section">
    <div style="display: flex; flex-direction: column-reverse; align-items: center; gap: 2.5rem; position: relative;">
        <!-- Background Glow -->
        <div style="position: absolute; top: -50%; right: -20%; width: 600px; height: 600px; background-color: rgba(29, 185, 84, 0.05); border-radius: 50%; filter: blur(100px); pointer-events: none; z-index: -1;"></div>

        <div style="flex: 1; text-align: center;">
            <p class="text-accent animate-fade-in" style="font-weight: 500; text-transform: uppercase; letter-spacing: 2px; font-size: 0.75rem; margin-bottom: 0.75rem;">
                IoT Enthusiast & Full-Stack Developer
            </p>

            <h1 class="hero-title animate-fade-in" style="animation-delay: 0.1s;">
                Muhammad <br />
                <span class="text-text-primary">Reyka Agastya</span>
            </h1>

            <p class="text-text-secondary animate-fade-in" style="font-size: 1.125rem; margin-bottom: 2.5rem; max-width: 42rem; margin-left: auto; margin-right: auto; line-height: 1.625; animation-delay: 0.2s;">
                I build bridges between hardware and software. Specializing in IoT systems, embedded devices, and modern web applications with a focus on performance and impact.
            </p>

            <div class="animate-fade-in" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 1rem; margin-bottom: 3rem; animation-delay: 0.3s;">
                <a href="{{ route('projects') }}" class="btn btn-primary" style="font-size: 1rem; padding: 0.75rem 2rem;">
                    SEE MY WORK
                    <i data-feather="arrow-right" style="width: 18px; height: 18px;"></i>
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline" style="font-size: 1rem; padding: 0.75rem 2rem;">
                    HIRE ME
                </a>
            </div>

            <div class="animate-fade-in" style="display: flex; align-items: center; justify-content: center; gap: 1.5rem; animation-delay: 0.5s;">
                <a href="https://github.com/reykadiva" target="_blank" class="text-text-muted" style="transition: color 0.2s;" onmouseover="this.style.color='var(--color-accent)'" onmouseout="this.style.color='var(--color-text-muted)'">
                    <i data-feather="github" style="width: 22px; height: 22px;"></i>
                </a>
                <a href="https://www.linkedin.com/in/reykaagastya/" target="_blank" class="text-text-muted" style="transition: color 0.2s;" onmouseover="this.style.color='var(--color-accent)'" onmouseout="this.style.color='var(--color-text-muted)'">
                    <i data-feather="linkedin" style="width: 22px; height: 22px;"></i>
                </a>
                <a href="mailto:revka334@gmail.com" class="text-text-muted" style="transition: color 0.2s;" onmouseover="this.style.color='var(--color-accent)'" onmouseout="this.style.color='var(--color-text-muted)'">
                    <i data-feather="mail" style="width: 22px; height: 22px;"></i>
                </a>
            </div>
        </div>

        <div class="animate-fade-in" style="position: relative; flex-shrink: 0; animation-delay: 0.2s;">
            <div style="padding: 1.5rem;">
                <div style="width: 220px; height: 220px; position: relative; border-radius: 50%; z-index: 10;">
                    <img src="{{ asset('images/profile2.jpeg') }}" alt="Muhammad Reyka Agastya" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%; border: 4px solid var(--color-accent); box-shadow: 0 0 20px rgba(29, 185, 84, 0.3); position: relative; z-index: 2;">
                    
                    <!-- Animated Ring -->
                    <div class="animate-spin-slow profile-ring" style="z-index: 1;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="animate-fade-in" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 2rem; margin-top: 4rem; padding-top: 3rem; border-top: 1px solid rgba(255, 255, 255, 0.05); animation-delay: 0.4s;">
        <div style="text-align: center;">
            <div class="text-accent" style="font-size: 1.875rem; font-weight: 700;">1+</div>
            <div class="text-text-muted" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; margin-top: 0.25rem;">Years Experience</div>
        </div>
        <div style="text-align: center;">
            <div class="text-accent" style="font-size: 1.875rem; font-weight: 700;">2+</div>
            <div class="text-text-muted" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; margin-top: 0.25rem;">Projects Built</div>
        </div>
        <div style="text-align: center;">
            <div class="text-accent" style="font-size: 1.875rem; font-weight: 700;">4</div>
            <div class="text-text-muted" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; margin-top: 0.25rem;">Organizations</div>
        </div>
        <div style="text-align: center;">
            <div class="text-accent" style="font-size: 1.875rem; font-weight: 700;">3.67</div>
            <div class="text-text-muted" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; margin-top: 0.25rem;">GPA Score</div>
        </div>
    </div>
</div>

<style>
    @media (min-width: 768px) {
        .page-section > div:first-child { flex-direction: row !important; text-align: left !important; }
        .page-section > div:first-child > div:nth-child(2) { text-align: left !important; }
        .page-section > div:first-child > div:nth-child(2) > p { margin-left: 0 !important; margin-right: 0 !important; }
        .page-section > div:first-child > div:nth-child(2) > div:nth-child(4) { justify-content: flex-start !important; }
        .page-section > div:first-child > div:nth-child(2) > div:nth-child(5) { justify-content: flex-start !important; }
        .page-section > div:first-child > div:last-child > div > div { width: 320px !important; height: 320px !important; }
        .page-section > div:last-child { grid-template-columns: repeat(4, 1fr) !important; }
        .page-section > div:last-child > div { text-align: left !important; }
    }
</style>
@endsection
