<nav class="navbar" id="navbar">

    <div class="nav-container">

        {{-- LOGO --}}
        <a href="#hero" class="logo">
            <img src="{{ asset('images/logo_ascendrix.png') }}"
                class="logo-img" alt="Ascendrix">
            {{-- wordmark & tagline bisa dihapus kalau sudah ada di logo-nya --}}
            <div class="logo-text">
                <span class="logo-wordmark">Ascendrix</span>
                <span class="logo-tagline">Rising Beyond Limits</span>
            </div>
        </a>

        {{-- NAV LINKS --}}
        <ul class="nav-menu">
            <li><a href="#hero" class="nav-link active">Home</a></li>
            <li><a href="#about" class="nav-link">About</a></li>
            <li><a href="#services" class="nav-link">Services</a></li>
            <li><a href="#portfolio" class="nav-link">Portfolio</a></li>
            <li><a href="#contact" class="nav-link">Contact</a></li>
        </ul>
        {{-- THEME TOGGLE --}}
        <button class="theme-toggle" id="theme-toggle" aria-label="Toggle dark/light mode">
            <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
            </svg>
            <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="5"/>
                <line x1="12" y1="1" x2="12" y2="3"/>
                <line x1="12" y1="21" x2="12" y2="23"/>
                <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
                <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                <line x1="1" y1="12" x2="3" y2="12"/>
                <line x1="21" y1="12" x2="23" y2="12"/>
                <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
                <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
            </svg>
        </button>
        {{-- HAMBURGER --}}
        <button class="nav-hamburger" id="nav-hamburger" aria-label="Buka menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
        {{-- CTA --}}
        <a href="#contact" class="nav-btn">
            Start Project
            <span class="nav-btn-arrow">→</span>
        </a>

    </div>

</nav>