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
    el.style.filter = "";
    el.style.visibility = "";
  });
}

function initHeroStagger() {
  var hero = document.querySelector("[data-hero-motion]");
  if (!hero) return;

  if (isReducedMotion()) {
    revealHeroImmediately();
    return;
  }

  document.documentElement.classList.add("hero-animating");

  var sequences = [
    { item: "brand", delay: 0.05, duration: 0.5 },
    { item: "heading", delay: 0.25, duration: 1.0 },
    { item: "description", delay: 0.95, duration: 0.8 },
    { item: "actions", delay: 1.7, duration: 0.7 },
  ];

  sequences.forEach(function (seq) {
    var el = hero.querySelector('[data-hero-motion-item="' + seq.item + '"]');
    if (!el) return;

    animate(
      el,
      {
        opacity: [0, 1],
        transform: [
          "translateY(28px) scale(0.985)",
          "translateY(0) scale(1)",
        ],
        filter: ["blur(6px)", "blur(0)"],
      },
      {
        delay: seq.delay,
        duration: seq.duration,
        ease: [0.22, 1, 0.36, 1],
      }
    ).then(function () {
      el.style.opacity = "";
      el.style.filter = "";
      el.style.transform = "";
    });
  });

  var ctaPrimary = hero.querySelector("[data-hero-cta-primary]");
  if (ctaPrimary) {
    hover(ctaPrimary, function () {
      animate(ctaPrimary, { scale: 1.03 }, { duration: 0.2, ease: "ease-out" });
      return function () {
        animate(ctaPrimary, { scale: 1 }, { duration: 0.15, ease: "ease-out" });
      };
    });
    press(ctaPrimary, function () {
      animate(ctaPrimary, { scale: 0.98 }, { duration: 0.1, ease: "ease-out" });
      return function () {
        animate(ctaPrimary, { scale: 1 }, { duration: 0.1, ease: "ease-out" });
      };
    });
  }
}



function safetyTimeout() {
  setTimeout(function () {
    if (document.documentElement.classList.contains("hero-animating")) {
      revealHeroImmediately();
    }
  }, 4000);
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
