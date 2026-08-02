// Global ambient particle / bokeh layer.
//
// Renders a fixed, non-interactive, decorative canvas behind the site content:
// a gassy irregular smoky core with 3-5 breathing center plumes, plus many soft
// red/ember particles that are spawned from several irregular elliptical
// origins (no hollow ring), bloom, drift with a slight wobble, and fade away.
//
// The field is PRE-WARMED: every particle starts at a random mature age, so the
// first painted frame is already a full, settled particle field (no empty
// first-paint with a multi-second warm-up).
//
// The layer mounts exactly once per page (one canonical canvas). It lives inside
// the fixed .gym-homepage-ambient container. Any duplicate ambient roots found
// in the DOM are removed.
//
// Performance: pre-rendered gradient sprites + drawImage, DPR capped at 2
// (1.5 on mobile), rAF paused when the tab is hidden, density driven by a
// viewport-size breakpoint (46 mobile / 82 tablet / 132 desktop), and a fully
// static mature render under prefers-reduced-motion.
//
// Loop safety: the active requestAnimationFrame id is tracked explicitly
// (animationFrameId). start() never schedules while isRunning or reduced, and
// the frame callback never schedules another frame under reduced motion. stop()
// cancels the stored id and clears it.

const REDUCED_QUERY = '(prefers-reduced-motion: reduce)';

const PALETTE = [
    [176, 28, 34],    // deep red
    [196, 34, 48],    // crimson
    [208, 52, 40],    // red-orange
    [224, 76, 42],    // ember
    [238, 106, 54],   // orange-red
    [255, 216, 190],  // pale warm white highlight
];

const SPRITE_BUFFER = 128; // oversampled sprite canvas size (px)

// 5 irregular, breathing center plumes (fractional offsets/sizes from center).
const PLUMES = [
    { fx: 0.00, fy: -0.05, rx: 0.30, ry: 0.14, base: 0.085, amp: 0.045, freq: 0.42, phase: 0.0 },
    { fx: -0.15, fy: 0.05, rx: 0.20, ry: 0.10, base: 0.070, amp: 0.040, freq: 0.31, phase: 2.1 },
    { fx: 0.16, fy: 0.08, rx: 0.22, ry: 0.11, base: 0.070, amp: 0.040, freq: 0.50, phase: 4.2 },
    { fx: -0.04, fy: -0.17, rx: 0.16, ry: 0.08, base: 0.055, amp: 0.035, freq: 0.23, phase: 1.2 },
    { fx: 0.10, fy: 0.17, rx: 0.18, ry: 0.09, base: 0.055, amp: 0.030, freq: 0.37, phase: 3.3 },
];

function makeSprite(rgb) {
    const c = document.createElement('canvas');
    c.width = SPRITE_BUFFER;
    c.height = SPRITE_BUFFER;
    const g = c.getContext('2d');
    const r = SPRITE_BUFFER / 2;
    const grad = g.createRadialGradient(r, r, 0, r, r, r);
    grad.addColorStop(0, 'rgba(' + rgb[0] + ',' + rgb[1] + ',' + rgb[2] + ',1)');
    grad.addColorStop(0.28, 'rgba(' + rgb[0] + ',' + rgb[1] + ',' + rgb[2] + ',0.55)');
    grad.addColorStop(0.62, 'rgba(' + rgb[0] + ',' + rgb[1] + ',' + rgb[2] + ',0.15)');
    grad.addColorStop(1, 'rgba(' + rgb[0] + ',' + rgb[1] + ',' + rgb[2] + ',0)');
    g.fillStyle = grad;
    g.fillRect(0, 0, SPRITE_BUFFER, SPRITE_BUFFER);
    return c;
}

