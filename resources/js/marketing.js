const eventNames = new Set([
  "demo_cta_clicked",
  "pilot_cta_clicked",
  "contact_form_started",
  "language_changed",
]);
let analyticsAllowed = false;
let analyticsLoaded = false;
const gtag = function () {
  window.dataLayer = window.dataLayer || [];
  window.dataLayer.push(arguments);
};
const readConsent = () => {
  try {
    return localStorage.getItem("ovozmind.analytics");
  } catch {
    return null;
  }
};
const track = (name, language) => {
  if (!eventNames.has(name)) return;
  const detail = { event: name };
  if (["ru", "uz", "en"].includes(language)) detail.language = language;
  document.dispatchEvent(new CustomEvent("ovozmind:analytics", { detail }));
  if (analyticsAllowed) {
    window.dataLayer = window.dataLayer || [];
    if (document.body.dataset.ga4Id && !document.body.dataset.gtmId) {
      gtag("event", name, language ? { language } : {});
    } else window.dataLayer.push(detail);
  }
};
function loadAnalytics() {
  if (analyticsLoaded || document.body.dataset.analyticsEnabled !== "true")
    return;
  analyticsLoaded = true;
  window.dataLayer = window.dataLayer || [];
  const ga = document.body.dataset.ga4Id;
  const gtm = document.body.dataset.gtmId;
  if (/^GTM-[A-Z0-9]+$/.test(gtm || "")) {
    window.dataLayer.push({ "gtm.start": Date.now(), event: "gtm.js" });
    const script = document.createElement("script");
    script.async = true;
    script.src = `https://www.googletagmanager.com/gtm.js?id=${encodeURIComponent(gtm)}`;
    document.head.append(script);
  } else if (/^G-[A-Z0-9]+$/.test(ga || "")) {
    gtag("js", new Date());
    gtag("config", ga, { send_page_view: false });
    gtag("event", "page_view", {
      page_location: location.origin + location.pathname,
      page_title: document.title,
    });
    const script = document.createElement("script");
    script.async = true;
    script.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(ga)}`;
    document.head.append(script);
  }
}
const consentBanner = document.querySelector(".analytics-consent");
if (consentBanner) {
  analyticsAllowed = readConsent() === "accepted";
  consentBanner.hidden = readConsent() !== null;
  if (analyticsAllowed) loadAnalytics();
  document.querySelectorAll("[data-consent]").forEach((button) =>
    button.addEventListener("click", () => {
      const value = button.dataset.consent;
      try {
        localStorage.setItem("ovozmind.analytics", value);
      } catch {
        /* In-memory choice still works. */
      }
      analyticsAllowed = value === "accepted";
      consentBanner.hidden = true;
      if (analyticsAllowed) loadAnalytics();
    }),
  );
}
const menuButton = document.querySelector(".menu-toggle");
const menu = document.querySelector("#main-navigation");
const openMenuLabel = menuButton?.getAttribute("aria-label");
function closeMenu() {
  menu?.classList.remove("is-open");
  menuButton?.setAttribute("aria-expanded", "false");
  menuButton?.setAttribute("aria-label", openMenuLabel);
}
menuButton?.addEventListener("click", () => {
  const open = menu.classList.toggle("is-open");
  menuButton.setAttribute("aria-expanded", String(open));
  menuButton.setAttribute(
    "aria-label",
    open ? menuButton.dataset.closeLabel : openMenuLabel,
  );
});
menu
  ?.querySelectorAll("a")
  .forEach((link) => link.addEventListener("click", closeMenu));

const header = menu?.closest(".site-header");
const sections = Array.from(
  menu?.querySelectorAll(".section-link") ?? [],
  (link) => ({
    link,
    section: document.getElementById(link.hash.slice(1)),
  }),
).filter(({ section }) => section);
if (sections.length) {
  let activeLink;
  let pendingFrame = false;

  function updateActiveSection() {
    pendingFrame = false;
    const readingLine = header.getBoundingClientRect().bottom + 24;
    const current = sections.findLast(
      ({ section }) => section.getBoundingClientRect().top <= readingLine,
    )?.link;
    if (current === activeLink) return;
    activeLink?.removeAttribute("aria-current");
    current?.setAttribute("aria-current", "location");
    activeLink = current;

    const hash = current?.hash ?? "";
    const hasSectionHash = sections.some(
      ({ link }) => link.hash === location.hash,
    );
    if (hash !== location.hash && (current || hasSectionHash)) {
      const url = new URL(location.href);
      url.hash = hash;
      history.replaceState(history.state, "", url);
    }
  }

  function scheduleSectionUpdate() {
    if (pendingFrame) return;
    pendingFrame = true;
    requestAnimationFrame(updateActiveSection);
  }

  window.addEventListener("scroll", scheduleSectionUpdate, { passive: true });
  window.addEventListener("resize", scheduleSectionUpdate);
  window.addEventListener("pageshow", scheduleSectionUpdate);
  updateActiveSection();
}

document.addEventListener("keydown", (event) => {
  if (event.key === "Escape" && menu?.classList.contains("is-open")) {
    closeMenu();
    menuButton?.focus();
  }
});
document.addEventListener("click", (event) => {
  const link = event.target.closest("a");
  if (!link) return;
  if (link.dataset.event) track(link.dataset.event);
  if (link.dataset.language) {
    track("language_changed", link.dataset.language);
    if (location.hash) {
      const url = new URL(link.href);
      url.hash = location.hash;
      link.href = url.href;
    }
  }
  if (link.dataset.scenario) {
    const field = document.querySelector("input[name=scenario]");
    if (field) field.value = link.dataset.scenario;
  }
});
const tabs = [...document.querySelectorAll("[data-preview]")];
const preview = document.querySelector(".preview-container");
if (tabs.length && preview) {
  let selectedIndex = tabs.findIndex(
    (tab) => tab.getAttribute("aria-selected") === "true",
  );
  const panels = tabs.map((tab) =>
    document.getElementById(tab.getAttribute("aria-controls")),
  );

  function selectTab(index, direction = Math.sign(index - selectedIndex)) {
    if (index === selectedIndex) return;
    preview.dataset.slideDirection = direction < 0 ? "backward" : "forward";
    preview.classList.add("is-in-view");
    tabs.forEach((tab, tabIndex) => {
      const selected = tabIndex === index;
      tab.setAttribute("aria-selected", String(selected));
      tab.tabIndex = selected ? 0 : -1;
      panels[tabIndex].hidden = !selected;
    });
    selectedIndex = index;
  }

  tabs.forEach((tab, index) => {
    tab.addEventListener("click", () => selectTab(index));
    tab.addEventListener("keydown", (event) => {
      const direction = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
      let next;
      if (direction) next = (index + direction + tabs.length) % tabs.length;
      if (event.key === "Home") next = 0;
      if (event.key === "End") next = tabs.length - 1;
      if (next === undefined) return;
      event.preventDefault();
      selectTab(next, direction);
      tabs[next].focus({ preventScroll: true });
    });
  });

  const observer = new IntersectionObserver(
    ([entry]) => {
      if (!entry.isIntersecting) return;
      preview.classList.add("is-in-view");
      observer.disconnect();
    },
    { threshold: 0.12 },
  );
  observer.observe(preview);

  let touchStart;
  preview.addEventListener(
    "touchstart",
    (event) => {
      // The demo tables have their own horizontal scroll area.
      touchStart =
        event.touches.length === 1 && !event.target.closest(".table-scroll")
          ? event.touches[0]
          : null;
    },
    { passive: true },
  );
  preview.addEventListener("touchcancel", () => {
    touchStart = null;
  });
  preview.addEventListener(
    "touchend",
    (event) => {
      if (!touchStart) return;
      const touch = event.changedTouches[0];
      const dx = touch.clientX - touchStart.clientX;
      const dy = touch.clientY - touchStart.clientY;
      touchStart = null;
      if (Math.abs(dx) < 55 || Math.abs(dx) <= Math.abs(dy) * 1.5) return;
      const direction = dx < 0 ? 1 : -1;
      selectTab(
        (selectedIndex + direction + tabs.length) % tabs.length,
        direction,
      );
    },
    { passive: true },
  );
}
const faqMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
const faqToggles = new Map();
document.querySelectorAll(".faq-item").forEach((item) => {
  const summary = item.querySelector("summary");
  const answer = item.querySelector(".faq-answer");
  if (!answer?.animate) return;

  // Native grouping closes the previous answer before it can animate.
  item.removeAttribute("name");
  let expanded = item.open;
  let animation;

  function finishTransition() {
    item.open = expanded;
    animation?.cancel();
    animation = null;
    summary.removeAttribute("aria-expanded");
  }

  function setExpanded(open) {
    if (expanded === open) return;
    expanded = open;
    const startHeight = item.open ? answer.getBoundingClientRect().height : 0;
    animation?.cancel();
    summary.setAttribute("aria-expanded", String(open));

    if (faqMotion.matches) {
      finishTransition();
      return;
    }

    // Keep the native disclosure open until its content has finished shrinking.
    item.open = true;
    const nextAnimation = answer.animate(
      [
        { height: `${startHeight}px` },
        { height: `${open ? answer.scrollHeight : 0}px` },
      ],
      { duration: 260, easing: "cubic-bezier(0.2, 0.7, 0.3, 1)", fill: "both" },
    );
    animation = nextAnimation;
    nextAnimation.onfinish = () => {
      if (animation === nextAnimation) finishTransition();
    };
  }

  faqToggles.set(item, setExpanded);
  summary.addEventListener("click", (event) => {
    event.preventDefault();
    const open = !expanded;
    if (open) {
      faqToggles.forEach((toggle, other) => {
        if (other !== item) toggle(false);
      });
    }
    setExpanded(open);
  });
  faqMotion.addEventListener("change", () => {
    if (faqMotion.matches) finishTransition();
  });
});

async function getContactRecaptchaToken(siteKey, action) {
  if (!siteKey) throw new Error("Missing reCAPTCHA site key");

  let script;
  let timer;
  const verify = async () => {
    if (!window.grecaptcha?.enterprise) {
      await new Promise((resolve, reject) => {
        script = document.createElement("script");
        script.src = `https://www.google.com/recaptcha/enterprise.js?render=${encodeURIComponent(siteKey)}`;
        script.onload = resolve;
        script.onerror = () => reject(new Error("Could not load reCAPTCHA"));
        document.head.append(script);
      });
    }

    const recaptcha = window.grecaptcha.enterprise;
    await new Promise((resolve) => recaptcha.ready(resolve));
    return recaptcha.execute(siteKey, { action });
  };
  const timeout = new Promise((_, reject) => {
    timer = window.setTimeout(() => reject(new Error("reCAPTCHA timed out")), 10000);
  });

  try {
    return await Promise.race([verify(), timeout]);
  } catch (error) {
    script?.remove();
    throw error;
  } finally {
    window.clearTimeout(timer);
  }
}

