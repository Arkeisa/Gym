// Member Dashboard "Power Core" entrance.
//
// Lazy-loaded chunk (see app.js runMemberDashboard) — Motion itself resolves
// to the shared `motion` split-chunk, so this never introduces an eager
// global Motion import. Elements are never hidden by CSS: if this chunk fails
// to load, or the user prefers reduced motion, everything stays visible.

import { animate, stagger } from 'motion';

function initMemberDashboard() {
    const root = document.querySelector('[data-member-dashboard]');
    if (!root) return;

    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const hero = root.querySelector('[data-pc-hero]');
    if (hero) {
        animate(hero, { opacity: [0, 1], y: [24, 0] }, { duration: 0.55, easing: 'ease-out' });
    }

    const cards = root.querySelectorAll('[data-pc-card]');
    if (cards.length) {
        animate(
            cards,
            { opacity: [0, 1], y: [18, 0] },
            { delay: stagger(0.07, { startDelay: 0.08 }), duration: 0.5, easing: 'ease-out' }
        );
    }
}

export { initMemberDashboard };
