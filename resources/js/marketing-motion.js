const motionPreference = window.matchMedia("(prefers-reduced-motion: reduce)");
const desktopViewport = window.matchMedia("(min-width: 992px)");
const hero = document.querySelector(".hero");
const signalField = document.querySelector(".signal-field");

// Animate on entry without hiding content before JavaScript runs.
const revealTargets = document.querySelectorAll(
  ".hero-visual, .section-heading, .problem-row, .feature-card, " +
    ".process-grid > li, .benefits-grid > article, .industry-card, " +
    ".integration-item, .language-inner, .implementation-grid > li, " +
    ".security-grid > article, .final-cta .row, .quality-chart",
);
const revealObserver = new IntersectionObserver(
  (entries) => {
    const enteringEntries = entries.filter((entry) => entry.isIntersecting);
    enteringEntries.forEach(({ target }, index) => {
      revealObserver.unobserve(target);
      if (motionPreference.matches) return;
      target.style.setProperty(
        "--reveal-delay",
        `${Math.min(index, 3) * 70}ms`,
      );
      target.classList.add("motion-enter");
    });
  },
  { threshold: 0.08 },
);

revealTargets.forEach((target) => revealObserver.observe(target));

let heroVisible = false;
let pendingFrame = 0;

function updateParallax() {
  pendingFrame = 0;
  const offset = Math.min(
    32,
    Math.max(0, -hero.getBoundingClientRect().top * 0.07),
  );
  signalField.style.transform = `translate3d(0, ${offset}px, 0)`;
}

function scheduleParallax() {
  if (
    !heroVisible ||
    pendingFrame ||
    motionPreference.matches ||
    !desktopViewport.matches
  )
    return;
  pendingFrame = requestAnimationFrame(updateParallax);
}

function resetMotion() {
  cancelAnimationFrame(pendingFrame);
  pendingFrame = 0;
  signalField?.style.removeProperty("transform");
  if (motionPreference.matches) {
    revealTargets.forEach((target) => target.classList.remove("motion-enter"));
  } else if (hero) scheduleParallax();
}

motionPreference.addEventListener("change", resetMotion);
desktopViewport.addEventListener("change", resetMotion);

if (hero && signalField) {
  const heroObserver = new IntersectionObserver(([entry]) => {
    heroVisible = entry.isIntersecting;
    scheduleParallax();
  });
  heroObserver.observe(hero);
  window.addEventListener("scroll", scheduleParallax, { passive: true });
}
