<section id="hero" class="hero">

    <div class="hero-glow hero-glow-1"></div>
    <div class="hero-glow hero-glow-2"></div>
    <div class="hero-grid"></div>

    <div class="container">

        <div class="hero-content">
            <h1 class="hero-title">
                <span class="word-rising">RISING</span>
                <span class="word-beyond">BEYOND</span>
                <span class="word-limits">LIMITS</span>
            </h1>
            <p class="hero-description">
                Kami membantu bisnis berkembang melalui website modern,
                UI/UX premium, landing page conversion-focused,
                dan solusi digital yang efektif.
            </p>
            <div class="hero-buttons">
                <a href="#contact" class="btn-primary">Start Project</a>
                <a href="#portfolio" class="btn-secondary">View Works</a>
            </div>
        </div>

        {{-- Desktop: kartu absolute seperti biasa --}}
        <div class="floating-card card-1">
            <img src="{{ asset('images/mockup_landing_page_bisnis.svg') }}">
        </div>
        <div class="floating-card card-2">
            <img src="{{ asset('images/mockup_dashboard_app.svg') }}">
        </div>
        <div class="floating-card card-3">
            <img src="{{ asset('images/mockup_portfolio_creative.svg') }}">
        </div>
        <div class="floating-card card-4">
            <img src="{{ asset('images/mockup_ecommerce_dark.svg') }}">
        </div>

    </div>

    {{-- Mobile: strip scrollable --}}
    <div class="hero-cards-strip">
        <div class="floating-card">
            <img src="{{ asset('images/mockup_landing_page_bisnis.svg') }}">
        </div>
        <div class="floating-card">
            <img src="{{ asset('images/mockup_dashboard_app.svg') }}">
        </div>
        <div class="floating-card">
            <img src="{{ asset('images/mockup_portfolio_creative.svg') }}">
        </div>
        <div class="floating-card">
            <img src="{{ asset('images/mockup_ecommerce_dark.svg') }}">
        </div>
    </div>

</section>