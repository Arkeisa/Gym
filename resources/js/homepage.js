import { animate, stagger, hover, press, inView } from "motion";

function isReducedMotion() {
  return (
    window.matchMedia &&
    window.matchMedia("(prefers-reduced-motion: reduce)").matches
  );
}

function revealHeroImmediately() {
  document.documentElement.classList.remove("hero-animating");
  document.querySelectorAll("[data-hero-motion-item]").forEach(function (el) {
    el.style.opacity = "";
    el.style.transform = "";
    el.style.transformOrigin = "";
    el.style.filter = "";
    el.style.visibility = "";
    el.style.clipPath = "";
  });
}

function cleanHeroItem(el) {
  el.style.opacity = "";
  el.style.transform = "";
  el.style.transformOrigin = "";
  el.style.filter = "";
  el.style.visibility = "";
  el.style.clipPath = "";
}

// The Hero logo (real artwork from public/Group 3.svg) performs the main
// cinematic entrance in 5 stages. All transient layers are JS-created and
// removed — the source image is never modified. Resolves once the clean,
// final logo is locked in place, after which the Hero text sequence starts.
function heroLogoReveal(wrapper) {
  return new Promise(function (resolve) {
    if (!wrapper) return resolve();
    var img = wrapper.querySelector(".brand-mark__img");
    if (!img) return resolve();

    var mobile = isMobile();
    var S = mobile ? 0.8 : 1; // mobile runs ~20% faster

    function removeLayers(selector) {
      wrapper.querySelectorAll(selector).forEach(function (el) {
        if (el.parentNode) el.parentNode.removeChild(el);
      });
    }

    function lock() {
      removeLayers(".hero-logo__slice, .hero-logo__scan, .hero-logo__glow");
      // Clear transient transform/filter, keep the wrapper visible (inline
      // opacity overrides the .hero-animating hide until the text sequence
      // finishes and revealHeroImmediately() runs).
      wrapper.style.transform = "";
      wrapper.style.transformOrigin = "";
      wrapper.style.filter = "";
      wrapper.style.clipPath = "";
      wrapper.style.visibility = "";
      wrapper.style.opacity = "1";
      cleanHeroItem(img);
      resolve();
    }

    // Stage 1 — digital acquisition: fade/settle/unblur. The wrapper opacity
    // overrides the CSS hide; blur/scale are applied to the image.
    animate(
      wrapper,
      { opacity: [0.05, 1] },
      { duration: 0.26 * S, ease: [0.22, 1, 0.36, 1] }
    );
    animate(
      img,
      {
        scale: [0.82, 1],
        y: [mobile ? 6 : 10, 0],
        filter: ["blur(5px)", "blur(0)"],
      },
      { duration: 0.26 * S, ease: [0.22, 1, 0.36, 1] }
    );

    // Stage 2 — slice reconstruction: 3 clipped horizontal bands settle into
    // the exact original logo position (offsets only 4-6px desktop).
    var N = 3;
    var bandH = 100 / N;
    var sliceStart = 0.26 * S;
    var sliceStagger = 0.05 * S;
    var sliceDuration = 0.22 * S;
    var sliceAnims = [];

    // Hand the base image off to the bands the moment slices start, then
    // restore it exactly when they have settled.
    animate(0, 1, { duration: 0, delay: sliceStart }).then(function () {
      img.style.opacity = "0";
    });

    for (var i = 0; i < N; i++) {
      var clone = img.cloneNode(true);
      clone.removeAttribute("loading");
      clone.removeAttribute("fetchpriority");
      clone.className = "hero-logo__slice";
      clone.style.clipPath =
        "inset(" + i * bandH + "% 0 " + (100 - (i + 1) * bandH) + "% 0)";
      var offY = (i % 2 === 0 ? -1 : 1) * (mobile ? 3 : 5);
      clone.style.transform = "translateY(" + offY + "px)";
      clone.style.opacity = "0";
      wrapper.appendChild(clone);
      sliceAnims.push(
        animate(
          clone,
          {
            opacity: [0, 1],
            transform: ["translateY(" + offY + "px)", "translateY(0px)"],
          },
          {
            delay: sliceStart + i * sliceStagger,
            duration: sliceDuration,
            ease: [0.22, 1, 0.36, 1],
          }
        )
      );
    }

    var slicesDone = Promise.all(sliceAnims).then(function () {
      removeLayers(".hero-logo__slice");
      img.style.opacity = "1";
    });

    // Stage 3 — one scan line sweeps across the logo (single pass).
    var scanDelay = sliceStart + (N - 1) * sliceStagger + sliceDuration + 0.02;
    var scan = document.createElement("div");
    scan.className = "hero-logo__scan";
    wrapper.appendChild(scan);
    var scanAnim = animate(
      scan,
      { x: ["-160%", "380%"], opacity: [0, 0.85, 0] },
      { delay: scanDelay, duration: 0.22 * S, ease: "easeInOut" }
    ).then(function () {
      if (scan.parentNode) scan.parentNode.removeChild(scan);
    });

    // Temporary red ambient glow that fades out before lock.
    var glowDelay = scanDelay + 0.04;
    var glow = document.createElement("div");
    glow.className = "hero-logo__glow";
    wrapper.appendChild(glow);
    var glowAnim = animate(
      glow,
      { opacity: [0, 0.5, 0] },
      { delay: glowDelay, duration: 0.3 * S, ease: "easeInOut" }
    ).then(function () {
      if (glow.parentNode) glow.parentNode.removeChild(glow);
    });

    // Stage 4 — micro glitch: two very short pulses, x offset 1-3px only.
    var glitch = animate(
      img,
      { x: [0, -2, 2, -1, 0], opacity: [1, 0.72, 1] },
      { delay: glowDelay, duration: 0.1 * S, ease: "linear" }
    );

    // Stage 5 — final lock once every stage has settled.
    Promise.all([slicesDone, scanAnim, glowAnim, glitch]).then(lock);

    // Failure safety: never leave the logo hidden.
    setTimeout(function () {
      if (wrapper.style.opacity !== "1" || img.style.opacity === "0") {
        lock();
      }
    }, 2500);
  });
}

