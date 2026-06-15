/**
 * faculty-section.js
 * Faculty section interactivity for BZU CS Department
 * — Filter by rank
 * — Scroll-triggered card entrance animations (AOS-style, vanilla)
 * — Sticky navbar scroll shrink
 * — Mobile nav collapse on link click
 * — Filter count badges
 */

(function () {
  'use strict';

  /* ────────────────────────────────────────────────────────────
     UTILITY
     ──────────────────────────────────────────────────────────── */

  /**
   * Run callback when DOM is ready.
   */
  function ready(fn) {
    if (document.readyState !== 'loading') { fn(); }
    else { document.addEventListener('DOMContentLoaded', fn); }
  }

  /**
   * Query one element.
   * @param {string} sel
   * @param {Element} [ctx=document]
   */
  function qs(sel, ctx) { return (ctx || document).querySelector(sel); }

  /**
   * Query all elements as Array.
   * @param {string} sel
   * @param {Element} [ctx=document]
   */
  function qsa(sel, ctx) { return Array.from((ctx || document).querySelectorAll(sel)); }


  /* ────────────────────────────────────────────────────────────
     FILTER COUNTS
     Count cards per rank and populate badge spans.
     ──────────────────────────────────────────────────────────── */

  function initFilterCounts() {
    var cards = qsa('.fs-card[data-rank]');
    var total = cards.length;

    // Set "All" count
    var allBadge = qs('#count-all');
    if (allBadge) allBadge.textContent = total;

    // Count per rank
    var rankMap = {};
    cards.forEach(function (card) {
      var r = card.getAttribute('data-rank');
      rankMap[r] = (rankMap[r] || 0) + 1;
    });

    Object.keys(rankMap).forEach(function (rank) {
      var badge = qs('#count-' + rank);
      if (badge) badge.textContent = rankMap[rank];
    });
  }


  /* ────────────────────────────────────────────────────────────
     FILTER LOGIC
     Show/hide cards by data-rank when filter button clicked.
     Smooth: hidden cards use opacity + height transition.
     ──────────────────────────────────────────────────────────── */

  function initFilters() {
    var filterBtns = qsa('.fs-filter-btn');
    var cards      = qsa('.fs-card[data-rank]');
    var noResults  = qs('#noResults');
    var grid       = qs('#facultyGrid');

    if (!filterBtns.length || !cards.length) return;

    filterBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {

        // Update active state
        filterBtns.forEach(function (b) {
          b.classList.remove('active');
          b.setAttribute('aria-selected', 'false');
        });
        btn.classList.add('active');
        btn.setAttribute('aria-selected', 'true');

        var filter = btn.getAttribute('data-filter');
        var visibleCount = 0;

        cards.forEach(function (card) {
          var rank = card.getAttribute('data-rank');
          var show = (filter === 'all' || rank === filter);

          if (show) {
            card.classList.remove('fs-hidden');
            visibleCount++;
            // Re-trigger entrance animation for newly visible cards
            card.classList.remove('fs-aos-visible');
            requestAnimationFrame(function () {
              requestAnimationFrame(function () {
                card.classList.add('fs-aos-visible');
              });
            });
          } else {
            card.classList.add('fs-hidden');
          }
        });

        // No results state
        if (noResults) {
          noResults.hidden = visibleCount > 0;
        }

        // Announce to screen readers
        if (grid) {
          var label = btn.textContent.trim();
          grid.setAttribute('aria-label', 'Faculty — ' + label);
        }
      });
    });
  }


  /* ────────────────────────────────────────────────────────────
     SCROLL-TRIGGERED CARD ENTRANCE ANIMATIONS
     Intersection Observer replaces heavy AOS library.
     Cards defined with [data-aos] get fs-aos-visible class
     when they enter the viewport.
     ──────────────────────────────────────────────────────────── */

  function initScrollAnimations() {
    var cards = qsa('.fs-card[data-aos]');
    if (!cards.length) return;

    // Fallback: no IntersectionObserver support — just show all
    if (!('IntersectionObserver' in window)) {
      cards.forEach(function (card) { card.classList.add('fs-aos-visible'); });
      return;
    }

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          var card  = entry.target;
          var delay = parseInt(card.getAttribute('data-aos-delay') || '0', 10);

          setTimeout(function () {
            card.classList.add('fs-aos-visible');
          }, delay);

          // Unobserve after first trigger (cards don't re-animate)
          observer.unobserve(card);
        }
      });
    }, {
      threshold:   0.10,   // trigger when 10% visible
      rootMargin: '0px 0px -40px 0px'
    });

    cards.forEach(function (card) { observer.observe(card); });
  }


  /* ────────────────────────────────────────────────────────────
     STICKY NAVBAR SCROLL SHRINK
     Matches FAST CFD subtle navbar size reduction on scroll.
     ──────────────────────────────────────────────────────────── */

  function initNavbarScroll() {
    var navbar = qs('#mainNavbar');
    if (!navbar) return;

    var THRESHOLD = 60;
    var scrolled  = false;

    function onScroll() {
      var shouldShrink = window.scrollY > THRESHOLD;
      if (shouldShrink !== scrolled) {
        scrolled = shouldShrink;
        navbar.classList.toggle('fs-navbar-scrolled', scrolled);
      }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll(); // run once on load
  }


  /* ────────────────────────────────────────────────────────────
     MOBILE NAV: collapse on item click
     ──────────────────────────────────────────────────────────── */

  function initMobileNav() {
    var collapse = qs('#fsNavCollapse');
    if (!collapse) return;

    var items = qsa('#fsNavCollapse .dropdown-item, #fsNavCollapse .nav-link:not(.dropdown-toggle)');

    items.forEach(function (item) {
      item.addEventListener('click', function () {
        if (collapse.classList.contains('show')) {
          /* Bootstrap 5 Collapse API */
          var bsCollapse = bootstrap.Collapse.getInstance(collapse);
          if (bsCollapse) { bsCollapse.hide(); }
          else {
            new bootstrap.Collapse(collapse, { toggle: false }).hide();
          }
        }
      });
    });
  }


  /* ────────────────────────────────────────────────────────────
     IN-PAGE SMOOTH SCROLL
     Handles anchor links that point to same-page sections.
     ──────────────────────────────────────────────────────────── */

  function initSmoothScroll() {
    var OFFSET = 90; // px — height of sticky navbar + buffer

    qsa('a[href^="#"]').forEach(function (anchor) {
      anchor.addEventListener('click', function (e) {
        var hash   = this.getAttribute('href');
        if (hash === '#') return;
        var target = qs(hash);
        if (!target) return;
        e.preventDefault();
        var top = target.getBoundingClientRect().top + window.scrollY - OFFSET;
        window.scrollTo({ top: top, behavior: 'smooth' });
      });
    });
  }


  /* ────────────────────────────────────────────────────────────
     CARD IMAGE FALLBACK
     If a real <img> inside fs-card-img-wrap fails to load,
     show the avatar element instead.
     ──────────────────────────────────────────────────────────── */

  function initImageFallbacks() {
    var photos = qsa('.fs-card-photo');
    photos.forEach(function (img) {
      img.addEventListener('error', function () {
        var wrap   = img.closest('.fs-card-img-wrap');
        var avatar = wrap && wrap.querySelector('.fs-card-avatar');
        if (avatar) {
          img.style.display = 'none';
          avatar.style.display = 'flex';
        }
      });

      // If already broken on load
      if (img.complete && img.naturalWidth === 0) {
        img.dispatchEvent(new Event('error'));
      }
    });
  }


  /* ────────────────────────────────────────────────────────────
     KEYBOARD ACCESSIBILITY — FILTER BAR
     Arrow key navigation between filter buttons.
     ──────────────────────────────────────────────────────────── */

  function initFilterKeyboard() {
    var btns = qsa('.fs-filter-btn');
    if (!btns.length) return;

    btns.forEach(function (btn, idx) {
      btn.addEventListener('keydown', function (e) {
        var next = -1;
        if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
          next = (idx + 1) % btns.length;
        } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
          next = (idx - 1 + btns.length) % btns.length;
        } else if (e.key === 'Home') {
          next = 0;
        } else if (e.key === 'End') {
          next = btns.length - 1;
        }
        if (next >= 0) {
          e.preventDefault();
          btns[next].focus();
          btns[next].click();
        }
      });
    });
  }


  /* ────────────────────────────────────────────────────────────
     ACTIVE NAV LINK DETECTION
     Mark the current page's nav item as active.
     ──────────────────────────────────────────────────────────── */

  function initActiveNav() {
    var currentPage = window.location.pathname.split('/').pop() || 'index.html';
    qsa('#mainNavbar .fs-nav-link').forEach(function (link) {
      var href = (link.getAttribute('href') || '').split('/').pop();
      if (href === currentPage) {
        link.classList.add('fs-nav-active');
      }
    });
  }


  /* ────────────────────────────────────────────────────────────
     BOOT
     ──────────────────────────────────────────────────────────── */

  ready(function () {
    initFilterCounts();
    initFilters();
    initScrollAnimations();
    initNavbarScroll();
    initMobileNav();
    initSmoothScroll();
    initImageFallbacks();
    initFilterKeyboard();
    initActiveNav();
  });

})();
