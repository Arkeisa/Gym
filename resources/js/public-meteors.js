// Public meteor / shooting-line layer.
//
// Motion-independent: this module never imports `motion` (or the Homepage Hero
// or scroll-reveal code). It is initialized from the global entry (app.js) and
// only does work when the rendered page actually contains the canonical meteor
// root: [data-public-meteors]. Admin pages never render that root, so they get
// no meteors.
//
// Meteor appearance is unchanged from the original homepage.js implementation —
// each element is a CSS-animated streak driven by --meteor-* custom properties.
// The container may opt into a restrained ("premium"/"ember") field via
// data-meteors-variant, and prefers-reduced-motion freezes the field into a
// static restrained equivalent (handled by the stylesheet).
//
// Guards: a single data-meteors-initialized flag prevents duplicate loops;
// resize only rebalances the count (debounced), it never re-initializes.

function isReducedMotion() {
  return (
    window.matchMedia &&
    window.matchMedia("(prefers-reduced-motion: reduce)").matches
  );
}

function initPublicMeteors() {
  var container = document.querySelector("[data-public-meteors]");
  if (!container || container.hasAttribute("data-meteors-initialized")) return;
  container.setAttribute("data-meteors-initialized", "");

  var reduced = isReducedMotion();
  var variant = (container.getAttribute("data-meteors-variant") || "").trim();
  var restrained = variant === "premium" || variant === "ember";

  function countForWidth(w) {
    if (restrained) {
      if (w < 768) return Math.floor(Math.random() * 4) + 5;
      if (w <= 1024) return Math.floor(Math.random() * 4) + 8;
      return Math.floor(Math.random() * 6) + 10;
    }
    if (w < 768) return Math.floor(Math.random() * 7) + 12;
    if (w <= 1024) return Math.floor(Math.random() * 7) + 20;
    return Math.floor(Math.random() * 11) + 30;
  }

  function createMeteor() {
    var m = document.createElement("div");
    m.className = "gym-homepage-ambient__meteor";

    var length = 90 + Math.random() * 110;
    var top = Math.random() * 100;
    var left = Math.random() * 100;
    var dir = Math.random() < 0.5 ? -1 : 1;
    var tx = dir * (160 + Math.random() * 320);
    var ty = 260 + Math.random() * 380;
    var rot = (Math.atan2(ty, tx) * 180) / Math.PI;

    m.style.setProperty("--meteor-top", top + "%");
    m.style.setProperty("--meteor-left", left + "%");
    m.style.setProperty("--meteor-length", length + "px");
    m.style.setProperty("--meteor-tx", tx + "px");
    m.style.setProperty("--meteor-ty", ty + "px");
    m.style.setProperty("--meteor-rot", rot + "deg");
    m.style.setProperty("--meteor-dur", (3.5 + Math.random() * 3.5).toFixed(2) + "s");
    m.style.setProperty("--meteor-delay", (-Math.random() * 12).toFixed(2) + "s");
    m.style.setProperty("--meteor-fx", (tx * 0.35).toFixed(1) + "px");
    m.style.setProperty("--meteor-fy", (ty * 0.35).toFixed(1) + "px");
    m.style.setProperty("--meteor-static-opacity", (0.25 + Math.random() * 0.4).toFixed(2));

    container.appendChild(m);
  }

  var current = 0;

  function apply() {
    var target = countForWidth(window.innerWidth);
    if (target === current) return;
    while (container.childElementCount < target) createMeteor();
    while (container.childElementCount > target) {
      container.removeChild(container.lastChild);
    }
    current = container.childElementCount;
  }

  apply();

  if (!reduced) {
    var t;
    window.addEventListener(
      "resize",
      function () {
        clearTimeout(t);
        t = setTimeout(apply, 250);
      },
      { passive: true }
    );
  }
}

export { initPublicMeteors };
