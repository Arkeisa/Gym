import { animate } from "motion";

function isReducedMotion() {
  return (
    window.matchMedia &&
    window.matchMedia("(prefers-reduced-motion: reduce)").matches
  );
}

function isMobile() {
  return window.innerWidth < 768;
}

function clean(el) {
  if (!el) return;
  el.style.opacity = "";
  el.style.transform = "";
  el.style.transformOrigin = "";
  el.style.filter = "";
  el.style.clipPath = "";
}

function dispatchComplete() {
  window.brandEntryComplete = true;
  window.dispatchEvent(new CustomEvent("brand:entry-complete"));
}

// Compact header reveal for non-homepage pages. On the homepage the Hero logo
// owns the cinematic entrance (handled by homepage.js), so the Header logo is
// left stable here — the two never animate at the same time.
function initBrandEntry() {
  var root = document.querySelector("[data-brand-entry-root]");
  if (!root || isReducedMotion()) return;

  // Homepage: skip entirely — the Hero logo performs the main reveal.
  if (document.querySelector("[data-hero-motion]")) return;

  var mark = root.querySelector("[data-brand-entry='mark']");
  var wordmark = root.querySelector("[data-brand-entry='wordmark']");
  var img = mark ? mark.querySelector(".brand-mark__img") : null;
  if (!mark || !img) return;

  var mobile = isMobile();

  // Core arrival: fade, settle, unblur (immediate).
  animate(
    img,
    {
      opacity: [0, 1],
      scale: [0.82, 1],
      y: [mobile ? 6 : 12, 0],
      filter: ["blur(6px)", "blur(0)"],
    },
    { duration: 0.24, ease: [0.22, 1, 0.36, 1] }
  );

  // Micro-glitch flicker on the image itself.
  animate(
    img,
    { x: [0, -2, 2, -1, 0], opacity: [1, 0.72, 1] },
    { duration: 0.12, delay: 0.3, ease: "linear" }
  );

  // Clean up all transient styles and signal completion.
  animate(0, 1, {
    duration: 0.02,
    delay: 0.3,
  }).then(function () {
    clean(mark);
    clean(img);
    dispatchComplete();
  });

  // Persian wordmark — a single shaped text unit.
  if (wordmark) {
    animate(
      wordmark,
      {
        opacity: [0, 1],
        x: [mobile ? -6 : -10, 0],
      },
      { delay: 0.2, duration: mobile ? 0.3 : 0.36, ease: [0.22, 1, 0.36, 1] }
    ).then(function () {
      clean(wordmark);
    });
  }
}

export { initBrandEntry };