const form = document.querySelector("#contact-form[action]");
if (form) {
  const email = form.elements.namedItem("email");
  const phone = form.elements.namedItem("phone");
  const button = form.querySelector('button[type="submit"]');
  const idleLabel = button.querySelector("[data-contact-idle]");
  const pendingLabel = button.querySelector("[data-contact-pending]");
  const recaptchaToken = form.elements.namedItem("recaptcha_token");
  const recaptchaError = form.querySelector("[data-recaptcha-error]");

  const updateRequiredContact = () => {
    email.required = !phone.value.trim();
  };
  const setSubmitting = (submitting) => {
    button.disabled = submitting;
    idleLabel.hidden = submitting;
    pendingLabel.hidden = !submitting;
  };

  phone.addEventListener("input", updateRequiredContact);
  form.addEventListener("submit", async (event) => {
    if (button.disabled) {
      event.preventDefault();
      return;
    }
    setSubmitting(true);
    if (!recaptchaToken) return;

    event.preventDefault();
    recaptchaError.hidden = true;
    try {
      recaptchaToken.value = await getContactRecaptchaToken(
        form.dataset.recaptchaSiteKey,
        form.dataset.recaptchaAction,
      );
      if (form.reportValidity()) {
        form.submit();
        return;
      }
    } catch {
      recaptchaError.hidden = false;
      recaptchaError.focus();
    }
    setSubmitting(false);
  });
  window.addEventListener("pageshow", () => {
    setSubmitting(false);
    if (recaptchaToken) recaptchaToken.value = "";
  });
  form.addEventListener("focusin", () => track("contact_form_started"), {
    once: true,
  });
  updateRequiredContact();
}
