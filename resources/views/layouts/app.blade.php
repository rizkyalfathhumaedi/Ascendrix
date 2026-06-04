<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ascendrix - Rising Beyond Limits</title>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
    <link rel="stylesheet" href="{{ asset('css/services.css') }}">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

    <style>
        /* ===== LOADING SCREEN ===== */
        #ascendrix-loader {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: #080810;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 28px;
            transition: opacity 0.6s ease, visibility 0.6s ease;
            font-family: 'Inter', sans-serif;
            overflow: hidden;
        }

        #ascendrix-loader.hide {
            opacity: 0;
            visibility: hidden;
        }

        /* Background glow effects */
        .loader-glow {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }
        .loader-glow-1 {
            width: 500px; height: 500px;
            background: radial-gradient(circle, #7c3aed14 0%, transparent 70%);
            top: -150px; left: -150px;
        }
        .loader-glow-2 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, #ec489918 0%, transparent 70%);
            bottom: -100px; right: -100px;
        }
        .loader-glow-3 {
            width: 300px; height: 300px;
            background: radial-gradient(circle, #38bdf812 0%, transparent 70%);
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
        }

        /* Logo container */
        .loader-logo-wrap {
            position: relative;
            width: 120px;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: loaderFadeUp 0.6s ease both;
        }

        /* Orbit rings */
        .orbit-ring {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            border: 1.5px solid transparent;
            border-top-color: #60a5fa;
            border-right-color: #a78bfa30;
            animation: loaderSpin 1.4s linear infinite;
        }
        .orbit-ring-2 {
            position: absolute;
            inset: 12px;
            border-radius: 50%;
            border: 1.5px solid transparent;
            border-bottom-color: #ec4899;
            border-left-color: #a78bfa30;
            animation: loaderSpin 1s linear infinite reverse;
        }
        .orbit-ring-3 {
            position: absolute;
            inset: -12px;
            border-radius: 50%;
            border: 0.5px solid #ffffff08;
            border-top-color: #a78bfa20;
            animation: loaderSpin 2.5s linear infinite;
        }

        @keyframes loaderSpin {
            to { transform: rotate(360deg); }
        }

        /* Logo image */
        .loader-logo-img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            position: relative;
            z-index: 1;
            animation: loaderPulse 2s ease-in-out infinite;
        }

        @keyframes loaderPulse {
            0%, 100% { transform: scale(1); filter: drop-shadow(0 0 8px #7c3aed40); }
            50% { transform: scale(1.04); filter: drop-shadow(0 0 18px #7c3aed70); }
        }

        /* Brand text */
        .loader-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            animation: loaderFadeUp 0.7s ease 0.25s both;
            opacity: 0;
        }
        .loader-brand-name {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #c4b5fd 0%, #818cf8 45%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 0.05em;
        }
        .loader-tagline {
            font-size: 11px;
            letter-spacing: 0.22em;
            color: #4b5563;
            text-transform: uppercase;
        }

        /* Progress bar */
        .loader-progress-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            animation: loaderFadeUp 0.7s ease 0.5s both;
            opacity: 0;
        }
        .loader-progress-track {
            width: 220px;
            height: 2px;
            background: #ffffff0c;
            border-radius: 99px;
            overflow: hidden;
        }
        .loader-progress-fill {
            height: 100%;
            width: 0%;
            border-radius: 99px;
            background: linear-gradient(90deg, #7c3aed, #818cf8, #ec4899);
            transition: width 0.1s linear;
        }
        .loader-pct {
            font-size: 11px;
            color: #374151;
            letter-spacing: 0.06em;
            font-variant-numeric: tabular-nums;
        }

        @keyframes loaderFadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Main content hidden until loader done */
        #main-content {
            opacity: 0;
            transition: opacity 0.6s ease;
        }
        #main-content.show {
            opacity: 1;
        }

        /* ===== FLOATING BUTTONS ===== */
        .fb-wrap {
            position: fixed;
            bottom: 28px;
            right: 24px;
            z-index: 9998;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
            font-family: 'Inter', sans-serif;
            animation: floatEntrance 0.5s ease 1s both;
        }
        @keyframes floatEntrance {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fb-options {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
            overflow: hidden;
            max-height: 0;
            opacity: 0;
            transform: translateY(10px);
            transition: max-height 0.35s ease, opacity 0.3s ease, transform 0.3s ease;
        }
        .fb-options.open {
            max-height: 300px;
            opacity: 1;
            transform: translateY(0);
        }
        .fb-option {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .fb-label {
            background: #111118;
            color: #e5e7eb;
            font-size: 12px;
            font-weight: 500;
            padding: 5px 14px;
            border-radius: 99px;
            border: 0.5px solid rgba(255,255,255,0.1);
            white-space: nowrap;
        }
        .fb-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: transform 0.2s ease;
        }
        .fb-option:hover .fb-icon { transform: scale(1.1); }
        .fb-icon svg { width: 22px; height: 22px; }
        .fb-icon-wa { background: #25d366; }
        .fb-icon-ig { background: linear-gradient(135deg, #f58529, #dd2a7b, #8134af); }
        .fb-icon-tt { background: #000000; border: 1.5px solid #333; }
        .fb-trigger {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6535c8, #2cb8f5);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 18px rgba(101, 53, 200, 0.45);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            border: none;
            outline: none;
            position: relative;
        }
        .fb-trigger:hover {
            transform: scale(1.08);
            box-shadow: 0 6px 24px rgba(101, 53, 200, 0.6);
        }
        .fb-trigger .icon-q,
        .fb-trigger .icon-x {
            position: absolute;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .fb-trigger .icon-x { opacity: 0; transform: rotate(-45deg) scale(0.7); }
        .fb-trigger.open .icon-q { opacity: 0; transform: rotate(45deg) scale(0.7); }
        .fb-trigger.open .icon-x { opacity: 1; transform: rotate(0deg) scale(1); }
        .fb-trigger::after {
            content: '';
            position: absolute;
            width: 54px;
            height: 54px;
            border-radius: 50%;
            border: 2px solid rgba(101, 53, 200, 0.5);
            animation: fbPulse 2s ease-out infinite;
        }
        @keyframes fbPulse {
            0%   { transform: scale(1); opacity: 0.7; }
            100% { transform: scale(1.8); opacity: 0; }
        }

        /* ===== TOOLTIP ===== */
        .fb-trigger::before {
            content: attr(data-tooltip);
            position: absolute;
            right: calc(100% + 12px);
            top: 50%;
            transform: translateY(-50%) translateX(6px);
            background: #111118;
            color: #e5e7eb;
            font-size: 12px;
            font-weight: 500;
            padding: 5px 14px;
            border-radius: 99px;
            border: 0.5px solid rgba(255,255,255,0.1);
            white-space: nowrap;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .fb-trigger:hover::before {
            opacity: 1;
            transform: translateY(-50%) translateX(0);
        }
        /* Sembunyikan tooltip kalau menu sudah terbuka */
        .fb-trigger.open::before {
            opacity: 0 !important;
        }
    </style>

    {{-- Theme init — harus di <head> agar tidak flash --}}
    <script>
        (function() {
            const theme = localStorage.getItem('ascendrix-theme') || 'dark';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
</head>
<body>

    {{-- ===== LOADING SCREEN ===== --}}
    <div id="ascendrix-loader" role="status" aria-label="Loading Ascendrix">
        <div class="loader-glow loader-glow-1"></div>
        <div class="loader-glow loader-glow-2"></div>
        <div class="loader-glow loader-glow-3"></div>

        {{-- Logo dengan orbit ring --}}
        <div class="loader-logo-wrap">
            <div class="orbit-ring-3"></div>
            <div class="orbit-ring"></div>
            <div class="orbit-ring-2"></div>
            <img
                src="{{ asset('images/logo_ascendrix.png') }}"
                alt="Ascendrix"
                class="loader-logo-img"
            >
        </div>

        {{-- Nama brand --}}
        <div class="loader-brand">
            <div class="loader-brand-name">Ascendrix</div>
            <div class="loader-tagline">Rising Beyond Limits</div>
        </div>

        {{-- Progress bar --}}
        <div class="loader-progress-wrap">
            <div class="loader-progress-track">
                <div class="loader-progress-fill" id="loader-bar"></div>
            </div>
            <div class="loader-pct" id="loader-pct">0%</div>
        </div>
    </div>

    {{-- ===== KONTEN UTAMA ===== --}}
    <div id="main-content">
        @yield('content')
    </div>

    {{-- ===== FLOATING BUTTONS ===== --}}
    <div class="fb-wrap">
        <div class="fb-options" id="fb-options">

            {{-- WhatsApp --}}
            <a href="https://wa.me/628XXXXXXXXXX?text=Halo%20Ascendrix%2C%20saya%20ingin%20konsultasi%20project"
               target="_blank" rel="noopener noreferrer"
               class="fb-option" aria-label="Chat di WhatsApp">
                <span class="fb-label">WhatsApp</span>
                <div class="fb-icon fb-icon-wa">
                    <svg viewBox="0 0 24 24" fill="white">
                        <path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.978-1.418A9.956 9.956 0 0012 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18a7.94 7.94 0 01-4.063-1.115l-.29-.174-3.007.857.844-3.075-.19-.307A7.96 7.96 0 014 12c0-4.411 3.589-8 8-8s8 3.589 8 8-3.589 8-8 8zm4.406-5.844c-.242-.121-1.43-.705-1.651-.786-.222-.08-.383-.12-.544.12-.16.242-.624.787-.765.948-.14.16-.282.18-.524.06-.242-.12-1.022-.376-1.946-1.198-.72-.64-1.206-1.43-1.347-1.672-.14-.242-.015-.373.106-.493.108-.108.242-.282.363-.423.12-.14.16-.242.242-.403.08-.16.04-.302-.02-.423-.06-.12-.544-1.31-.745-1.793-.196-.47-.396-.406-.544-.414l-.463-.008c-.16 0-.423.06-.645.302-.222.242-.847.828-.847 2.019s.867 2.34.988 2.502c.12.16 1.707 2.607 4.136 3.654.578.25 1.03.399 1.381.51.58.184 1.109.158 1.527.096.466-.07 1.43-.585 1.632-1.15.2-.564.2-1.048.14-1.15-.06-.1-.222-.16-.463-.282z"/>
                    </svg>
                </div>
            </a>

            {{-- Instagram --}}
            <a href="https://instagram.com/USERNAME_IG_KAMU"
               target="_blank" rel="noopener noreferrer"
               class="fb-option" aria-label="Follow di Instagram">
                <span class="fb-label">Instagram</span>
                <div class="fb-icon fb-icon-ig">
                    <svg viewBox="0 0 24 24" fill="none">
                        <rect x="2" y="2" width="20" height="20" rx="5.5" stroke="white" stroke-width="1.8"/>
                        <circle cx="12" cy="12" r="4.5" stroke="white" stroke-width="1.8"/>
                        <circle cx="17.5" cy="6.5" r="1" fill="white"/>
                    </svg>
                </div>
            </a>

            {{-- TikTok --}}
            <a href="https://tiktok.com/@USERNAME_TIKTOK_KAMU"
               target="_blank" rel="noopener noreferrer"
               class="fb-option" aria-label="Follow di TikTok">
                <span class="fb-label">TikTok</span>
                <div class="fb-icon fb-icon-tt">
                    <svg viewBox="0 0 24 24" fill="white">
                        <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.34 6.34 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.18 8.18 0 004.79 1.54V6.78a4.85 4.85 0 01-1.03-.09z"/>
                    </svg>
                </div>
            </a>

        </div>

        <button class="fb-trigger" id="fb-trigger" data-tooltip="Hubungi Kami" aria-label="Hubungi Kami" aria-expanded="false">
            <span class="icon-q">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </span>
            <span class="icon-x">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </span>
        </button>
    </div>

    {{-- JS --}}
    <script src="{{ asset('js/navbar.js') }}"></script>
    <script src="{{ asset('js/animations.js') }}"></script>
    <script src="{{ asset('js/services.js') }}"></script>
    <script src="{{ asset('js/portfolio.js') }}"></script>

    {{-- Loader script --}}
    <script>
        (function () {
            const loader  = document.getElementById('ascendrix-loader');
            const bar     = document.getElementById('loader-bar');
            const pct     = document.getElementById('loader-pct');
            const content = document.getElementById('main-content');

            let progress = 0;

            // Animasi progress bar (simulasi loading)
            const interval = setInterval(() => {
                // Naik cepat di awal, lalu melambat
                const step = progress < 40 ? 2.5 : progress < 75 ? 1.2 : 0.5;
                progress = Math.min(progress + step, 92); // berhenti di 92 dulu
                bar.style.width = progress + '%';
                pct.textContent = Math.round(progress) + '%';
            }, 60);

            // Ketika semua asset selesai dimuat
            window.addEventListener('load', () => {
                clearInterval(interval);

                // Langsung tembak ke 100%
                progress = 100;
                bar.style.width = '100%';
                pct.textContent = '100%';

                // Tunggu sebentar lalu sembunyikan loader
                setTimeout(() => {
                    loader.classList.add('hide');
                    content.classList.add('show');

                    // Hapus loader dari DOM setelah transisi selesai
                    setTimeout(() => loader.remove(), 700);
                }, 400);
            });

            // Fallback: paksa hide loader setelah 6 detik
            // (antisipasi jika ada asset yang gagal load)
            setTimeout(() => {
                if (!loader.classList.contains('hide')) {
                    clearInterval(interval);
                    loader.classList.add('hide');
                    content.classList.add('show');
                    setTimeout(() => loader.remove(), 700);
                }
            }, 6000);
        })();
    </script>

    {{-- ✅ Floating button script — di sini elemen sudah ada di DOM --}}
    <script>
        (function () {
            const trigger = document.getElementById('fb-trigger');
            const options = document.getElementById('fb-options');
            let open = false;

            trigger.addEventListener('click', () => {
                open = !open;
                trigger.classList.toggle('open', open);
                options.classList.toggle('open', open);
                trigger.setAttribute('aria-expanded', open);
            });

            document.addEventListener('click', (e) => {
                if (open && !e.target.closest('.fb-wrap')) {
                    open = false;
                    trigger.classList.remove('open');
                    options.classList.remove('open');
                    trigger.setAttribute('aria-expanded', false);
                }
            });
        })();
    </script>

</body>
</html>