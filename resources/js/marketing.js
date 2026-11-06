const eventNames = new Set([
  "demo_cta_clicked",
  "pilot_cta_clicked",
  "contact_form_started",
  "contact_form_submitted",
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
document
  .querySelector("[data-reset-analytics]")
  ?.addEventListener("click", () => {
    try {
      localStorage.removeItem("ovozmind.analytics");
    } catch {
      /* Storage may be disabled. */
    }
    location.reload();
  });
const menuButton = document.querySelector(".menu-toggle");
const menu = document.querySelector("#main-navigation");
function closeMenu() {
  menu?.classList.remove("is-open");
  menuButton?.setAttribute("aria-expanded", "false");
  menuButton?.setAttribute("aria-label", "Открыть меню");
}
menuButton?.addEventListener("click", () => {
  const open = menu.classList.toggle("is-open");
  menuButton.setAttribute("aria-expanded", String(open));
  menuButton.setAttribute("aria-label", open ? "Закрыть меню" : "Открыть меню");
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
const form = document.querySelector("#contact-form");
if (form) {
  let started = false;
  let pending = false;
  let submitted = false;
  form.addEventListener("focusin", () => {
    if (!started) {
      started = true;
      track("contact_form_started");
    }
  });
  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    if (pending || submitted) return;
    const status = form.querySelector(".form-status");
    const button = form.querySelector("[type=submit]");
    const originalLabel = button.innerHTML;
    form.querySelectorAll(".field-error").forEach((item) => {
      item.textContent = "";
    });
    form
      .querySelectorAll("[aria-invalid]")
      .forEach((item) => item.removeAttribute("aria-invalid"));
    status.hidden = true;
    status.classList.remove("is-success");
    pending = true;
    button.disabled = true;
    button.textContent = "Отправляем…";
    form.setAttribute("aria-busy", "true");
    try {
      const response = await fetch(form.action, {
        method: "POST",
        body: new FormData(form),
        headers: { Accept: "application/json" },
        credentials: "same-origin",
      });
      const data = await response.json().catch(() => ({}));
      if (!response.ok) {
        if (response.status === 422 && data.errors) {
          Object.entries(data.errors).forEach(([name, messages]) => {
            const error = document.getElementById(`error-${name}`);
            const input = form.elements.namedItem(name);
            if (error) error.textContent = messages[0];
            if (input && input.type !== "hidden")
              input.setAttribute("aria-invalid", "true");
          });
          throw new Error(
            data.errors.submission_token?.[0] ||
              "Проверьте данные формы и попробуйте снова.",
          );
        }
        if (response.status === 419)
          throw new Error(
            "Сессия истекла. Обновите страницу и повторите отправку.",
          );
        throw new Error(
          data.message && response.status < 500
            ? data.message
            : "Не удалось принять заявку. Попробуйте позже.",
        );
      }
      if (typeof data.message !== "string")
        throw new Error(
          "Не удалось подтвердить прием заявки. Попробуйте позже.",
        );
      submitted = true;
      status.textContent = data.message;
      status.classList.add("is-success");
      button.textContent = "Заявка принята ✓";
      form.reset();
      track("contact_form_submitted");
    } catch (error) {
      status.textContent =
        error instanceof TypeError
          ? "Нет связи с сервером. Проверьте интернет и повторите отправку."
          : error.message;
      button.disabled = false;
      button.innerHTML = originalLabel;
    } finally {
      pending = false;
      form.removeAttribute("aria-busy");
      status.hidden = false;
      status.focus();
    }
  });
}
