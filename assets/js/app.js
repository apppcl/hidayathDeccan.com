"use strict";

document.addEventListener("DOMContentLoaded", () => {
    const header = document.getElementById("site-header");
    const toggle = document.querySelector(".navigation-toggle");
    const navigation = document.getElementById("primary-navigation");
    const desktopNavigation = window.matchMedia("(min-width: 1241px)");
    const isArabic = navigation?.dataset.language === "ar";
    let scrollTicking = false;

    const initializeHeroCarousel = () => {
        const carousel = document.querySelector("[data-hero-carousel]");

        if (!carousel) {
            return;
        }

        const scenes = [...carousel.querySelectorAll("[data-hero-scene]")];
        const indicators = [...carousel.querySelectorAll("[data-hero-indicator]")];
        const previousButton = carousel.querySelector("[data-hero-previous]");
        const nextButton = carousel.querySelector("[data-hero-next]");
        const toggleButton = carousel.querySelector("[data-hero-toggle]");
        const pauseIcon = carousel.querySelector(".hero-carousel-pause-icon");
        const playIcon = carousel.querySelector(".hero-carousel-play-icon");
        const progress = carousel.querySelector(".hero-carousel-progress");
        const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
        const rotationDelay = 5000;
        const sceneLoadTimeout = 2000;
        const imageLoadPromises = new WeakMap();
        let activeIndex = 0;
        let rotationTimer = null;
        let hoverPaused = false;
        let focusPaused = false;
        let manuallyPaused = false;
        let transitionInProgress = false;
        let queuedIndex = null;

        if (scenes.length === 0) {
            return;
        }

        const stopRotation = () => {
            if (rotationTimer !== null) {
                window.clearInterval(rotationTimer);
                rotationTimer = null;
            }
        };

        const rotationIsPaused = () => (
            scenes.length < 2
            || reducedMotion.matches
            || document.hidden
            || hoverPaused
            || focusPaused
            || manuallyPaused
            || transitionInProgress
        );

        const restartProgress = () => {
            if (!progress || reducedMotion.matches || scenes.length < 2) {
                return;
            }

            progress.classList.remove("is-running");
            void progress.offsetWidth;
            progress.classList.add("is-running");
        };

        const updateToggle = () => {
            if (!toggleButton) {
                return;
            }

            toggleButton.hidden = reducedMotion.matches || scenes.length < 2;
            toggleButton.setAttribute(
                "aria-label",
                manuallyPaused
                    ? carousel.dataset.resumeLabel
                    : carousel.dataset.pauseLabel
            );

            if (pauseIcon && playIcon) {
                pauseIcon.hidden = manuallyPaused;
                playIcon.hidden = !manuallyPaused;
            }
        };

        const normalizeSceneIndex = (index) => (
            (index + scenes.length) % scenes.length
        );

        const loadImage = (image) => {
            const existingPromise = imageLoadPromises.get(image);

            if (existingPromise) {
                return existingPromise;
            }

            const source = image.dataset.src;

            if (!source) {
                return Promise.resolve(image);
            }

            const loadPromise = new Promise((resolve) => {
                let settled = false;
                const finish = () => {
                    if (settled) {
                        return;
                    }

                    settled = true;
                    image.removeEventListener("load", handleLoad);
                    image.removeEventListener("error", handleError);
                    resolve(image);
                };
                const handleLoad = () => {
                    finish();
                };
                const handleError = () => {
                    image.removeAttribute("src");
                    image.hidden = true;
                    finish();
                };

                image.addEventListener("load", handleLoad);
                image.addEventListener("error", handleError);
                image.src = source;
                image.removeAttribute("data-src");

                if (image.complete) {
                    window.queueMicrotask(() => {
                        if (image.naturalWidth > 0) {
                            handleLoad();
                        } else {
                            handleError();
                        }
                    });
                }
            });

            imageLoadPromises.set(image, loadPromise);
            return loadPromise;
        };

        const loadScene = (index) => {
            const scene = scenes[normalizeSceneIndex(index)];
            const images = [...scene.querySelectorAll("img")];

            return Promise.all(images.map(loadImage));
        };

        const preloadUpcomingScene = (index) => (
            loadScene(normalizeSceneIndex(index + 1))
        );

        const waitForScene = (index) => new Promise((resolve) => {
            const timeout = window.setTimeout(resolve, sceneLoadTimeout);

            loadScene(index).then(() => {
                window.clearTimeout(timeout);
                resolve();
            });
        });

        const showScene = (nextIndex, preloadNext = true) => {
            activeIndex = normalizeSceneIndex(nextIndex);

            scenes.forEach((scene, sceneIndex) => {
                const isActive = sceneIndex === activeIndex;

                scene.classList.toggle("is-active", isActive);
                scene.setAttribute("aria-hidden", String(!isActive));
            });

            indicators.forEach((indicator, indicatorIndex) => {
                const isActive = indicatorIndex === activeIndex;

                indicator.classList.toggle("is-active", isActive);
                indicator.setAttribute("aria-current", String(isActive));
            });

            if (preloadNext) {
                void preloadUpcomingScene(activeIndex);
            }
        };

        const startRotation = (resetProgress = true) => {
            stopRotation();
            updateToggle();

            const isPaused = rotationIsPaused();
            carousel.classList.toggle("is-paused", isPaused);

            if (resetProgress) {
                restartProgress();
            }

            if (isPaused) {
                return;
            }

            rotationTimer = window.setInterval(() => {
                void transitionToScene(activeIndex + 1);
            }, rotationDelay);
        };

        const transitionToScene = async (nextIndex) => {
            const destinationIndex = normalizeSceneIndex(nextIndex);

            if (transitionInProgress) {
                queuedIndex = destinationIndex;
                return;
            }

            if (destinationIndex === activeIndex) {
                void preloadUpcomingScene(activeIndex);
                startRotation();
                return;
            }

            transitionInProgress = true;
            stopRotation();
            await waitForScene(destinationIndex);
            showScene(destinationIndex);
            transitionInProgress = false;

            if (queuedIndex !== null && queuedIndex !== activeIndex) {
                const nextQueuedIndex = queuedIndex;
                queuedIndex = null;
                await transitionToScene(nextQueuedIndex);
                return;
            }

            queuedIndex = null;
            startRotation();
        };

        const selectScene = (nextIndex) => {
            void transitionToScene(nextIndex);
        };

        const scheduleSecondScenePreload = () => {
            if (scenes.length < 2) {
                return;
            }

            const preload = () => {
                void preloadUpcomingScene(0);
            };

            if ("requestIdleCallback" in window) {
                window.requestIdleCallback(preload, { timeout: 1000 });
            } else {
                window.setTimeout(preload, 150);
            }
        };

        previousButton?.addEventListener("click", () => {
            selectScene(activeIndex - 1);
        });

        nextButton?.addEventListener("click", () => {
            selectScene(activeIndex + 1);
        });

        indicators.forEach((indicator) => {
            indicator.addEventListener("click", () => {
                selectScene(Number(indicator.dataset.heroIndicator));
            });
        });

        toggleButton?.addEventListener("click", () => {
            manuallyPaused = !manuallyPaused;
            startRotation(!manuallyPaused);
        });

        carousel.addEventListener("mouseenter", () => {
            hoverPaused = true;
            startRotation(false);
        });

        carousel.addEventListener("mouseleave", () => {
            hoverPaused = false;
            startRotation();
        });

        carousel.addEventListener("focusin", () => {
            focusPaused = true;
            startRotation(false);
        });

        carousel.addEventListener("focusout", (event) => {
            if (carousel.contains(event.relatedTarget)) {
                return;
            }

            focusPaused = false;
            startRotation();
        });

        document.addEventListener("visibilitychange", () => {
            startRotation(!document.hidden);
        });

        reducedMotion.addEventListener("change", () => {
            startRotation();
        });

        carousel.classList.add("is-ready");
        showScene(0, false);
        startRotation();
        scheduleSecondScenePreload();
    };

    const updateHeader = () => {
        if (!header) {
            return;
        }

        header.classList.toggle("is-scrolled", window.scrollY > 20);
    };

    const closeSubmenus = (exceptItem = null) => {
        if (!navigation) {
            return;
        }

        navigation.querySelectorAll(".navigation-item.is-submenu-open").forEach((item) => {
            if (item === exceptItem) {
                return;
            }

            item.classList.remove("is-submenu-open");

            const button = item.querySelector(":scope > .submenu-toggle");
            button?.setAttribute("aria-expanded", "false");
        });
    };

    const closeNavigation = (returnFocus = false) => {
        if (!toggle || !navigation) {
            return;
        }

        navigation.classList.remove("is-open");
        toggle.setAttribute("aria-expanded", "false");
        toggle.setAttribute(
            "aria-label",
            isArabic ? "فتح قائمة التنقل" : "Open navigation"
        );

        document.body.classList.remove("navigation-open");
        closeSubmenus();

        if (returnFocus) {
            toggle.focus();
        }
    };

    const handleScroll = () => {
        if (scrollTicking) {
            return;
        }

        scrollTicking = true;

        window.requestAnimationFrame(() => {
            updateHeader();
            scrollTicking = false;
        });
    };

    updateHeader();

    window.addEventListener("scroll", handleScroll, {
        passive: true
    });

    initializeHeroCarousel();

    if (!toggle || !navigation) {
        return;
    }

    toggle.addEventListener("click", () => {
        const isOpen = navigation.classList.toggle("is-open");

        toggle.setAttribute("aria-expanded", String(isOpen));
        toggle.setAttribute(
            "aria-label",
            isOpen
                ? (isArabic ? "إغلاق قائمة التنقل" : "Close navigation")
                : (isArabic ? "فتح قائمة التنقل" : "Open navigation")
        );

        document.body.classList.toggle("navigation-open", isOpen);

        if (isOpen) {
            navigation.querySelector("a, button")?.focus();
        }
    });

    navigation.querySelectorAll(".submenu-toggle").forEach((submenuToggle) => {
        submenuToggle.addEventListener("click", (event) => {
            event.preventDefault();
            event.stopPropagation();

            const menuItem = submenuToggle.closest(".navigation-item");

            if (!menuItem) {
                return;
            }

            const opening = !menuItem.classList.contains("is-submenu-open");

            if (desktopNavigation.matches) {
                closeSubmenus(menuItem);
            }

            menuItem.classList.toggle("is-submenu-open", opening);
            submenuToggle.setAttribute("aria-expanded", String(opening));
        });
    });

    navigation.querySelectorAll(".navigation-link").forEach((link) => {
        link.addEventListener("click", () => {
            if (!desktopNavigation.matches && !link.closest(".has-children")) {
                closeNavigation();
            }
        });
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            const openSubmenu = navigation.querySelector(
                ".navigation-item.is-submenu-open"
            );

            if (openSubmenu) {
                closeSubmenus();
                openSubmenu.querySelector(":scope > .submenu-toggle")?.focus();
                return;
            }

            closeNavigation(true);
        }

        if (
            event.key === "Tab"
            && navigation.classList.contains("is-open")
            && !desktopNavigation.matches
        ) {
            const focusableElements = [
                toggle,
                ...navigation.querySelectorAll(
                    'a:not([tabindex="-1"]), button:not([disabled])'
                )
            ].filter((element) => element.offsetParent !== null);

            const firstElement = focusableElements[0];
            const lastElement = focusableElements[focusableElements.length - 1];

            if (
                event.shiftKey
                && document.activeElement === firstElement
            ) {
                event.preventDefault();
                lastElement.focus();
            } else if (
                !event.shiftKey
                && document.activeElement === lastElement
            ) {
                event.preventDefault();
                firstElement.focus();
            }
        }
    });

    document.addEventListener("click", (event) => {
        if (!navigation.contains(event.target)) {
            closeSubmenus();

            if (
                navigation.classList.contains("is-open")
                && !toggle.contains(event.target)
            ) {
                closeNavigation();
            }
        }
    });

    desktopNavigation.addEventListener("change", () => {
        closeNavigation();
    });
});
