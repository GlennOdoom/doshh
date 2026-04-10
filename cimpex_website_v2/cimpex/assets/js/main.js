/* ═══════════════════════════════════════════════════════════════════
   CIMPEX LTD — Elite JS v2
   ═══════════════════════════════════════════════════════════════════ */

// ── Custom Cursor — dot only, ring removed ───────────────────────
const dot = document.getElementById('cursorDot');
let mouseX = 0, mouseY = 0;

if (dot && window.matchMedia('(hover: hover)').matches) {
    document.addEventListener('mousemove', e => {
        mouseX = e.clientX;
        mouseY = e.clientY;
        dot.style.left = mouseX + 'px';
        dot.style.top  = mouseY + 'px';
    });

    const hoverEls = document.querySelectorAll('a, button, .card, .project-card, .finance-type, .hero-stat-card, .team-card');
    hoverEls.forEach(el => {
        el.addEventListener('mouseenter', () => document.body.classList.add('cursor-hover'));
        el.addEventListener('mouseleave', () => document.body.classList.remove('cursor-hover'));
    });
}

// ── Header Scroll ────────────────────────────────────────────────
const header = document.getElementById('site-header');
window.addEventListener('scroll', () => {
    header.classList.toggle('scrolled', window.scrollY > 40);
}, { passive: true });

// ── Mobile Menu ──────────────────────────────────────────────────
const menuToggle = document.getElementById('menu-toggle');
const mainNav    = document.getElementById('main-nav');

if (menuToggle && mainNav) {
    menuToggle.addEventListener('click', () => {
        const isOpen = mainNav.classList.toggle('open');
        menuToggle.classList.toggle('open', isOpen);
        document.body.style.overflow = isOpen ? 'hidden' : '';
    });

    mainNav.querySelectorAll('a').forEach(a => {
        a.addEventListener('click', () => {
            mainNav.classList.remove('open');
            menuToggle.classList.remove('open');
            document.body.style.overflow = '';
        });
    });

    document.addEventListener('click', e => {
        if (!header.contains(e.target) && mainNav.classList.contains('open')) {
            mainNav.classList.remove('open');
            menuToggle.classList.remove('open');
            document.body.style.overflow = '';
        }
    });
}

// ── Scroll Reveal ────────────────────────────────────────────────
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            revealObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

document.querySelectorAll('.fade-up').forEach(el => revealObserver.observe(el));

// ── Service Tabs ─────────────────────────────────────────────────
document.querySelectorAll('.service-tab').forEach(tab => {
    tab.addEventListener('click', () => {
        const target = tab.dataset.target;
        document.querySelectorAll('.service-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.service-panel').forEach(p => {
            p.classList.remove('active');
            p.style.opacity = '0';
        });
        tab.classList.add('active');
        const panel = document.getElementById(target);
        if (panel) {
            panel.classList.add('active');
            requestAnimationFrame(() => {
                panel.style.transition = 'opacity 0.4s ease';
                panel.style.opacity = '1';
            });
        }
    });
});

// ── Smooth Parallax on bg-section elements ───────────────────────
// Subtle depth shift on scroll for sections with background images
const bgSections = document.querySelectorAll('.bg-section');
if (bgSections.length && !window.matchMedia('(max-width: 768px)').matches) {
    const shiftBg = () => {
        const scrollY = window.scrollY;
        bgSections.forEach(sec => {
            const rect = sec.getBoundingClientRect();
            if (rect.bottom < 0 || rect.top > window.innerHeight) return;
            const pct = ((scrollY - (sec.offsetTop - window.innerHeight)) / (sec.offsetHeight + window.innerHeight));
            const shift = (pct * 20).toFixed(2); // subtle 0–20% vertical shift
            sec.style.setProperty('--bg-shift', `${shift}%`);
        });
    };
    window.addEventListener('scroll', shiftBg, { passive: true });
}

// ── Hero background orbs parallax ────────────────────────────────
const orbs = document.querySelectorAll('.hero-bg-orb');
if (orbs.length) {
    window.addEventListener('scroll', () => {
        const y = window.scrollY;
        orbs.forEach((orb, i) => {
            const speed = i === 0 ? 0.12 : 0.08;
            orb.style.transform = `translateY(${y * speed}px)`;
        });
    }, { passive: true });
}

// ── Count-up for stats ───────────────────────────────────────────
function countUp(el, target, duration = 1400, suffix = '') {
    const start = performance.now();
    const isFloat = String(target).includes('.');
    const update = (now) => {
        const elapsed = now - start;
        const progress = Math.min(elapsed / duration, 1);
        const ease = 1 - Math.pow(1 - progress, 3);
        const value = ease * target;
        el.textContent = (isFloat ? value.toFixed(1) : Math.floor(value)) + suffix;
        if (progress < 1) requestAnimationFrame(update);
    };
    requestAnimationFrame(update);
}

const statObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const el = entry.target;
            const raw = el.dataset.count;
            const suffix = el.dataset.suffix || '';
            if (raw) countUp(el, parseFloat(raw), 1600, suffix);
            statObserver.unobserve(el);
        }
    });
}, { threshold: 0.5 });

document.querySelectorAll('[data-count]').forEach(el => statObserver.observe(el));

// ── Hero title shimmer on load ────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const heroTitle = document.querySelector('.hero-title');
    if (heroTitle) {
        setTimeout(() => heroTitle.classList.add('loaded'), 600);
    }
});