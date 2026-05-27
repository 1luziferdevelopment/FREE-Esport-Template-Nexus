document.addEventListener('DOMContentLoaded', () => {
    initAccordions();
    initDropdowns();
    initAlertDismiss();
    initModals();
    initAnimatedProgress();
    initComponentTabs();
    initSortableTables();
});

function initAccordions() {
    const accordions = document.querySelectorAll('.accordion');

    accordions.forEach((accordion) => {
        const headers = accordion.querySelectorAll('.accordion-header');

        headers.forEach((header) => {
            header.addEventListener('click', () => {
                const item = header.closest('.accordion-item');
                if (!item) {
                    return;
                }

                const isExclusive = accordion.classList.contains('accordion-exclusive');
                const isOpen = item.classList.contains('is-open');

                if (isExclusive) {
                    accordion.querySelectorAll('.accordion-item.is-open').forEach((openItem) => {
                        if (openItem !== item) {
                            closeAccordionItem(openItem);
                        }
                    });
                }

                if (isOpen) {
                    closeAccordionItem(item);
                } else {
                    openAccordionItem(item);
                }
            });
        });
    });
}

function openAccordionItem(item) {
    const body = item.querySelector('.accordion-body');
    if (!body) {
        return;
    }

    item.classList.add('is-open');
    body.style.maxHeight = `${body.scrollHeight}px`;
}

function closeAccordionItem(item) {
    const body = item.querySelector('.accordion-body');
    if (!body) {
        return;
    }

    item.classList.remove('is-open');
    body.style.maxHeight = '0px';
}

function initDropdowns() {
    const toggles = document.querySelectorAll('.btn-dropdown[data-dropdown-target]');

    toggles.forEach((toggle) => {
        toggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const wrapper = toggle.closest('.dropdown');
            if (!wrapper) {
                return;
            }

            const willOpen = !wrapper.classList.contains('open');
            document.querySelectorAll('.dropdown.open').forEach((dropdown) => {
                dropdown.classList.remove('open');
            });

            if (willOpen) {
                wrapper.classList.add('open');
            }
        });
    });

    document.addEventListener('click', (event) => {
        document.querySelectorAll('.dropdown.open').forEach((wrapper) => {
            if (!wrapper.contains(event.target)) {
                wrapper.classList.remove('open');
            }
        });
    });
}

function initAlertDismiss() {
    const closeButtons = document.querySelectorAll('.alert-dismissible .alert-close');
    closeButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const alert = button.closest('.alert');
            if (alert) {
                alert.remove();
            }
        });
    });
}

function initModals() {
    const openButtons = document.querySelectorAll('[data-modal-open]');
    let activeModal = null;

    openButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const target = button.getAttribute('data-modal-open');
            const modal = document.getElementById(target);
            if (!modal) {
                return;
            }
            openModal(modal, button);
            activeModal = modal;
        });
    });

    document.querySelectorAll('.modal-overlay').forEach((overlay) => {
        const closeButtons = overlay.querySelectorAll('[data-modal-close]');
        closeButtons.forEach((button) => {
            button.addEventListener('click', () => closeModal(overlay));
        });

        overlay.addEventListener('click', (event) => {
            if (event.target === overlay) {
                closeModal(overlay);
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (!activeModal) {
            return;
        }

        if (event.key === 'Escape') {
            closeModal(activeModal);
            activeModal = null;
            return;
        }

        if (event.key === 'Tab') {
            trapFocus(event, activeModal);
        }
    });
}

function openModal(overlay, trigger) {
    overlay.classList.add('is-open');
    overlay.setAttribute('aria-hidden', 'false');
    overlay.dataset.triggerId = trigger.id || '';

    const focusables = getFocusable(overlay);
    if (focusables.length > 0) {
        focusables[0].focus();
    }
}

function closeModal(overlay) {
    overlay.classList.remove('is-open');
    overlay.setAttribute('aria-hidden', 'true');

    const triggerId = overlay.dataset.triggerId;
    if (triggerId) {
        const trigger = document.getElementById(triggerId);
        if (trigger) {
            trigger.focus();
        }
    }
}

function trapFocus(event, overlay) {
    const focusables = getFocusable(overlay);
    if (focusables.length === 0) {
        return;
    }

    const first = focusables[0];
    const last = focusables[focusables.length - 1];

    if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
    }
}

function getFocusable(element) {
    return Array.from(element.querySelectorAll('a, button, input, textarea, select, [tabindex]:not([tabindex="-1"])'))
        .filter((el) => !el.hasAttribute('disabled') && !el.getAttribute('aria-hidden'));
}

function initAnimatedProgress() {
    const animatedBars = document.querySelectorAll('.progress-bar.progress-animated[data-value]');
    if (animatedBars.length === 0) {
        return;
    }

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            const bar = entry.target;
            const value = bar.getAttribute('data-value') || '0%';
            bar.style.width = value;
            obs.unobserve(bar);
        });
    }, { threshold: 0.2 });

    animatedBars.forEach((bar) => {
        bar.style.width = '0%';
        observer.observe(bar);
    });
}

function initComponentTabs() {
    const tabButtons = document.querySelectorAll('[data-tab-target]');

    tabButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const group = button.getAttribute('data-tab-group') || 'default';
            const targetId = button.getAttribute('data-tab-target');
            if (!targetId) {
                return;
            }

            document.querySelectorAll(`.tab-btn[data-tab-group="${group}"]`).forEach((btn) => {
                btn.classList.remove('active');
            });
            button.classList.add('active');

            document.querySelectorAll(`.tab-panel[data-tab-group="${group}"]`).forEach((panel) => {
                panel.style.display = 'none';
            });

            const panel = document.getElementById(targetId);
            if (panel) {
                panel.style.display = 'block';
            }
        });
    });
}

function initSortableTables() {
    const headers = document.querySelectorAll('.data-table .sortable-header');

    headers.forEach((header) => {
        header.addEventListener('click', () => {
            const table = header.closest('table');
            const tbody = table ? table.querySelector('tbody') : null;
            if (!table || !tbody) {
                return;
            }

            const allHeaders = Array.from(header.parentElement.children);
            const index = allHeaders.indexOf(header);
            const numeric = header.getAttribute('data-sort-type') === 'numeric';
            const asc = !header.classList.contains('sort-asc');

            allHeaders.forEach((h) => h.classList.remove('sort-asc', 'sort-desc'));
            header.classList.add(asc ? 'sort-asc' : 'sort-desc');

            const rows = Array.from(tbody.querySelectorAll('tr'));
            rows.sort((rowA, rowB) => {
                const rawA = rowA.children[index].textContent.trim();
                const rawB = rowB.children[index].textContent.trim();

                if (numeric) {
                    const a = parseFloat(rawA.replace(/[^0-9.-]/g, '')) || 0;
                    const b = parseFloat(rawB.replace(/[^0-9.-]/g, '')) || 0;
                    return asc ? a - b : b - a;
                }

                return asc ? rawA.localeCompare(rawB) : rawB.localeCompare(rawA);
            });

            rows.forEach((row) => tbody.appendChild(row));
        });
    });
}
