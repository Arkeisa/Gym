import { animate, stagger, hover, press, inView } from "motion";
import { initThreadsBackgrounds } from "./public/threads-background";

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

  var items = hero.querySelectorAll("[data-hero-motion-item]");
  if (!items.length) return;

  if (isReducedMotion()) {
    revealHeroImmediately();
    return;
  }

  document.documentElement.classList.add("hero-animating");

  animate(
    items,
    {
      opacity: [0, 1],
      transform: [
        "translateY(24px) scale(0.985)",
        "translateY(0) scale(1)",
      ],
      filter: ["blur(5px)", "blur(0)"],
    },
    {
      delay: stagger(0.09, { startDelay: 0.1 }),
      duration: 0.65,
      ease: [0.22, 1, 0.36, 1],
    }
  ).then(function () {
    items.forEach(function (el) {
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

  var ctaSecondary = hero.querySelector("[data-hero-cta-secondary]");
  if (ctaSecondary) {
    hover(ctaSecondary, function () {
      animate(ctaSecondary, { scale: 1.02 }, { duration: 0.2, ease: "ease-out" });
      return function () {
        animate(ctaSecondary, { scale: 1 }, { duration: 0.15, ease: "ease-out" });
      };
    });
    press(ctaSecondary, function () {
      animate(ctaSecondary, { scale: 0.98 }, { duration: 0.1, ease: "ease-out" });
      return function () {
        animate(ctaSecondary, { scale: 1 }, { duration: 0.1, ease: "ease-out" });
      };
    });
  }
}



function safetyTimeout() {
  setTimeout(function () {
    if (document.documentElement.classList.contains("hero-animating")) {
      revealHeroImmediately();
    }
  }, 3000);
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

  sections.forEach(function (section) {
    if (reduced) {
      section.querySelectorAll("[data-scroll-reveal]").forEach(function (el) {
        el.style.opacity = "";
        el.style.transform = "";
        el.style.filter = "";
      });
      section.setAttribute("data-scroll-reveal-complete", "true");
      return;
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
        var headingDuration = mobile ? 0.45 : 0.6;

        if (badge) {
          animate(
            badge,
            {
              opacity: [0, 1],
              y: [mobile ? 12 : 20, 0],
              scale: [0.99, 1],
              filter: mobile ? ["blur(2px)", "blur(0)"] : ["blur(4px)", "blur(0)"],
            },
            { duration: headingDuration, ease: [0.22, 1, 0.36, 1] }
          );
          headingDelay += 0.08;
        }

        if (heading) {
          animate(
            heading,
            {
              opacity: [0, 1],
              y: [mobile ? 14 : 24, 0],
              scale: [0.99, 1],
              filter: mobile ? ["blur(2px)", "blur(0)"] : ["blur(4px)", "blur(0)"],
            },
            { delay: headingDelay, duration: headingDuration, ease: [0.22, 1, 0.36, 1] }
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
              delay: headingDelay,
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
              delay: headingDelay + 0.1,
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
              delay: stagger(itemStagger, { startDelay: itemDelay }),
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
              delay: ctaDelay,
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

function initAll() {
  try {
    initHeroStagger();
  } catch (e) {
    console.warn("Hero stagger init failed:", e);
    revealHeroImmediately();
  }
  try {
    initThreadsBackgrounds();
  } catch (e) {
    console.warn("Threads background init failed:", e);
  }
  try {
    initHomepageScrollReveal();
  } catch (e) {
    console.warn("Homepage scroll reveal init failed:", e);
    revealAllHomepageSectionsImmediately();
  }
  safetyTimeout();
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initAll, { once: true });
} else {
  initAll();
}