function initGymAmbient() {
    if (window.__gymAmbientInit) return;
    window.__gymAmbientInit = true;

    // One canonical root. Prefer the standard [data-gym-ambient] (the fixed,
    // non-embedded variant used inside .gym-homepage-ambient) and remove any
    // leftover duplicates so only a single canvas exists on the page.
    const roots = document.querySelectorAll('[data-gym-ambient], [data-gym-ambient-embedded]');
    if (!roots.length) return;
    const root = roots[0];
    for (let i = 1; i < roots.length; i++) {
        if (roots[i].parentNode) roots[i].parentNode.removeChild(roots[i]);
    }
    const canvas = root.querySelector('[data-gym-ambient-canvas]');
    if (!canvas || typeof canvas.getContext !== 'function') return;

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    const mql = window.matchMedia ? window.matchMedia(REDUCED_QUERY) : null;
    let reduced = mql ? mql.matches : false;
    const sprites = PALETTE.map(makeSprite);

    // Member "Power Core" variant: lower density + deeper red ember core.
    const densityMode = (root.dataset.gymAmbientDensity || '').trim();
    const lowDensity = densityMode === 'low';
    const emberBoost = lowDensity ? 1.35 : 1;

    let dpr = 1;
    let w = 0;
    let h = 0;
    let cx = 0;
    let cy = 0;
    let origins = [];
    let particles = [];
    let animationFrameId = null;
    let isRunning = false;
    let last = 0;
    let resizeTimer = 0;

    // Density by viewport size: desktop ~132, tablet ~82, mobile ~46.
    // The member variant runs at roughly half density for a calmer core.
    function targetCount() {
        let base;
        if (w < 520) base = 46;
        else if (w < 800) base = 82;
        else base = 132;
        return lowDensity ? Math.round(base * 0.55) : base;
    }

    // Irregular elliptical spawn origins — deliberately NOT a perfect ring, so
    // the field reads as organic blobs around a denser, gassy center.
    function buildOrigins() {
        return [
            { x: cx, y: cy, rx: w * 0.32, ry: h * 0.19, wt: 4 },
            { x: cx - w * 0.26, y: cy + h * 0.13, rx: w * 0.17, ry: h * 0.12, wt: 1 },
            { x: cx + w * 0.28, y: cy - h * 0.08, rx: w * 0.16, ry: h * 0.11, wt: 1 },
            { x: cx - w * 0.08, y: cy - h * 0.26, rx: w * 0.13, ry: h * 0.10, wt: 1 },
            { x: cx + w * 0.05, y: cy + h * 0.24, rx: w * 0.14, ry: h * 0.11, wt: 1 },
        ];
    }

    function pickOrigin() {
        let total = 0;
        for (let i = 0; i < origins.length; i++) total += origins[i].wt;
        let roll = Math.random() * total;
        for (let i = 0; i < origins.length; i++) {
            roll -= origins[i].wt;
            if (roll <= 0) return origins[i];
        }
        return origins[0];
    }

    // Soft bell curve in [-0.5, 0.5] — biases spawns toward each origin's core
    // without ever forming a hard ring.
    function bell() {
        return (Math.random() + Math.random() + Math.random()) / 3 - 0.5;
    }

    function makeParticle() {
        // Color mix: ~6.5% warm-white highlight, rest red/ember.
        const highlight = Math.random() < 0.065;
        const color = highlight ? 5 : Math.floor(Math.random() * 5);

        // Size mix: ~60% small, ~30% medium, ~10% large.
        const tier = Math.random();
        let baseR;
        if (tier < 0.60) baseR = 1.6 + Math.random() * 2.2;
        else if (tier < 0.90) baseR = 3.8 + Math.random() * 2.6;
        else baseR = 7 + Math.random() * 7;

        // Spawn: mostly from the irregular elliptical origins (organic, dense
        // gassy center), plus a sprinkle of uniform scatter so edges stay alive.
        let x;
        let y;
        if (Math.random() < 0.32) {
            x = Math.random() * w;
            y = Math.random() * h;
        } else {
            const o = pickOrigin();
            x = o.x + bell() * 2 * o.rx;
            y = o.y + bell() * 2 * o.ry;
        }

        const dx = x - cx;
        const dy = y - cy;
        const ang = Math.atan2(dy, dx) + (Math.random() - 0.5) * 1.4;
        const big = baseR > 6.5;
        const speed = (big ? 2 + Math.random() * 3.5 : 4 + Math.random() * 8) * (w / 1440);
        const dur = big ? 6 + Math.random() * 3.5 : 4 + Math.random() * 3.5;

        return {
            x: x,
            y: y,
            dir: ang,
            vx: Math.cos(ang) * speed,
            vy: Math.sin(ang) * speed,
            baseR: baseR,
            glow: baseR * (2.4 + Math.random() * 1.2),
            color: color,
            dur: dur,
            age: 0,
            peak: 0.3 + Math.random() * 0.35,
            wobbleAmp: 1 + Math.random() * 5,
            wFreq: 0.6 + Math.random() * 1.4,
            phase: Math.random() * Math.PI * 2,
        };
    }

    // Pre-warmed field: every particle starts at a random MATURE age so the
    // very first painted frame is already a full settled particle field.
    function makeField() {
        const count = targetCount();
        const arr = [];
        for (let i = 0; i < count; i++) {
            const p = makeParticle();
            p.age = Math.random() * p.dur;
            arr.push(p);
        }
        return arr;
    }

    function drawCore(t) {
        const pulse = 0.5 + 0.5 * Math.sin(t * (Math.PI * 2 / 7));
        const r = Math.min(w, h);

        const darkR = r * (0.34 + pulse * 0.06);
        const dark = ctx.createRadialGradient(cx, cy, 0, cx, cy, darkR);
        dark.addColorStop(0, 'rgba(24, 8, 10, ' + (0.34 + pulse * 0.10).toFixed(3) + ')');
        dark.addColorStop(0.55, 'rgba(24, 8, 10, ' + (0.18 + pulse * 0.06).toFixed(3) + ')');
        dark.addColorStop(1, 'rgba(24, 8, 10, 0)');
        ctx.fillStyle = dark;
        ctx.fillRect(0, 0, w, h);
    }

    // The 5 breathing center plumes — the "gassy irregular core".
    function drawPlumes(t) {
        const minDim = Math.min(w, h);
        ctx.globalCompositeOperation = 'lighter';
        for (let i = 0; i < PLUMES.length; i++) {
            const p = PLUMES[i];
            const b = 0.5 + 0.5 * Math.sin(t * Math.PI * 2 * p.freq + p.phase);
            const rx = p.rx * minDim * (0.82 + b * 0.36);
            const ry = p.ry * minDim * (0.82 + b * 0.36);
            const px = cx + p.fx * w;
            const py = cy + p.fy * h;
            const a = (p.base + p.amp * b) * emberBoost;
            ctx.save();
            ctx.translate(px, py);
            ctx.scale(rx / ry, 1);
            const grad = ctx.createRadialGradient(0, 0, 0, 0, 0, ry);
            grad.addColorStop(0, 'rgba(208, 52, 40, ' + a.toFixed(3) + ')');
            grad.addColorStop(0.55, 'rgba(150, 30, 40, ' + (a * 0.5).toFixed(3) + ')');
            grad.addColorStop(1, 'rgba(150, 30, 40, 0)');
            ctx.fillStyle = grad;
            ctx.beginPath();
            ctx.arc(0, 0, ry, 0, Math.PI * 2);
            ctx.fill();
            ctx.restore();
        }
        ctx.globalCompositeOperation = 'source-over';
    }

    function drawParticle(p) {
        const life = p.age / p.dur;
        if (life < 0 || life >= 1) return;

        let alpha;
        if (life < 0.12) {
            alpha = life / 0.12;
        } else if (life > 0.68) {
            alpha = Math.max(0, (1 - life) / 0.32);
        } else {
            alpha = 1;
        }
        let op = p.peak * alpha;
        if (op <= 0.01) return;

        const wob = Math.sin(p.age * p.wFreq + p.phase) * p.wobbleAmp * (0.35 + life * 0.65);
        const dx = p.x + Math.cos(p.dir + Math.PI / 2) * wob;
        const dy = p.y + Math.sin(p.dir + Math.PI / 2) * wob;

        const dist = Math.hypot(dx - cx, dy - cy);
        const maxD = Math.max(w, h) * 0.75;
        const falloff = dist > maxD ? 0 : 1 - dist / maxD;
        op *= 0.25 + 0.75 * falloff;
        if (op <= 0.01) return;

        let sc = life < 0.12 ? 0.6 + 0.4 * (life / 0.12) : 1;
        const g = p.glow * sc;
        ctx.globalAlpha = op;
        ctx.drawImage(sprites[p.color], dx - g / 2, dy - g / 2, g, g);
    }

    function frame(now) {
        if (!isRunning) return;
        const t = now / 1000;
        const dt = last ? Math.min((now - last) / 1000, 0.12) : 0.016;
        last = now;

        ctx.clearRect(0, 0, w, h);
        drawCore(t);
        drawPlumes(t);

        ctx.globalCompositeOperation = 'lighter';
        ctx.globalAlpha = 1;
        for (let i = 0; i < particles.length; i++) {
            const p = particles[i];
            p.age += dt;
            if (p.age >= 0 && p.age < p.dur) {
                p.x += p.vx * dt;
                p.y += p.vy * dt;
            }
            if (p.age >= p.dur) {
                const np = makeParticle();
                np.age = -(0.3 + Math.random() * 2.2);
                particles[i] = np;
                continue;
            }
            drawParticle(p);
        }
        ctx.globalCompositeOperation = 'source-over';

        // The frame callback never schedules another frame while reduced motion
        // is active — drop the loop and clear the tracked id.
        if (reduced) {
            isRunning = false;
            animationFrameId = null;
            return;
        }
        animationFrameId = requestAnimationFrame(frame);
    }

    function drawStatic() {
        ctx.clearRect(0, 0, w, h);
        drawCore(0);
        drawPlumes(0);
        ctx.globalCompositeOperation = 'lighter';
        ctx.globalAlpha = 1;
        for (let i = 0; i < particles.length; i++) {
            const p = particles[i];
            if (p.age < 0 || p.age >= p.dur) continue;
            const life = p.age / p.dur;
            let alpha = life < 0.12 ? life / 0.12 : life > 0.68 ? (1 - life) / 0.32 : 1;
            const op = p.peak * alpha * 0.6;
            if (op <= 0.01) continue;
            const g = p.glow;
            ctx.globalAlpha = op;
            ctx.drawImage(sprites[p.color], p.x - g / 2, p.y - g / 2, g, g);
        }
        ctx.globalCompositeOperation = 'source-over';
        ctx.globalAlpha = 1;
    }

    function start() {
        if (isRunning || reduced) return;
        isRunning = true;
        last = 0;
        animationFrameId = requestAnimationFrame(frame);
    }

    function stop() {
        isRunning = false;
        if (animationFrameId !== null) {
            cancelAnimationFrame(animationFrameId);
            animationFrameId = null;
        }
    }

    function setup() {
        // Mobile gets a capped DPR of 1.5; desktop caps at 2.
        dpr = Math.min(window.devicePixelRatio || 1, w < 520 ? 1.5 : 2);
        w = window.innerWidth;
        h = window.innerHeight;
        cx = w / 2;
        cy = h * 0.45;
        canvas.width = Math.round(w * dpr);
        canvas.height = Math.round(h * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        origins = buildOrigins();
        particles = makeField();
    }

    function onResize() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            setup();
            if (reduced) {
                drawStatic();
            } else if (!isRunning) {
                start();
            }
        }, 180);
    }

    function onPrefChange(e) {
        reduced = e.matches;
        if (reduced) {
            stop();
            setup();
            drawStatic();
        } else {
            setup();
            start();
        }
    }

    function onVisibilityChange() {
        if (document.hidden) {
            stop();
        } else if (!reduced) {
            start();
        }
    }

    setup();
    if (reduced) {
        drawStatic();
    } else {
        start();
    }

    window.addEventListener('resize', onResize, { passive: true });
    document.addEventListener('visibilitychange', onVisibilityChange);
    if (mql) {
        if (typeof mql.addEventListener === 'function') {
            mql.addEventListener('change', onPrefChange);
        } else if (typeof mql.addListener === 'function') {
            mql.addListener(onPrefChange);
        }
    }
}

export { initGymAmbient };
