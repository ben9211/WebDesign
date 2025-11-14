/**
 * Theme Navigation and Interactions
 *
 * @package Silvermaris_Logistics
 * @since 1.0.0
 */

(function() {
    'use strict';

    /**
     * Mobile Menu Toggle
     */
    function initMobileMenu() {
        const menuToggle = document.querySelector('.menu-toggle');
        const navigation = document.querySelector('.main-navigation');

        if (!menuToggle || !navigation) {
            return;
        }

        menuToggle.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';

            this.setAttribute('aria-expanded', !isExpanded);
            navigation.classList.toggle('toggled');

            // Trap focus within menu when open
            if (!isExpanded) {
                trapFocus(navigation);
            } else {
                removeTrapFocus();
            }
        });

        // Close menu on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && navigation.classList.contains('toggled')) {
                menuToggle.click();
            }
        });
    }

    /**
     * Trap focus within an element for accessibility
     */
    function trapFocus(element) {
        const focusableElements = element.querySelectorAll(
            'a[href], button:not([disabled]), textarea:not([disabled]), input:not([disabled]), select:not([disabled])'
        );

        if (focusableElements.length === 0) return;

        const firstFocusable = focusableElements[0];
        const lastFocusable = focusableElements[focusableElements.length - 1];

        element.addEventListener('keydown', handleTrapFocus);

        function handleTrapFocus(e) {
            if (e.key !== 'Tab') return;

            if (e.shiftKey) {
                if (document.activeElement === firstFocusable) {
                    e.preventDefault();
                    lastFocusable.focus();
                }
            } else {
                if (document.activeElement === lastFocusable) {
                    e.preventDefault();
                    firstFocusable.focus();
                }
            }
        }

        element._trapFocusHandler = handleTrapFocus;
    }

    /**
     * Remove focus trap
     */
    function removeTrapFocus() {
        const navigation = document.querySelector('.main-navigation');
        if (navigation && navigation._trapFocusHandler) {
            navigation.removeEventListener('keydown', navigation._trapFocusHandler);
            delete navigation._trapFocusHandler;
        }
    }

    /**
     * Dropdown Menu Accessibility
     */
    function initDropdownMenus() {
        const menuItems = document.querySelectorAll('.main-navigation .menu-item-has-children');

        menuItems.forEach(function(item) {
            const link = item.querySelector('a');
            const submenu = item.querySelector('ul');

            if (!link || !submenu) return;

            // Add aria attributes
            link.setAttribute('aria-haspopup', 'true');
            link.setAttribute('aria-expanded', 'false');

            // Toggle submenu on click
            link.addEventListener('click', function(e) {
                const isExpanded = this.getAttribute('aria-expanded') === 'true';

                // Close all other submenus
                menuItems.forEach(function(otherItem) {
                    if (otherItem !== item) {
                        const otherLink = otherItem.querySelector('a');
                        otherLink.setAttribute('aria-expanded', 'false');
                    }
                });

                this.setAttribute('aria-expanded', !isExpanded);
            });

            // Handle keyboard navigation
            link.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.click();
                }
            });
        });
    }

    /**
     * Smooth Scroll for Anchor Links
     */
    function initSmoothScroll() {
        const links = document.querySelectorAll('a[href^="#"]');

        links.forEach(function(link) {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');

                if (href === '#') return;

                const target = document.querySelector(href);

                if (target) {
                    e.preventDefault();

                    const headerHeight = document.querySelector('.site-header')?.offsetHeight || 0;
                    const targetPosition = target.offsetTop - headerHeight - 20;

                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });

                    // Update focus for accessibility
                    target.setAttribute('tabindex', '-1');
                    target.focus();
                }
            });
        });
    }

    /**
     * Sticky Header on Scroll
     */
    function initStickyHeader() {
        const header = document.querySelector('.site-header');

        if (!header) return;

        let lastScroll = 0;

        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;

            if (currentScroll > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }

            lastScroll = currentScroll;
        });
    }

    /**
     * Service Filter (for services template)
     */
    function initServiceFilter() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const serviceCards = document.querySelectorAll('.service-card');

        if (filterButtons.length === 0 || serviceCards.length === 0) return;

        filterButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                const filter = this.getAttribute('data-filter');

                // Update active button
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                // Filter services
                serviceCards.forEach(function(card) {
                    const categories = card.getAttribute('data-categories');

                    if (filter === 'all' || categories.includes(filter)) {
                        card.style.display = 'block';
                        card.setAttribute('aria-hidden', 'false');
                    } else {
                        card.style.display = 'none';
                        card.setAttribute('aria-hidden', 'true');
                    }
                });
            });
        });
    }

    /**
     * Form Validation Enhancement
     */
    function initFormValidation() {
        const forms = document.querySelectorAll('form[required]');

        forms.forEach(function(form) {
            form.addEventListener('submit', function(e) {
                const requiredFields = form.querySelectorAll('[required]');
                let isValid = true;

                requiredFields.forEach(function(field) {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('error');
                        field.setAttribute('aria-invalid', 'true');
                    } else {
                        field.classList.remove('error');
                        field.setAttribute('aria-invalid', 'false');
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    const firstError = form.querySelector('.error');
                    if (firstError) {
                        firstError.focus();
                    }
                }
            });
        });
    }

    /**
     * Back to Top Button
     */
    function initBackToTop() {
        const backToTop = document.createElement('button');
        backToTop.className = 'back-to-top';
        backToTop.setAttribute('aria-label', 'Back to top');
        backToTop.innerHTML = '&uarr;';
        backToTop.style.display = 'none';

        document.body.appendChild(backToTop);

        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTop.style.display = 'block';
            } else {
                backToTop.style.display = 'none';
            }
        });

        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    /**
     * Lazy Load Images Enhancement
     */
    function initLazyLoad() {
        if ('loading' in HTMLImageElement.prototype) {
            const images = document.querySelectorAll('img[loading="lazy"]');
            images.forEach(function(img) {
                img.src = img.dataset.src || img.src;
            });
        } else {
            // Fallback for browsers that don't support lazy loading
            const script = document.createElement('script');
            script.src = 'https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.2/lazysizes.min.js';
            document.body.appendChild(script);
        }
    }

    /**
     * No-JS Class Removal
     */
    function removeNoJsClass() {
        document.documentElement.classList.remove('no-js');
        document.documentElement.classList.add('js');
    }

    /**
     * Initialize all functions when DOM is ready
     */
    function init() {
        removeNoJsClass();
        initMobileMenu();
        initDropdownMenus();
        initSmoothScroll();
        initStickyHeader();
        initServiceFilter();
        initFormValidation();
        initBackToTop();
        initLazyLoad();
    }

    // Run on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
