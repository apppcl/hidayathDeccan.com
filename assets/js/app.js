"use strict";

document.addEventListener("DOMContentLoaded", () => {
    const header = document.getElementById("site-header");
    const toggle = document.querySelector(".navigation-toggle");
    const navigation = document.getElementById("primary-navigation");
    const desktopNavigation = window.matchMedia("(min-width: 1241px)");
    const isArabic = navigation?.dataset.language === "ar";
    let scrollTicking = false;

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