// ===== PORTFOLIO MARQUEE — SCROLL WHEEL CONTROL =====

(function () {
    const outer = document.getElementById('pfOuter');
    const track = document.getElementById('pfTrack');
    if (!outer || !track) return;

    // total width of ONE set (half of track = seamless loop point)
    const CARD_W   = 300 + 24; // card width + gap
    const TOTAL    = CARD_W * 5; // 5 cards per set
    const BASE_SPD = 1.2;        // px per frame (auto-scroll speed)

    let pos      = 0;
    let velocity = 0;  // extra speed from scroll wheel
    let raf;

    function setPos(p) {
        // wrap around seamlessly
        pos = ((p % TOTAL) + TOTAL) % TOTAL;
        track.style.transform = `translateX(${-pos}px)`;
    }

    function tick() {
        // auto drift + wheel velocity
        velocity *= 0.92; // friction
        pos += BASE_SPD + velocity;
        setPos(pos);
        raf = requestAnimationFrame(tick);
    }

    // Start
    raf = requestAnimationFrame(tick);

    // Scroll wheel: up = go right (increase pos), down = go left (decrease pos)
    outer.addEventListener('wheel', function (e) {
        e.preventDefault();
        // deltaY positive = scroll down → move left (negative velocity)
        // deltaY negative = scroll up  → move right (positive velocity)
        velocity += e.deltaY * 0.3;
        // clamp so it doesn't fly off
        velocity = Math.max(-40, Math.min(40, velocity));
    }, { passive: false });

    // Pause on card hover — keep position frozen but don't kill RAF
    let paused = false;
    outer.addEventListener('mouseenter', () => { paused = true; });
    outer.addEventListener('mouseleave', () => { paused = false; });

    // Override tick when paused (only wheel can still move it)
    cancelAnimationFrame(raf);
    function tickSmart() {
        velocity *= 0.92;
        if (!paused) {
            pos += BASE_SPD + velocity;
        } else {
            // still allow wheel while hovering
            if (Math.abs(velocity) > 0.05) pos += velocity;
        }
        setPos(pos);
        requestAnimationFrame(tickSmart);
    }
    requestAnimationFrame(tickSmart);
})();