// After the Hero logo becomes recognizable, the text content cascades in.
function runTextSequence() {
  var mobile = isMobile();
  var S = mobile ? 0.8 : 1;

  var sequences = [
    { item: "heading-1", delay: 0.05, duration: 0.7, y: 28, blur: 7, scale: 0.97 },
    { item: "heading-2", delay: 0.25, duration: 0.7, y: 28, blur: 7, scale: 0.97 },
    { item: "description", delay: 0.5, duration: 0.5, y: 16, blur: 4, scale: 1 },
    { item: "cta-primary", delay: 0.75, duration: 0.4, y: 16, blur: 0, scale: 0.95 },
    { item: "cta-secondary", delay: 0.87, duration: 0.4, y: 16, blur: 0, scale: 0.95 },
    { item: "stats", delay: 1.05, duration: 0.5, y: 12, blur: 0, scale: 1 },
  ];

  var running = [];

  sequences.forEach(function (seq) {
    var el = document.querySelector(
      '[data-hero-motion-item="' + seq.item + '"]'
    );
    if (!el) return;

    var target = {
      opacity: [0, 1],
      transform: [
        "translateY(" + seq.y * (mobile ? 0.65 : 1) + "px) scale(" + seq.scale + ")",
        "translateY(0px) scale(1)",
      ],
    };
    if (seq.blur > 0) {
      target.filter = ["blur(" + seq.blur + "px)", "blur(0)"];
    }

    running.push(
      animate(el, target, {
        delay: seq.delay * S,
        duration: seq.duration * S,
        ease: [0.22, 1, 0.36, 1],
      })
    );
  });

  // Hover / press are applied to the wrapper spans so the button's own CSS
  // transforms (hover, :active) are never overridden by inline styles.
  ["cta-primary", "cta-secondary"].forEach(function (item) {
    var wrap = document.querySelector('[data-hero-motion-item="' + item + '"]');
    if (!wrap) return;
    hover(wrap, function () {
      animate(wrap, { scale: 1.03 }, { duration: 0.2, ease: "ease-out" });
      return function () {
        animate(wrap, { scale: 1 }, { duration: 0.15, ease: "ease-out" });
      };
    });
    press(wrap, function () {
      animate(wrap, { scale: 0.98 }, { duration: 0.1, ease: "ease-out" });
      return function () {
        animate(wrap, { scale: 1 }, { duration: 0.1, ease: "ease-out" });
      };
    });
  });

  // Reveal completes when every item has finished: drop the hiding class and
  // clear the transient inline styles in one pass.
  Promise.all(running).then(revealHeroImmediately);
}

