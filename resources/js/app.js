document.addEventListener('DOMContentLoaded', () => {
    const announcer = document.getElementById('live-announcer');
    const announce = (msg) => {
        if (!announcer) return;
        announcer.textContent = '';
        requestAnimationFrame(() => {
            announcer.textContent = msg;
        });
    };

    // Copy-to-clipboard buttons for code blocks
    document.querySelectorAll('[data-copy-target]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const targetId = btn.getAttribute('data-copy-target');
            const codeEl = targetId ? document.getElementById(targetId) : null;
            const text = codeEl ? codeEl.innerText : '';
            if (!text) return;

            try {
                await navigator.clipboard.writeText(text);
                const labelEl = btn.querySelector('[data-copy-label]');
                const original = labelEl ? labelEl.textContent : btn.textContent;
                if (labelEl) labelEl.textContent = 'Copied';
                announce('Copied command to clipboard');
                setTimeout(() => {
                    if (labelEl) labelEl.textContent = original;
                }, 1800);
            } catch {
                announce('Copy failed. Please select and copy manually.');
            }
        });
    });

    // Mobile nav toggle
    const navToggle = document.getElementById('mobile-nav-toggle');
    const mobileNav = document.getElementById('mobile-nav');
    if (navToggle && mobileNav) {
        navToggle.addEventListener('click', () => {
            const expanded = navToggle.getAttribute('aria-expanded') === 'true';
            navToggle.setAttribute('aria-expanded', String(!expanded));
            mobileNav.hidden = expanded;
        });
    }

    // Accessible OS / Section Tabs with arrow keys & hidden="until-found"
    document.querySelectorAll('[data-tabs]').forEach((container) => {
        const tablist = container.querySelector('[role="tablist"]');
        if (!tablist) return;
        const tabs = Array.from(tablist.querySelectorAll('[role="tab"]'));
        const panels = Array.from(container.querySelectorAll('[role="tabpanel"]'));

        const activateTab = (selectedTab, moveFocus = false) => {
            tabs.forEach((tab) => {
                const isSelected = tab === selectedTab;
                tab.setAttribute('aria-selected', String(isSelected));
                tab.setAttribute('tabindex', isSelected ? '0' : '-1');
            });

            panels.forEach((panel) => {
                const matches = panel.getAttribute('aria-labelledby') === selectedTab.id;
                if (matches) {
                    panel.removeAttribute('hidden');
                } else {
                    panel.setAttribute('hidden', 'until-found');
                }
            });

            if (moveFocus) {
                selectedTab.focus();
            }
        };

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => activateTab(tab, false));
            tab.addEventListener('keydown', (e) => {
                let nextIndex = null;
                if (e.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
                else if (e.key === 'ArrowLeft') nextIndex = (index - 1 + tabs.length) % tabs.length;
                else if (e.key === 'Home') nextIndex = 0;
                else if (e.key === 'End') nextIndex = tabs.length - 1;

                if (nextIndex !== null) {
                    e.preventDefault();
                    activateTab(tabs[nextIndex], true);
                }
            });
        });

        panels.forEach((panel) => {
            panel.addEventListener('beforematch', () => {
                const tabId = panel.getAttribute('aria-labelledby');
                const matchingTab = tabs.find((t) => t.id === tabId);
                if (matchingTab) activateTab(matchingTab, false);
            });
        });
    });
});
