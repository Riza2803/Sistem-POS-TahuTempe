(function () {
    const drawer = document.getElementById('sidebar-drawer');
    const backdrop = document.getElementById('mobile-nav-backdrop');
    const openBtn = document.getElementById('open-mobile-nav');
    const closeBtn = document.getElementById('close-mobile-nav');

    function openDrawer() {
        if (!drawer || !backdrop) return;
        drawer.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        if (openBtn) openBtn.setAttribute('aria-expanded', 'true');
        if (closeBtn) closeBtn.focus();
    }

    function closeDrawer() {
        if (!drawer || !backdrop) return;
        drawer.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
        if (openBtn) {
            openBtn.setAttribute('aria-expanded', 'false');
            openBtn.focus();
        }
    }

    if (openBtn) openBtn.addEventListener('click', openDrawer);
    if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
    if (backdrop) backdrop.addEventListener('click', closeDrawer);

    // Modal open/close helpers with Lenis & Body Scroll Lock
    window.openModalById = function (modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        if (window.__posLenis) {
            window.__posLenis.stop();
        }
    };

    window.closeModalById = function (modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('hidden');
        }
        const anyModalOpen = document.querySelector('[data-modal]:not(.hidden)');
        if (!anyModalOpen) {
            document.body.classList.remove('overflow-hidden');
            if (window.__posLenis) {
                window.__posLenis.start();
            }
        }
    };

    window.closeAllModals = function () {
        document.querySelectorAll('[data-modal]:not(.hidden)').forEach(function (m) {
            m.classList.add('hidden');
        });
        document.body.classList.remove('overflow-hidden');
        if (window.__posLenis) {
            window.__posLenis.start();
        }
    };

    // Close modal when clicking directly on backdrop
    document.addEventListener('click', function (e) {
        if (e.target && e.target.matches && e.target.matches('[data-modal]')) {
            window.closeAllModals();
        }
    });

    // Universal MutationObserver to automatically lock/unlock body & Lenis scroll when any data-modal changes class
    if (typeof MutationObserver !== 'undefined') {
        const modalObserver = new MutationObserver(function () {
            const anyOpen = document.querySelector('[data-modal]:not(.hidden)');
            if (anyOpen) {
                if (!document.body.classList.contains('overflow-hidden')) {
                    document.body.classList.add('overflow-hidden');
                }
                if (window.__posLenis && typeof window.__posLenis.stop === 'function') {
                    window.__posLenis.stop();
                }
            } else {
                if (document.body.classList.contains('overflow-hidden')) {
                    document.body.classList.remove('overflow-hidden');
                }
                if (window.__posLenis && typeof window.__posLenis.start === 'function') {
                    window.__posLenis.start();
                }
            }
        });

        window.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-modal]').forEach(function (m) {
                modalObserver.observe(m, { attributes: true, attributeFilter: ['class'] });
            });
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            if (drawer && !drawer.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
                closeDrawer();
            }
            window.closeAllModals();
        }
    });

    // Entry loading screen (hanya saat web pertama kali dibuka atau tepat setelah login) + GSAP Motion & Parallax
    window.addEventListener('DOMContentLoaded', function () {
        const loader = document.getElementById('page-loader');
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const justLoggedIn = loader && loader.dataset.justLoggedIn === '1';
        const isFirstVisit = !sessionStorage.getItem('pos_mo_visited');

        function hideLoader() {
            if (!loader) return;
            if (typeof gsap !== 'undefined' && !prefersReduced) {
                gsap.to(loader, {
                    opacity: 0,
                    duration: 0.35,
                    ease: 'power2.out',
                    onComplete: function () {
                        loader.classList.add('is-hidden');
                        loader.setAttribute('aria-hidden', 'true');
                    },
                });
            } else {
                loader.classList.add('is-hidden');
                loader.setAttribute('aria-hidden', 'true');
            }
        }

        if (loader && (justLoggedIn || isFirstVisit)) {
            sessionStorage.setItem('pos_mo_visited', '1');
            loader.classList.remove('is-hidden');
            loader.setAttribute('aria-hidden', 'false');
            setTimeout(hideLoader, prefersReduced ? 0 : 320);
        } else if (loader) {
            loader.classList.add('is-hidden');
            loader.setAttribute('aria-hidden', 'true');
        }

        if (typeof gsap === 'undefined') return;
        if (typeof ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(ScrollTrigger);
        }

        // Lenis Smooth Scroll synchronized with GSAP ScrollTrigger (only when reduced motion is off)
        if (typeof Lenis !== 'undefined' && !prefersReduced) {
            const lenis = new Lenis({
                duration: 1.05,
                easing: function (t) {
                    return Math.min(1, 1.001 - Math.pow(2, -10 * t));
                },
                smoothWheel: true,
                touchMultiplier: 1.5,
            });

            if (typeof ScrollTrigger !== 'undefined') {
                lenis.on('scroll', ScrollTrigger.update);
            }

            gsap.ticker.add(function (time) {
                lenis.raf(time * 1000);
            });
            gsap.ticker.lagSmoothing(0);
            window.__posLenis = lenis;
        }

        const mm = gsap.matchMedia();
        mm.add('(prefers-reduced-motion: no-preference)', function () {
            document.querySelectorAll('[data-gsap-stagger]').forEach(function (group) {
                const children = group.querySelectorAll(':scope > *');
                if (!children.length) return;
                gsap.from(children, {
                    y: 22,
                    opacity: 0,
                    duration: 0.55,
                    stagger: 0.07,
                    delay: 0.15,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity',
                });
            });

            if (typeof ScrollTrigger !== 'undefined') {
                document.querySelectorAll('[data-gsap-reveal]').forEach(function (el) {
                    gsap.from(el, {
                        y: 26,
                        opacity: 0,
                        duration: 0.6,
                        ease: 'power2.out',
                        clearProps: 'transform,opacity',
                        scrollTrigger: {
                            trigger: el,
                            start: 'top 90%',
                            once: true,
                        },
                    });
                });

                document.querySelectorAll('[data-parallax]').forEach(function (el) {
                    const speed = parseFloat(el.dataset.parallax || '-24');
                    gsap.to(el, {
                        y: speed,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: el.closest('.parallax-stage') || el,
                            start: 'top bottom',
                            end: 'bottom top',
                            scrub: 0.6,
                        },
                    });
                });
            }
        });
    });
})();
