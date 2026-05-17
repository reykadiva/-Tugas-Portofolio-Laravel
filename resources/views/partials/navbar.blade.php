<nav class="navbar">
    <div class="container nav-container">
        <a href="{{ route('home') }}" class="nav-logo text-text-primary" style="text-decoration: none;">
            Muhammad <span class="text-accent">Reyka</span>
        </a>

        <!-- Desktop Menu -->
        <ul class="nav-links">
            <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
            <li><a href="{{ route('experience') }}" class="nav-link {{ request()->routeIs('experience') ? 'active' : '' }}">Experience</a></li>
            <li><a href="{{ route('projects') }}" class="nav-link {{ request()->routeIs('projects*') ? 'active' : '' }}">Projects</a></li>
            <li><a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
        </ul>

        <!-- Mobile Toggle -->
        <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle menu">
            <span id="menuIcon"><i data-feather="menu"></i></span>
        </button>
    </div>
</nav>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
    <ul class="mobile-nav-links">
        <li><a href="{{ route('home') }}" class="mobile-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('about') }}" class="mobile-nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
        <li><a href="{{ route('experience') }}" class="mobile-nav-link {{ request()->routeIs('experience') ? 'active' : '' }}">Experience</a></li>
        <li><a href="{{ route('projects') }}" class="mobile-nav-link {{ request()->routeIs('projects*') ? 'active' : '' }}">Projects</a></li>
        <li><a href="{{ route('contact') }}" class="mobile-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
    </ul>
</div>