// Beat 1 is the Hero logo; the text sequence waits for it (single Promise
// chain — no arbitrary setTimeout orchestration).
function runHeroEntrance() {
  var logo = document.querySelector('[data-hero-motion-item="hero-logo"]');
  var gate = logo ? heroLogoReveal(logo) : Promise.resolve();
  gate.then(runTextSequence).catch(function (e) {
    console.warn("Hero entrance failed:", e);
    revealHeroImmediately();
  });
}

function initHeroStagger() {
  if (
    document.documentElement.hasAttribute("data-hero-motion-initialized")
  )
    return;
  document.documentElement.setAttribute("data-hero-motion-initialized", "");

  var items = document.querySelectorAll("[data-hero-motion-item]");
  if (!items.length) return;

  if (isReducedMotion()) {
    revealHeroImmediately();
    return;
  }

  // Hide hero items immediately so there is no flash of fully-rendered
  // content before the entrance sequence starts.
  document.documentElement.classList.add("hero-animating");

  try {
    runHeroEntrance();
  } catch (e) {
    console.warn("Hero stagger init failed:", e);
    revealHeroImmediately();
  }
}

function safetyTimeout() {
  setTimeout(function () {
    if (document.documentElement.classList.contains("hero-animating")) {
      revealHeroImmediately();
    }
  }, 5000);
}

function revealAllHomepageSectionsImmediately() {
  document.querySelectorAll("[data-scroll-reveal]").forEach(function (el) {
    el.style.opacity = "";
    el.style.transform = "";
    el.style.filter = "";
  });
}

function isMobile() {
  return window.innerWidth < 768;
}

function initHomepageScrollReveal() {
  if (document.documentElement.hasAttribute("data-scroll-reveal-initialized")) return;
  document.documentElement.setAttribute("data-scroll-reveal-initialized", "");

  var sections = document.querySelectorAll("[data-scroll-reveal-section]");
  if (!sections.length) return;

  var reduced = isReducedMotion();

  sections.forEach(function (section, index) {
    if (reduced) {
      section.querySelectorAll("[data-scroll-reveal]").forEach(function (el) {
        el.style.opacity = "";
        el.style.transform = "";
        el.style.filter = "";
      });
      section.setAttribute("data-scroll-reveal-complete", "true");
      return;
    }

    var initialViewportDelay = 0;
    if (index === 0) {
      var sectionTop = section.getBoundingClientRect().top;
      if (sectionTop >= 0 && sectionTop < window.innerHeight) {
        initialViewportDelay = 2.3;
      }
    }

    inView(
      section,
      function () {
        if (section.getAttribute("data-scroll-reveal-complete") === "true") return;

        var mobile = isMobile();
        var heading = section.querySelector("[data-scroll-reveal='heading']");
        var description = section.querySelector("[data-scroll-reveal='description']");
        var badge = section.querySelector("[data-scroll-reveal='badge']");
        var group = section.querySelector("[data-scroll-reveal-group]");
        var cta = section.querySelector("[data-scroll-reveal='cta']");
        var image = section.querySelector("[data-scroll-reveal='image']");
        var items = section.querySelectorAll("[data-scroll-reveal-item]");

        var headingDelay = 0;
        var isFramedHeading =
          heading &&
          (heading.classList.contains("gym-heading-frame") ||
            !!heading.querySelector(".gym-heading-frame"));
        var headingDuration = isFramedHeading
          ? mobile
            ? 0.6
            : 0.75
          : mobile
            ? 0.45
            : 0.6;

        if (badge) {
          animate(
            badge,
            {
              opacity: [0, 1],
              y: [mobile ? 12 : 20, 0],
              scale: [0.99, 1],
              filter: mobile ? ["blur(2px)", "blur(0)"] : ["blur(4px)", "blur(0)"],
            },
            { delay: initialViewportDelay, duration: headingDuration, ease: [0.22, 1, 0.36, 1] }
          );
          headingDelay += 0.08;
        }

        if (heading) {
          var headingFromY = isFramedHeading ? (mobile ? 16 : 22) : mobile ? 14 : 24;
          var headingScale = isFramedHeading ? 0.985 : 0.99;
          animate(
            heading,
            {
              opacity: [0, 1],
              y: [headingFromY, 0],
              scale: [headingScale, 1],
              filter: mobile ? ["blur(2px)", "blur(0)"] : ["blur(4px)", "blur(0)"],
            },
            { delay: headingDelay + initialViewportDelay, duration: headingDuration, ease: [0.22, 1, 0.36, 1] }
          );
          headingDelay += 0.08;
        }

        if (description) {
          animate(
            description,
            {
              opacity: [0, 1],
              y: [mobile ? 10 : 18, 0],
              filter: mobile ? ["blur(1px)", "blur(0)"] : ["blur(3px)", "blur(0)"],
            },
            {
              delay: headingDelay + initialViewportDelay,
              duration: mobile ? 0.4 : 0.55,
              ease: [0.22, 1, 0.36, 1],
            }
          );
        }

        if (image) {
          animate(
            image,
            {
              opacity: [0, 1],
              y: [mobile ? 14 : 24, 0],
              scale: [0.99, 1],
            },
            {
              delay: headingDelay + initialViewportDelay + 0.1,
              duration: mobile ? 0.45 : 0.6,
              ease: [0.22, 1, 0.36, 1],
            }
          );
        }

        if (items.length) {
          var itemDelay = headingDelay + 0.1;
          var itemStagger = mobile ? 0.05 : 0.08;
          var itemDuration = mobile ? 0.4 : 0.5;
          var itemY = mobile ? 14 : 22;

          if (items.length > 6) {
            itemStagger = 0.04;
          }
          if (items.length > 10) {
            itemStagger = 0.025;
          }

          animate(
            items,
            {
              opacity: [0, 1],
              y: [itemY, 0],
              scale: [0.985, 1],
            },
            {
              delay: stagger(itemStagger, { startDelay: itemDelay + initialViewportDelay }),
              duration: itemDuration,
              ease: [0.22, 1, 0.36, 1],
            }
          );
        }

        if (cta) {
          var ctaDelay = headingDelay + 0.12;
          if (items.length) {
            ctaDelay += Math.min(items.length * itemStagger, 0.8);
          }
          animate(
            cta,
            {
              opacity: [0, 1],
              y: [mobile ? 12 : 20, 0],
            },
            {
              delay: ctaDelay + initialViewportDelay,
              duration: mobile ? 0.4 : 0.55,
              ease: [0.22, 1, 0.36, 1],
            }
          );
        }

        section.setAttribute("data-scroll-reveal-complete", "true");
      },
      { amount: mobile ? 0.1 : 0.15 }
    );
  });
}

