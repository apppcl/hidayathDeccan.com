(function () {
    'use strict';

    var body = document.body;
    var sidebar = document.getElementById('admin-sidebar');
    var collapseButton = document.querySelector('[data-sidebar-collapse]');
    var openButton = document.querySelector('[data-sidebar-open]');
    var closeButton = document.querySelector('[data-sidebar-close]');
    var overlay = document.querySelector('[data-sidebar-overlay]');
    var groupButtons = document.querySelectorAll('[data-nav-group-toggle]');
    var dropdowns = document.querySelectorAll('[data-shell-dropdown]');
    var qrMenuTriggers = document.querySelectorAll('[data-qr-menu-trigger]');
    var mobileQuery = window.matchMedia('(max-width: 60rem)');
    var sidebarStorageKey = 'hdc_admin_sidebar_collapsed';
    var groupStorageKey = 'hdc_admin_navigation_groups';
    var lastMobileTrigger = null;
    var groupTransitionDuration = 220;
    var activeQrTrigger = null;
    var qrActionMenu = null;
    var qrMenuGap = 8;
    var qrViewportPadding = 12;

    function readStorage(key, fallback) {
        try {
            var value = window.localStorage.getItem(key);
            return value === null ? fallback : value;
        } catch (error) {
            return fallback;
        }
    }

    function writeStorage(key, value) {
        try {
            window.localStorage.setItem(key, value);
        } catch (error) {
            return;
        }
    }

    function storedSidebarIsCollapsed() {
        return readStorage(sidebarStorageKey, 'false') === 'true';
    }

    function storedGroupStates() {
        try {
            var states = JSON.parse(readStorage(groupStorageKey, '{}'));
            return states && typeof states === 'object' ? states : {};
        } catch (error) {
            return {};
        }
    }

    function updateCollapseState(isCollapsed) {
        body.classList.toggle('is-sidebar-collapsed', isCollapsed);

        if (!collapseButton) {
            return;
        }

        collapseButton.setAttribute('aria-pressed', String(isCollapsed));
        collapseButton.setAttribute(
            'aria-label',
            isCollapsed
                ? collapseButton.dataset.expandLabel
                : collapseButton.dataset.collapseLabel
        );
    }

    function openMobileNavigation(trigger) {
        if (!sidebar || !openButton) {
            return;
        }

        lastMobileTrigger = trigger || openButton;
        body.classList.add('is-navigation-open');
        openButton.setAttribute('aria-expanded', 'true');

        if (closeButton) {
            closeButton.focus();
        }
    }

    function closeMobileNavigation(restoreFocus) {
        body.classList.remove('is-navigation-open');

        if (openButton) {
            openButton.setAttribute('aria-expanded', 'false');
        }

        if (restoreFocus && lastMobileTrigger) {
            lastMobileTrigger.focus();
        }
    }

    function trapMobileFocus(event) {
        if (
            event.key !== 'Tab' ||
            !body.classList.contains('is-navigation-open') ||
            !sidebar
        ) {
            return;
        }

        var focusable = sidebar.querySelectorAll(
            'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])'
        );

        if (focusable.length === 0) {
            return;
        }

        var first = focusable[0];
        var last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    }

    function setGroupExpanded(button, list, isExpanded, animate) {
        button.setAttribute('aria-expanded', String(isExpanded));

        if (isExpanded) {
            list.hidden = false;

            if (animate) {
                window.requestAnimationFrame(function () {
                    list.classList.remove('is-collapsed');
                });
            } else {
                list.classList.remove('is-collapsed');
            }

            return;
        }

        list.classList.add('is-collapsed');

        if (!animate) {
            list.hidden = true;
            return;
        }

        window.setTimeout(function () {
            if (button.getAttribute('aria-expanded') === 'false') {
                list.hidden = true;
            }
        }, groupTransitionDuration);
    }

    function initializeNavigationGroups() {
        var states = storedGroupStates();

        groupButtons.forEach(function (button) {
            var list = document.getElementById(button.getAttribute('aria-controls'));
            var group = button.closest('[data-nav-group]');

            if (!list || !group) {
                return;
            }

            var key = group.dataset.navGroup;
            var isCurrent = group.classList.contains('is-current');
            var isExpanded = isCurrent || states[key] !== false;
            setGroupExpanded(button, list, isExpanded, false);

            button.addEventListener('click', function () {
                var nextExpanded = button.getAttribute('aria-expanded') !== 'true';
                setGroupExpanded(button, list, nextExpanded, true);
                states[key] = nextExpanded;
                writeStorage(groupStorageKey, JSON.stringify(states));
            });
        });
    }

    function closeDropdown(dropdown, restoreFocus) {
        if (!dropdown || !dropdown.open) {
            return;
        }

        dropdown.open = false;

        if (restoreFocus) {
            var summary = dropdown.querySelector('summary');
            if (summary) {
                summary.focus();
            }
        }
    }

    function initializeDropdowns() {
        dropdowns.forEach(function (dropdown) {
            var summary = dropdown.querySelector('summary');

            if (summary) {
                summary.setAttribute('aria-expanded', String(dropdown.open));
            }

            dropdown.addEventListener('toggle', function () {
                if (summary) {
                    summary.setAttribute('aria-expanded', String(dropdown.open));
                }

                if (dropdown.open) {
                    dropdowns.forEach(function (otherDropdown) {
                        if (otherDropdown !== dropdown) {
                            closeDropdown(otherDropdown, false);
                        }
                    });
                }
            });
        });

        document.addEventListener('click', function (event) {
            dropdowns.forEach(function (dropdown) {
                if (dropdown.open && !dropdown.contains(event.target)) {
                    closeDropdown(dropdown, false);
                }
            });
        });
    }

    function closeQrActionMenu(restoreFocus) {
        if (!qrActionMenu || !activeQrTrigger) {
            return;
        }

        var trigger = activeQrTrigger;
        trigger.setAttribute('aria-expanded', 'false');
        qrActionMenu.hidden = true;
        qrActionMenu.replaceChildren();
        qrActionMenu.removeAttribute('data-placement');
        qrActionMenu.style.removeProperty('top');
        qrActionMenu.style.removeProperty('left');
        qrActionMenu.style.removeProperty('width');
        qrActionMenu.style.removeProperty('max-height');
        activeQrTrigger = null;

        if (restoreFocus) {
            trigger.focus();
        }
    }

    function positionQrActionMenu(trigger) {
        qrActionMenu.classList.add('is-positioning');
        qrActionMenu.style.top = '0px';
        qrActionMenu.style.left = '0px';
        qrActionMenu.style.width = 'max-content';
        qrActionMenu.style.maxHeight = 'none';

        var anchorRect = trigger.getBoundingClientRect();
        var naturalRect = qrActionMenu.getBoundingClientRect();
        var availableWidth = Math.max(
            0,
            window.innerWidth - (qrViewportPadding * 2)
        );
        var menuWidth = Math.min(
            Math.max(naturalRect.width, anchorRect.width),
            availableWidth
        );
        var spaceBelow = window.innerHeight - anchorRect.bottom - qrViewportPadding;
        var spaceAbove = anchorRect.top - qrViewportPadding;
        var opensUp = naturalRect.height + qrMenuGap > spaceBelow
            && spaceAbove > spaceBelow;
        var availableHeight = Math.max(
            0,
            (opensUp ? spaceAbove : spaceBelow) - qrMenuGap
        );

        qrActionMenu.style.width = menuWidth + 'px';
        qrActionMenu.style.maxHeight = availableHeight + 'px';

        var renderedHeight = Math.min(naturalRect.height, availableHeight);
        var isRtl = document.documentElement.dir === 'rtl';
        var left = isRtl
            ? anchorRect.left
            : anchorRect.right - menuWidth;
        left = Math.min(
            Math.max(left, qrViewportPadding),
            window.innerWidth - qrViewportPadding - menuWidth
        );

        var top = opensUp
            ? anchorRect.top - qrMenuGap - renderedHeight
            : anchorRect.bottom + qrMenuGap;
        top = Math.min(
            Math.max(top, qrViewportPadding),
            window.innerHeight - qrViewportPadding - renderedHeight
        );

        qrActionMenu.style.left = left + 'px';
        qrActionMenu.style.top = top + 'px';
        qrActionMenu.dataset.placement = opensUp ? 'up' : 'down';
        qrActionMenu.classList.remove('is-positioning');
    }

    function openQrActionMenu(trigger) {
        var templateId = trigger.dataset.qrTemplate;
        var template = templateId ? document.getElementById(templateId) : null;

        if (!(template instanceof HTMLTemplateElement)) {
            return;
        }

        if (activeQrTrigger === trigger) {
            closeQrActionMenu(false);
            return;
        }

        closeQrActionMenu(false);
        qrActionMenu.replaceChildren(template.content.cloneNode(true));
        qrActionMenu.querySelectorAll('a, button').forEach(function (item) {
            item.setAttribute('role', 'menuitem');
        });
        activeQrTrigger = trigger;
        trigger.setAttribute('aria-expanded', 'true');
        qrActionMenu.hidden = false;
        positionQrActionMenu(trigger);
    }

    function initializeQrActionMenu() {
        if (qrMenuTriggers.length === 0) {
            return;
        }

        qrActionMenu = document.createElement('div');
        qrActionMenu.id = 'admin-qr-action-menu';
        qrActionMenu.className = 'admin-dropdown__menu employee-qr-action-menu';
        qrActionMenu.setAttribute('role', 'menu');
        qrActionMenu.hidden = true;
        document.body.append(qrActionMenu);

        qrMenuTriggers.forEach(function (trigger) {
            trigger.addEventListener('click', function () {
                openQrActionMenu(trigger);
            });

            trigger.addEventListener('keydown', function (event) {
                if (event.key !== 'ArrowDown') {
                    return;
                }

                event.preventDefault();
                if (activeQrTrigger !== trigger) {
                    openQrActionMenu(trigger);
                }

                var firstItem = qrActionMenu.querySelector('[role="menuitem"]');
                if (firstItem) {
                    firstItem.focus();
                }
            });
        });

        document.addEventListener('click', function (event) {
            if (
                !activeQrTrigger ||
                activeQrTrigger.contains(event.target) ||
                qrActionMenu.contains(event.target)
            ) {
                return;
            }

            closeQrActionMenu(false);
        });

        window.addEventListener('resize', function () {
            closeQrActionMenu(false);
        });

        window.addEventListener('scroll', function (event) {
            if (
                qrActionMenu &&
                event.target instanceof Node &&
                qrActionMenu.contains(event.target)
            ) {
                return;
            }

            closeQrActionMenu(false);
        }, true);
    }

    updateCollapseState(storedSidebarIsCollapsed());
    initializeNavigationGroups();
    initializeDropdowns();
    initializeQrActionMenu();

    document.querySelectorAll('[data-admin-print]').forEach(function (button) {
        button.addEventListener('click', function () {
            window.print();
        });
    });

    if (new URLSearchParams(window.location.search).get('print') === '1') {
        window.addEventListener('load', function () {
            window.print();
        }, { once: true });
    }

    if (collapseButton) {
        collapseButton.addEventListener('click', function () {
            var isCollapsed = !body.classList.contains('is-sidebar-collapsed');
            updateCollapseState(isCollapsed);
            writeStorage(sidebarStorageKey, String(isCollapsed));
        });
    }

    if (openButton) {
        openButton.setAttribute('aria-expanded', 'false');
        openButton.addEventListener('click', function (event) {
            event.preventDefault();
            openMobileNavigation(openButton);
        });
    }

    [closeButton, overlay].forEach(function (control) {
        if (!control) {
            return;
        }

        control.addEventListener('click', function (event) {
            event.preventDefault();
            closeMobileNavigation(true);
        });
    });

    if (sidebar) {
        sidebar.querySelectorAll('.nav-link[href]').forEach(function (link) {
            link.addEventListener('click', function () {
                if (mobileQuery.matches) {
                    closeMobileNavigation(false);
                }
            });
        });
    }

    document.addEventListener('keydown', function (event) {
        trapMobileFocus(event);

        if (event.key !== 'Escape') {
            return;
        }

        dropdowns.forEach(function (dropdown) {
            closeDropdown(dropdown, true);
        });
        closeQrActionMenu(true);

        if (body.classList.contains('is-navigation-open')) {
            closeMobileNavigation(true);
        }
    });

    mobileQuery.addEventListener('change', function (event) {
        if (!event.matches) {
            closeMobileNavigation(false);
        }
    });
}());
