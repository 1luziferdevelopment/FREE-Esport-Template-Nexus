/**
 * NEXUS Esports - Match Detail & Standings JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
    // ----------------------------------------------------
    // 1. Map Tab Switching (Match Detail)
    // ----------------------------------------------------
    const mapTabs = document.querySelectorAll('.map-tab');
    const scoreboardBlocks = document.querySelectorAll('.scoreboard-map-content');

    if (mapTabs.length > 0 && scoreboardBlocks.length > 0) {
        mapTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active class from all tabs and blocks
                mapTabs.forEach(t => t.classList.remove('active'));
                scoreboardBlocks.forEach(b => {
                    b.classList.remove('active');
                    b.style.display = 'none';
                });

                // Add active class to clicked tab
                tab.classList.add('active');
                
                // Show corresponding block
                const mapId = tab.getAttribute('data-map-id');
                const targetBlock = document.getElementById(`map-scoreboard-${mapId}`);
                if (targetBlock) {
                    targetBlock.classList.add('active');
                    targetBlock.style.display = 'block';
                }
            });
        });
    }

    // ----------------------------------------------------
    // 2. Round Timeline Hover (Match Detail Tooltips)
    // ----------------------------------------------------
    const roundSlots = document.querySelectorAll('.round-slot');
    
    if (roundSlots.length > 0) {
        roundSlots.forEach(slot => {
            slot.addEventListener('mouseenter', (e) => {
                const tooltipText = slot.getAttribute('data-tooltip');
                if (!tooltipText) return;

                // Create tooltip element
                const tooltip = document.createElement('div');
                tooltip.className = 'round-tooltip';
                tooltip.innerHTML = tooltipText;
                tooltip.style.position = 'absolute';
                tooltip.style.background = 'rgba(10, 10, 15, 0.95)';
                tooltip.style.border = '1px solid var(--accent-primary)';
                tooltip.style.boxShadow = '0 0 10px rgba(0, 240, 255, 0.3)';
                tooltip.style.color = '#ffffff';
                tooltip.style.padding = '0.5rem 0.75rem';
                tooltip.style.borderRadius = '4px';
                tooltip.style.fontSize = '0.75rem';
                tooltip.style.fontFamily = 'var(--font-mono)';
                tooltip.style.pointerEvents = 'none';
                tooltip.style.zIndex = '1000';
                tooltip.style.whiteSpace = 'nowrap';
                tooltip.style.transform = 'translate(-50%, -120%)';
                
                document.body.appendChild(tooltip);

                // Position tooltip
                const rect = slot.getBoundingClientRect();
                tooltip.style.left = `${rect.left + window.scrollX + rect.width / 2}px`;
                tooltip.style.top = `${rect.top + window.scrollY}px`;

                slot.addEventListener('mouseleave', () => {
                    tooltip.remove();
                }, { once: true });
            });
        });
    }

    // ----------------------------------------------------
    // 3. Animierte Stat-Bars (Scroll Trigger)
    // ----------------------------------------------------
    const statBars = document.querySelectorAll('.stat-bar-track');
    
    if (statBars.length > 0) {
        const animateStatBars = (entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const fillLeft = entry.target.querySelector('.stat-bar-fill-left');
                    const fillRight = entry.target.querySelector('.stat-bar-fill-right');
                    
                    if (fillLeft) {
                        const targetWidth = fillLeft.getAttribute('data-width') || '50%';
                        fillLeft.style.width = targetWidth;
                    }
                    if (fillRight) {
                        const targetWidth = fillRight.getAttribute('data-width') || '50%';
                        fillRight.style.width = targetWidth;
                    }
                    
                    observer.unobserve(entry.target);
                }
            });
        };

        const barObserver = new IntersectionObserver(animateStatBars, {
            threshold: 0.1
        });

        statBars.forEach(bar => {
            // Set initial style to 0 for animation
            const fillLeft = bar.querySelector('.stat-bar-fill-left');
            const fillRight = bar.querySelector('.stat-bar-fill-right');
            if (fillLeft) fillLeft.style.width = '0%';
            if (fillRight) fillRight.style.width = '0%';
            
            barObserver.observe(bar);
        });
    }

    // Player detail signature bars
    const playerBars = document.querySelectorAll('.agent-progress-fill');
    if (playerBars.length > 0) {
        const playerBarObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) {
                    return;
                }

                const fill = entry.target;
                const width = fill.getAttribute('data-width') || fill.style.width || '50%';
                fill.style.width = '0%';
                requestAnimationFrame(() => {
                    fill.style.width = width;
                });
                observer.unobserve(fill);
            });
        }, { threshold: 0.2 });

        playerBars.forEach(fill => {
            playerBarObserver.observe(fill);
        });
    }

    // ----------------------------------------------------
    // 4. Tabellen-Sortierung (Standings / Scoreboards)
    // ----------------------------------------------------
    const sortableHeaders = document.querySelectorAll('.sortable-header');
    
    if (sortableHeaders.length > 0) {
        sortableHeaders.forEach(header => {
            header.addEventListener('click', () => {
                const table = header.closest('table');
                const tbody = table.querySelector('tbody');
                const rows = Array.from(tbody.querySelectorAll('tr'));
                const index = Array.from(header.parentNode.children).indexOf(header);
                const isAscending = header.classList.contains('sort-asc');
                const isNumeric = header.getAttribute('data-sort-type') === 'numeric';

                // Reset sorting classes on all headers of this table
                header.parentNode.querySelectorAll('th').forEach(th => {
                    th.classList.remove('sort-asc', 'sort-desc');
                });

                // Toggle sort order
                const direction = isAscending ? -1 : 1;
                header.classList.add(isAscending ? 'sort-desc' : 'sort-asc');

                rows.sort((rowA, rowB) => {
                    const cellA = rowA.children[index].textContent.trim();
                    const cellB = rowB.children[index].textContent.trim();

                    if (isNumeric) {
                        // Extract numeric values (handling ratios like 12-3, KDA, ratings etc.)
                        let valA = parseFloat(cellA.replace(/[^0-9.-]/g, ''));
                        let valB = parseFloat(cellB.replace(/[^0-9.-]/g, ''));
                        
                        // Handle records like '12-3' by counting wins
                        if (cellA.includes('-')) {
                            valA = parseFloat(cellA.split('-')[0]);
                        }
                        if (cellB.includes('-')) {
                            valB = parseFloat(cellB.split('-')[0]);
                        }

                        return (valA - valB) * direction;
                    } else {
                        return cellA.localeCompare(cellB) * direction;
                    }
                });

                // Append sorted rows to tbody
                rows.forEach(row => tbody.appendChild(row));
            });
        });
    }
});
