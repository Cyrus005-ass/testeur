'use strict';

const Theme = {
  key: 'cy_theme',
  init() {
    const saved = localStorage.getItem(this.key) || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    this.apply(saved);
  },
  apply(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem(this.key, theme);
    document.querySelectorAll('.theme-toggle-icon').forEach((icon) => {
      icon.innerHTML = theme === 'dark'
        ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3a1 1 0 0 1 1 1v1a1 1 0 1 1-2 0V4a1 1 0 0 1 1-1Zm0 15a1 1 0 0 1 1 1v1a1 1 0 1 1-2 0v-1a1 1 0 0 1 1-1Zm8-7a1 1 0 1 1 0 2h-1a1 1 0 1 1 0-2h1ZM6 12a1 1 0 0 1-1 1H4a1 1 0 1 1 0-2h1a1 1 0 0 1 1 1Zm11.657-5.657a1 1 0 0 1 1.414 1.414l-.707.707A1 1 0 0 1 16.95 7.05l.707-.707ZM7.05 16.95a1 1 0 0 1 1.414 1.414l-.707.707a1 1 0 1 1-1.414-1.414l.707-.707Zm11.314 1.414a1 1 0 0 1-1.414 0l-.707-.707a1 1 0 0 1 1.414-1.414l.707.707a1 1 0 0 1 0 1.414ZM8.464 7.757A1 1 0 0 1 7.05 6.343l.707-.707a1 1 0 1 1 1.414 1.414l-.707.707ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Z"/></svg>'
        : '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3c0 .3 0 .61.05.91A7 7 0 0 0 20.09 12c.29.05.61.05.91.05Z"/></svg>';
    });
  },
  toggle() {
    this.apply(document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
  }
};

function initReveal() {
  const elements = document.querySelectorAll('.reveal');
  if (!elements.length) return;

  if (!('IntersectionObserver' in window)) {
    elements.forEach((element) => element.classList.add('visible'));
    return;
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });

  elements.forEach((element) => observer.observe(element));
}

function initThemeButtons() {
  document.querySelectorAll('.theme-toggle').forEach((button) => {
    button.addEventListener('click', () => Theme.toggle());
  });
}

function initClipboard() {
  document.querySelectorAll('[data-copy]').forEach((button) => {
    button.addEventListener('click', async () => {
      const value = button.getAttribute('data-copy');
      if (!value) return;

      const defaultLabel = button.getAttribute('data-label') || 'Copy';
      const copiedLabel = button.getAttribute('data-copied-label') || 'Copied';
      const errorLabel = button.getAttribute('data-error-label') || 'Error';

      try {
        await navigator.clipboard.writeText(value);
        button.textContent = copiedLabel;
        window.setTimeout(() => {
          button.textContent = defaultLabel;
        }, 1600);
      } catch (error) {
        button.textContent = errorLabel;
        window.setTimeout(() => {
          button.textContent = defaultLabel;
        }, 1600);
      }
    });
  });
}

function initRating() {
  document.querySelectorAll('.rating-stars').forEach((wrap) => {
    const input = document.getElementById(wrap.dataset.input || '');
    const stars = wrap.querySelectorAll('.star');

    const paint = (value) => {
      stars.forEach((item, itemIndex) => {
        item.classList.toggle('active', itemIndex < value);
      });
    };

    const initial = Number(input?.value || 0);
    if (initial > 0) paint(initial);

    stars.forEach((star, index) => {
      star.addEventListener('click', () => {
        if (input) input.value = String(index + 1);
        paint(index + 1);
      });
    });
  });
}

function initAlerts() {
  document.querySelectorAll('[data-auto-dismiss]').forEach((alert) => {
    window.setTimeout(() => {
      alert.style.opacity = '0';
      alert.style.transform = 'translateY(-8px)';
      alert.style.transition = 'all .25s ease';
      window.setTimeout(() => alert.remove(), 250);
    }, Number(alert.dataset.autoDismiss || 4500));
  });
}

