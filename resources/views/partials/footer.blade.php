<footer class="footer">
    <div class="container">
        <div style="display: flex; flex-direction: column; align-items: center; gap: 1rem;">
            <nav class="footer-nav">
                <a href="{{ route('home') }}" class="footer-link">Home</a>
                <a href="{{ route('about') }}" class="footer-link">About</a>
                <a href="{{ route('experience') }}" class="footer-link">Experience</a>
                <a href="{{ route('projects') }}" class="footer-link">Projects</a>
                <a href="{{ route('contact') }}" class="footer-link">Contact</a>
            </nav>
            <p class="text-text-muted" style="font-size: 0.75rem; text-align: center;">
                &copy; {{ date('Y') }} Muhammad Reyka Agastya Divaputra. All rights reserved.
            </p>
        </div>
    </div>
</footer>
