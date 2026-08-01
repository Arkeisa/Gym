// Global center-origin ambient particle / bokeh layer.
//
// Renders a fixed, non-interactive, decorative canvas behind the site content:
// a dark smoky core that slowly breathes in the center of the viewport, plus
// many soft red/ember circular particles that spawn at the center, bloom,
// drift outward with a slight wobble, and fade away.
//
// The layer is mounted at most once per page. It looks for the embedded
// variant first (a canvas placed inside the existing .gym-homepage-ambient
// fixed background container) and falls back to a body-level fixed layer
// otherwise. Any unused fallback node is removed.
//
// Performance: pre-rendered gradient sprites + drawImage, DPR capped at 2,
// rAF paused when the tab is hidden, density scaled by viewport area, and a
// fully static render under prefers-reduced-motion.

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

    const embedded = document.querySelector('[data-gym-ambient-embedded]');
    const fallback = document.querySelector('[data-gym-ambient]');
    const root = embedded || fallback;
    if (!root) return;
    const canvas = root.querySelector('[data-gym-ambient-canvas]');
    if (!canvas || typeof canvas.getContext !== 'function') return;
    if (embedded && fallback && fallback !== embedded) fallback.remove();

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    const mql = window.matchMedia ? window.matchMedia(REDUCED_QUERY) : null;
    let reduced = mql ? mql.matches : false;
    const sprites = PALETTE.map(makeSprite);

    let dpr = 1;
    let w = 0;
    let h = 0;
    let cx = 0;
    let cy = 0;
    let particles = [];
    let rafId = 0;
    let running = false;
    let last = 0;
    let resizeTimer = 0;

    function targetCount() {
        const count = Math.max(30, Math.round((w * h) / 10000));
        if (w < 520) return Math.min(count, 48);   // mobile: medium-low
        if (w < 800) return Math.min(count, 74);   // tablet: medium
        return Math.min(count, 132);               // desktop: medium-high
    }

    function makeParticle() {
        const roll = Math.random();
        const big = roll < 0.08;
        const highlight = roll > 0.9;
        const color = highlight ? 5 : Math.floor(Math.random() * 5);
        const baseR = big ? 7 + Math.random() * 7 : 1.6 + Math.random() * 5.4;
        const spread = Math.min(w, h) * (0.2 + Math.random() * 0.2);
        const off = (Math.random() + Math.random() + Math.random()) / 3;
        const ang = Math.random() * Math.PI * 2;
        const x = cx + Math.cos(ang) * off * spread;
        const y = cy + Math.sin(ang) * off * spread * 0.85;
        const dir = Math.atan2(y - cy, x - cx) + (Math.random() - 0.5) * 0.9;
        const speed = (big ? 3 + Math.random() * 5 : 6 + Math.random() * 12) * (w / 1440);
        const dur = big ? 6 + Math.random() * 3 : 4 + Math.random() * 3.5;
        return {
            x: x,
            y: y,
            dir: dir,
            vx: Math.cos(dir) * speed,
            vy: Math.sin(dir) * speed,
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

    function makeField() {
        const count = targetCount();
        const arr = [];
        for (let i = 0; i < count; i++) {
            const p = makeParticle();
            if (reduced) {
                p.age = p.dur * (0.1 + Math.random() * 0.6);
            } else {
                p.age = -(Math.random() * 3.4);
            }
            arr.push(p);
        }
        return arr;
    }

    function drawCore(t) {
        const pulse = 0.5 + 0.5 * Math.sin(t * (Math.PI * 2 / 7));
        const r = Math.min(w, h);

        const darkR = r * (0.3 + pulse * 0.06);
        const dark = ctx.createRadialGradient(cx, cy, 0, cx, cy, darkR);
        dark.addColorStop(0, 'rgba(24, 8, 10, ' + (0.4 + pulse * 0.12).toFixed(3) + ')');
        dark.addColorStop(0.55, 'rgba(24, 8, 10, ' + (0.2 + pulse * 0.08).toFixed(3) + ')');
        dark.addColorStop(1, 'rgba(24, 8, 10, 0)');
        ctx.fillStyle = dark;
        ctx.fillRect(0, 0, w, h);

        const glowR = r * (0.46 + pulse * 0.08);
        ctx.globalCompositeOperation = 'lighter';
        const glow = ctx.createRadialGradient(cx, cy, 0, cx, cy, glowR);
        glow.addColorStop(0, 'rgba(200, 44, 32, ' + (0.09 + pulse * 0.05).toFixed(3) + ')');
        glow.addColorStop(0.5, 'rgba(160, 30, 40, ' + (0.045 + pulse * 0.03).toFixed(3) + ')');
        glow.addColorStop(1, 'rgba(160, 30, 40, 0)');
        ctx.fillStyle = glow;
        ctx.fillRect(0, 0, w, h);
        ctx.globalCompositeOperation = 'source-over';
    }

    function drawParticle(p, t) {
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
        if (!running) return;
        const t = now / 1000;
        const dt = last ? Math.min((now - last) / 1000, 0.12) : 0.016;
        last = now;

        ctx.clearRect(0, 0, w, h);
        drawCore(t);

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
            drawParticle(p, t);
        }
        ctx.globalCompositeOperation = 'source-over';

        rafId = requestAnimationFrame(frame);
    }

    function drawStatic() {
        ctx.clearRect(0, 0, w, h);
        drawCore(0);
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
        if (running || reduced) return;
        running = true;
        last = 0;
        rafId = requestAnimationFrame(frame);
    }

    function stop() {
        running = false;
        cancelAnimationFrame(rafId);
    }

    function setup() {
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        w = window.innerWidth;
        h = window.innerHeight;
        cx = w / 2;
        cy = h * 0.45;
        canvas.width = Math.round(w * dpr);
        canvas.height = Math.round(h * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        particles = makeField();
    }

    function onResize() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            setup();
            if (reduced) {
                drawStatic();
            } else if (!running) {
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