function initImagePreview() {
  document.querySelectorAll('[data-preview-target]').forEach((input) => {
    input.addEventListener('change', (event) => {
      const target = document.getElementById(input.dataset.previewTarget || '');
      const file = event.target.files && event.target.files[0];
      if (!target || !file) return;

      const reader = new FileReader();
      reader.onload = (loadEvent) => {
        target.src = String(loadEvent.target?.result || '');
        target.hidden = false;
      };
      reader.readAsDataURL(file);
    });
  });
}

function initMobileNav() {
  const triggers = document.querySelectorAll('[data-mobile-nav]');
  if (!triggers.length) return;

  const closeMenu = (trigger, nav) => {
    nav.classList.remove('is-open');
    trigger.setAttribute('aria-expanded', 'false');
  };

  triggers.forEach((trigger) => {
    const targetId = trigger.getAttribute('data-mobile-nav') || trigger.getAttribute('aria-controls') || 'marketing-nav-links';
    const nav = document.getElementById(targetId);
    if (!nav) return;

    trigger.setAttribute('aria-expanded', 'false');
    trigger.setAttribute('aria-controls', targetId);

    trigger.addEventListener('click', () => {
      const isOpen = nav.classList.toggle('is-open');
      trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

      triggers.forEach((otherTrigger) => {
        if (otherTrigger === trigger) return;
        const otherTargetId = otherTrigger.getAttribute('data-mobile-nav') || otherTrigger.getAttribute('aria-controls');
        const otherNav = otherTargetId ? document.getElementById(otherTargetId) : null;
        if (otherNav) closeMenu(otherTrigger, otherNav);
      });
    });

    nav.querySelectorAll('a, button[type="submit"]').forEach((item) => {
      item.addEventListener('click', () => closeMenu(trigger, nav));
    });

    document.addEventListener('click', (event) => {
      if (!nav.classList.contains('is-open')) return;
      if (nav.contains(event.target) || trigger.contains(event.target)) return;
      closeMenu(trigger, nav);
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth > 960) closeMenu(trigger, nav);
    });
  });
}

function initFixedNavbar() {
  const navbar = document.querySelector('.navbar');
  if (!navbar) return;

  const sync = () => {
    navbar.classList.toggle('is-scrolled', window.scrollY > 8);
  };

  sync();
  window.addEventListener('scroll', sync, { passive: true });
}

function initReactiveCharts() {
  document.querySelectorAll('[data-reactive-chart]').forEach((chart) => {
    const value = chart.querySelector('.chart-live-value');
    const change = chart.querySelector('.chart-live-change');
    const insight = chart.querySelector('[data-chart-insight]');
    const points = chart.querySelectorAll('[data-chart-point]');
    if (!value || !change || !points.length) return;

    const activate = (point) => {
      points.forEach((item) => item.classList.toggle('is-active', item === point));
      value.textContent = point.dataset.value || value.textContent;
      change.textContent = point.dataset.change || change.textContent;
      change.classList.toggle('is-up', point.dataset.trend === 'is-up');
      change.classList.toggle('is-down', point.dataset.trend === 'is-down');
      chart.classList.toggle('is-up', point.dataset.trend === 'is-up');
      chart.classList.toggle('is-down', point.dataset.trend === 'is-down');
      if (insight && point.dataset.insight) {
        insight.textContent = point.dataset.insight;
      }
    };

    points.forEach((point) => {
      point.addEventListener('mouseenter', () => activate(point));
      point.addEventListener('focus', () => activate(point));
      point.addEventListener('click', () => activate(point));
    });
  });
}

document.addEventListener('DOMContentLoaded', () => {
  Theme.init();
  initFixedNavbar();
  initReveal();
  initThemeButtons();
  initClipboard();
  initRating();
  initAlerts();
  initImagePreview();
  initMobileNav();
  initReactiveCharts();
});
