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

    const initializeTeamMarquee = () => {
        const marquee = document.querySelector(".homepage-team-marquee");
        const track = marquee?.querySelector(".homepage-team-track");
        const previousButton = marquee?.querySelector("[data-team-previous]");
        const nextButton = marquee?.querySelector("[data-team-next]");
        const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
        const compactLayout = window.matchMedia("(max-width: 768px)");
        const dragThreshold = 8;
        const speedMap = {
            1: 18,
            2: 24,
            3: 33,
            4: 46,
            5: 62,
        };
        let animationFrame = null;
        let lastTimestamp = 0;
        let autoOffset = 0;
        let middleOffset = 0;
        let didDrag = false;
        let dragPointerId = null;
        let dragOriginX = 0;
        let dragStartOffset = 0;
        let hoverPaused = false;
        let focusPaused = false;
        let manualPaused = false;
        let staticLayoutActive = reducedMotion.matches || compactLayout.matches;
        let resumeTimer = null;
        let dragResetTimer = null;

        if (!marquee || !track) {
            return;
        }

        const getSequenceWidth = () => {
            const primarySequence = track.querySelector(".homepage-team-sequence:not([aria-hidden='true'])");
            if (!primarySequence) {
                return 0;
            }

            return Math.max(primarySequence.getBoundingClientRect().width, 0);
        };

        const getStepWidth = () => {
            const firstCard = track.querySelector(".homepage-team-card");
            const gap = window.getComputedStyle(marquee).getPropertyValue("--homepage-team-gap") || "0px";
            const cardWidth = firstCard ? firstCard.getBoundingClientRect().width : getSequenceWidth();
            const numericGap = Number.parseFloat(gap) || 0;

            return Math.max(cardWidth + numericGap, 1);
        };

        const normalizeTeamOffset = (offset, sequenceWidth) => {
            if (sequenceWidth <= 0) {
                return 0;
            }

            while (offset >= middleOffset + sequenceWidth) {
                offset -= sequenceWidth;
            }

            while (offset <= middleOffset - sequenceWidth) {
                offset += sequenceWidth;
            }

            return offset;
        };

        const applyTrackOffset = (offset) => {
            const sequenceWidth = getSequenceWidth();
            if (sequenceWidth <= 0) {
                track.style.transform = "translate3d(0, 0, 0)";
                autoOffset = 0;
                return;
            }

            autoOffset = normalizeTeamOffset(offset, sequenceWidth);
            track.style.transform = `translate3d(${autoOffset}px, 0, 0)`;
        };

        const getMiddleAlignmentOffset = () => {
            const primarySequence = track.querySelector(".homepage-team-sequence:not([aria-hidden='true'])");
            if (!primarySequence) {
                return 0;
            }

            const viewportRect = marquee.getBoundingClientRect();
            const sequenceRect = primarySequence.getBoundingClientRect();
            const untransformedLeft = sequenceRect.left - autoOffset;
            const untransformedRight = sequenceRect.right - autoOffset;

            return marquee.dataset.teamDirection === "rtl"
                ? viewportRect.right - untransformedRight
                : viewportRect.left - untransformedLeft;
        };

        const resetTrackPosition = () => {
            const sequenceWidth = getSequenceWidth();
            if (sequenceWidth <= 0) {
                autoOffset = 0;
                middleOffset = 0;
            } else {
                middleOffset = getMiddleAlignmentOffset();
                autoOffset = middleOffset;
            }

            applyTrackOffset(autoOffset);
        };

        const shouldShowNavigation = () => {
            if (!track || !marquee) {
                return false;
            }

            const primaryCards = [...
                track.querySelectorAll(".homepage-team-sequence:not([aria-hidden='true']) .homepage-team-card")
            ].length;
            const overflow = track.scrollWidth - marquee.clientWidth;

            return primaryCards > 4 || overflow > 12;
        };

        const updateNavigation = () => {
            if (!previousButton || !nextButton) {
                return;
            }

            const shouldDisplay = shouldShowNavigation();
            marquee.classList.toggle("has-navigation", shouldDisplay);
            previousButton.hidden = !shouldDisplay;
            nextButton.hidden = !shouldDisplay;
            previousButton.disabled = !shouldDisplay;
            nextButton.disabled = !shouldDisplay;
        };

        const stopAutoMovement = () => {
            if (animationFrame !== null) {
                window.cancelAnimationFrame(animationFrame);
                animationFrame = null;
            }

            lastTimestamp = 0;
        };

        const shouldPauseAutoMovement = () => (
            reducedMotion.matches
            || compactLayout.matches
            || hoverPaused
            || focusPaused
            || dragPointerId !== null
            || manualPaused
            || document.hidden
        );

        const animateTeamMotion = (timestamp) => {
            if (shouldPauseAutoMovement()) {
                animationFrame = null;
                return;
            }

            if (lastTimestamp === 0) {
                lastTimestamp = timestamp;
            }

            const elapsedSeconds = Math.min((timestamp - lastTimestamp) / 1000, 0.1);
            lastTimestamp = timestamp;
            const speedValue = Number.parseInt(marquee.dataset.teamSpeed || "3", 10);
            const speed = speedMap[speedValue] || speedMap[3];
            const direction = marquee.dataset.teamDirection === "rtl" ? 1 : -1;
            const sequenceWidth = getSequenceWidth();

            if (sequenceWidth > 0) {
                autoOffset += elapsedSeconds * speed * direction;
                autoOffset = normalizeTeamOffset(autoOffset, sequenceWidth);
                track.style.transform = `translate3d(${autoOffset}px, 0, 0)`;
            }

            animationFrame = window.requestAnimationFrame(animateTeamMotion);
        };

        const startAutoMovement = () => {
            if (reducedMotion.matches || shouldPauseAutoMovement()) {
                stopAutoMovement();
                return;
            }

            if (animationFrame !== null) {
                return;
            }

            lastTimestamp = 0;
            animationFrame = window.requestAnimationFrame(animateTeamMotion);
        };

        const resumeAfterInteraction = (delay = 650) => {
            if (resumeTimer !== null) {
                window.clearTimeout(resumeTimer);
            }

            resumeTimer = window.setTimeout(() => {
                resumeTimer = null;
                manualPaused = false;
                startAutoMovement();
            }, delay);
        };

        const moveTrackByStep = (direction) => {
            const sequenceWidth = getSequenceWidth();
            if (sequenceWidth <= 0) {
                return;
            }

            const stepWidth = getStepWidth();
            const movement = stepWidth * direction;
            manualPaused = true;
            autoOffset += movement;
            autoOffset = normalizeTeamOffset(autoOffset, sequenceWidth);
            track.style.transform = `translate3d(${autoOffset}px, 0, 0)`;
            resumeAfterInteraction();
        };

        if (previousButton) {
            previousButton.addEventListener("click", () => {
                const direction = marquee.dataset.teamDirection === "rtl" ? -1 : 1;
                moveTrackByStep(direction);
            });
        }

        if (nextButton) {
            nextButton.addEventListener("click", () => {
                const direction = marquee.dataset.teamDirection === "rtl" ? 1 : -1;
                moveTrackByStep(direction);
            });
        }

        marquee.addEventListener("mouseenter", () => {
            hoverPaused = true;
            stopAutoMovement();
        });

        marquee.addEventListener("mouseleave", () => {
            hoverPaused = false;
            startAutoMovement();
        });

        marquee.addEventListener("focusin", () => {
            focusPaused = true;
            stopAutoMovement();
        });

        marquee.addEventListener("focusout", (event) => {
            if (marquee.contains(event.relatedTarget)) {
                return;
            }

            focusPaused = false;
            startAutoMovement();
        });

        marquee.addEventListener("pointerdown", (event) => {
            if (event.pointerType === "mouse" && event.button !== 0) {
                return;
            }

            if (reducedMotion.matches || compactLayout.matches) {
                return;
            }

            if (dragResetTimer !== null) {
                window.clearTimeout(dragResetTimer);
                dragResetTimer = null;
            }

            dragPointerId = event.pointerId;
            dragOriginX = event.clientX;
            dragStartOffset = autoOffset;
            didDrag = false;
        });

        marquee.addEventListener("pointermove", (event) => {
            if (event.pointerId !== dragPointerId) {
                return;
            }

            const deltaX = event.clientX - dragOriginX;
            if (!didDrag && Math.abs(deltaX) >= dragThreshold) {
                didDrag = true;
                manualPaused = true;
                stopAutoMovement();
                marquee.classList.add("is-dragging");
                marquee.setPointerCapture(event.pointerId);
            }

            if (!didDrag) {
                return;
            }

            const sequenceWidth = getSequenceWidth();
            if (sequenceWidth > 0) {
                const nextOffset = dragStartOffset + deltaX;
                applyTrackOffset(nextOffset);
            }
        });

        marquee.addEventListener("pointerup", (event) => {
            if (event.pointerId !== dragPointerId) {
                return;
            }

            dragPointerId = null;
            marquee.classList.remove("is-dragging");
            if (marquee.hasPointerCapture(event.pointerId)) {
                marquee.releasePointerCapture(event.pointerId);
            }
            dragResetTimer = window.setTimeout(() => {
                didDrag = false;
                dragResetTimer = null;
            }, 0);
            resumeAfterInteraction(420);
        });

        marquee.addEventListener("pointercancel", (event) => {
            if (event.pointerId !== dragPointerId) {
                return;
            }

            dragPointerId = null;
            marquee.classList.remove("is-dragging");
            if (marquee.hasPointerCapture(event.pointerId)) {
                marquee.releasePointerCapture(event.pointerId);
            }
            didDrag = false;
            resumeAfterInteraction(420);
        });

        marquee.addEventListener("click", (event) => {
            const targetLink = event.target instanceof Element
                ? event.target.closest("a.homepage-team-profile-link")
                : null;
            if (!didDrag) {
                return;
            }

            if (targetLink) {
                event.preventDefault();
                event.stopPropagation();
            }

            didDrag = false;
        }, true);

        marquee.addEventListener("dragstart", (event) => {
            if (event.target instanceof Element && event.target.closest(".homepage-team-profile-link")) {
                event.preventDefault();
            }
        });

        const synchronizeLayoutMode = () => {
            const shouldUseStaticLayout = reducedMotion.matches || compactLayout.matches;
            if (shouldUseStaticLayout) {
                stopAutoMovement();
                manualPaused = false;
                autoOffset = 0;
                track.style.transform = "none";
                staticLayoutActive = true;
                return;
            }

            if (staticLayoutActive) {
                resetTrackPosition();
            } else {
                applyTrackOffset(autoOffset);
            }

            staticLayoutActive = false;
            startAutoMovement();
        };

        reducedMotion.addEventListener("change", synchronizeLayoutMode);
        compactLayout.addEventListener("change", synchronizeLayoutMode);

        const handleResize = () => {
            updateNavigation();
            if (reducedMotion.matches || compactLayout.matches) {
                synchronizeLayoutMode();
                return;
            }

            stopAutoMovement();
            resetTrackPosition();
            startAutoMovement();
        };

        updateNavigation();
        track.style.animation = "none";
        window.addEventListener("resize", handleResize, { passive: true });
        window.requestAnimationFrame(() => {
            resetTrackPosition();
            synchronizeLayoutMode();
        });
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
    initializeTeamMarquee();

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
