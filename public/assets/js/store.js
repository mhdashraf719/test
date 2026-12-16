/* Nicky Collections by Nimzana — small storefront behaviours */
(function () {
    'use strict';

    /* Sticky header shadow */
    var header = document.querySelector('[data-header]');
    if (header) {
        var onScroll = function () {
            header.classList.toggle('is-scrolled', window.scrollY > 8);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    /* Mobile menu */
    var mobileNav = document.getElementById('mobileNav');
    var openBtn = document.querySelector('[data-menu-open]');

    function setMenu(open) {
        if (!mobileNav) { return; }
        mobileNav.hidden = !open;
        document.body.classList.toggle('nav-open', open);
        if (openBtn) { openBtn.setAttribute('aria-expanded', open ? 'true' : 'false'); }
        if (open) {
            var firstLink = mobileNav.querySelector('a');
            if (firstLink) { firstLink.focus(); }
        } else if (openBtn) {
            openBtn.focus();
        }
    }

    if (openBtn && mobileNav) {
        openBtn.addEventListener('click', function () { setMenu(true); });
        mobileNav.querySelectorAll('[data-menu-close]').forEach(function (el) {
            el.addEventListener('click', function () { setMenu(false); });
        });
    }

    /* Search panel */
    var searchPanel = document.getElementById('searchPanel');
    var searchToggle = document.querySelector('[data-search-toggle]');
    var searchClose = document.querySelector('[data-search-close]');
    var searchInput = searchPanel ? searchPanel.querySelector('input[type="search"]') : null;

    function setSearch(open) {
        if (!searchPanel) { return; }
        searchPanel.hidden = !open;
        if (searchToggle) { searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false'); }
        if (open && searchInput) { searchInput.focus(); }
    }

    if (searchPanel && searchToggle) {
        searchToggle.addEventListener('click', function () {
            setSearch(searchPanel.hidden);
        });
    }
    if (searchClose) {
        searchClose.addEventListener('click', function () {
            setSearch(false);
            if (searchToggle) { searchToggle.focus(); }
        });
    }

    /* Escape closes overlays */
    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') { return; }
        if (mobileNav && !mobileNav.hidden) { setMenu(false); }
        if (searchPanel && !searchPanel.hidden) { setSearch(false); if (searchToggle) { searchToggle.focus(); } }
    });

    /* Toast */
    var toast = document.querySelector('[data-toast]');
    if (toast) {
        var hideToast = function () {
            toast.classList.add('is-leaving');
            window.setTimeout(function () { toast.remove(); }, 260);
        };
        var toastClose = toast.querySelector('[data-toast-close]');
        if (toastClose) { toastClose.addEventListener('click', hideToast); }
        window.setTimeout(hideToast, 6500);
    }

    /* Quantity steppers */
    document.querySelectorAll('[data-qty]').forEach(function (wrap) {
        var input = wrap.querySelector('[data-qty-input]');
        if (!input) { return; }
        var min = parseInt(input.getAttribute('min') || '1', 10);
        var max = parseInt(input.getAttribute('max') || '10', 10);

        var clamp = function (value) {
            if (isNaN(value)) { value = min; }
            return Math.min(max, Math.max(min, value));
        };

        var minus = wrap.querySelector('[data-qty-minus]');
        var plus = wrap.querySelector('[data-qty-plus]');

        if (minus) {
            minus.addEventListener('click', function () {
                input.value = clamp(parseInt(input.value, 10) - 1);
                input.dispatchEvent(new Event('change', { bubbles: true }));
            });
        }
        if (plus) {
            plus.addEventListener('click', function () {
                input.value = clamp(parseInt(input.value, 10) + 1);
                input.dispatchEvent(new Event('change', { bubbles: true }));
            });
        }
        input.addEventListener('change', function () {
            input.value = clamp(parseInt(input.value, 10));
        });
    });

    /* Cart line: auto-submit update on quantity change (without the Update button) */
    document.querySelectorAll('.cart-line__actions [data-qty-input]').forEach(function (input) {
        input.addEventListener('change', function () {
            var form = input.closest('form');
            if (form) { form.submit(); }
        });
    });

    /* Checkout: update summary when delivery method changes */
    var checkoutForm = document.querySelector('[data-checkout]');
    if (checkoutForm) {
        var formatMoney = function (cents) {
            return '$' + (cents / 100).toFixed(2);
        };
        var subtotalText = checkoutForm.querySelector('[data-summary-subtotal]');
        var subtotalCents = 0;
        if (subtotalText) {
            subtotalCents = Math.round(parseFloat(subtotalText.textContent.replace(/[^0-9.]/g, '')) * 100) || 0;
        }
        var shipEl = checkoutForm.querySelector('[data-summary-shipping]');
        var totalEl = checkoutForm.querySelector('[data-summary-total]');

        var updateSummary = function () {
            var checked = checkoutForm.querySelector('[data-ship-radio]:checked');
            if (!checked) { return; }
            var cost = parseInt(checked.getAttribute('data-cost') || '0', 10);
            if (shipEl) { shipEl.textContent = cost === 0 ? 'Free' : formatMoney(cost); }
            if (totalEl) { totalEl.textContent = formatMoney(subtotalCents + cost); }

            checkoutForm.querySelectorAll('.ship-option').forEach(function (label) {
                var radio = label.querySelector('input[type="radio"]');
                label.classList.toggle('is-selected', !!(radio && radio.checked));
            });
        };

        checkoutForm.querySelectorAll('[data-ship-radio]').forEach(function (radio) {
            radio.addEventListener('change', updateSummary);
        });
        updateSummary();
    }

    /* Reveal on scroll */
    var revealEls = document.querySelectorAll('.reveal');
    if (revealEls.length) {
        if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { rootMargin: '0px 0px -6% 0px', threshold: 0.06 });

            revealEls.forEach(function (el) {
                var rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight) {
                    el.classList.add('is-visible');
                } else {
                    observer.observe(el);
                }
            });
        } else {
            revealEls.forEach(function (el) { el.classList.add('is-visible'); });
        }
    }
})();