function initHomepageMeteors() {
  var container = document.querySelector(".gym-homepage-ambient__meteors");
  if (!container || container.hasAttribute("data-meteors-initialized")) return;
  container.setAttribute("data-meteors-initialized", "");

  var reduced = isReducedMotion();
  var premium = !!container.closest(".gym-homepage-ambient--premium");

  function countForWidth(w) {
    if (premium) {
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

function initPointerTrackButtons() {
  var buttons = document.querySelectorAll(".gym-start-now-button[data-pointer-track]");
  if (!buttons.length) return;

  var coarse =
    window.matchMedia && window.matchMedia("(pointer: coarse)").matches;
  if (coarse || isReducedMotion()) return;

  buttons.forEach(function (btn) {
    btn.addEventListener("pointermove", function (e) {
      var rect = btn.getBoundingClientRect();
      btn.style.setProperty("--pointer-x", e.clientX - rect.left + "px");
      btn.style.setProperty("--pointer-y", e.clientY - rect.top + "px");
    });
  });
}

function initAboutShine() {
  var headings = document.querySelectorAll(".gym-about-heading");
  if (!headings.length || isReducedMotion()) return;

  var observer = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add("gym-about-heading--active");
        } else {
          entry.target.classList.remove("gym-about-heading--active");
        }
      });
    },
    { threshold: 0.4 }
  );

  headings.forEach(function (h) {
    observer.observe(h);
  });
}

function initAll() {
  try {
    initHeroStagger();
  } catch (e) {
    console.warn("Hero stagger init failed:", e);
    revealHeroImmediately();
  }
  try {
    initHomepageScrollReveal();
  } catch (e) {
    console.warn("Homepage scroll reveal init failed:", e);
    revealAllHomepageSectionsImmediately();
  }
  try {
    initHomepageMeteors();
  } catch (e) {
    console.warn("Homepage meteor init failed:", e);
  }
  try {
    initPointerTrackButtons();
  } catch (e) {
    console.warn("Pointer track init failed:", e);
  }
  try {
    initAboutShine();
  } catch (e) {
    console.warn("About shine init failed:", e);
  }
  safetyTimeout();
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initAll, { once: true });
} else {
  initAll();
}
