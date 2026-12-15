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

    // Landing page instant documentation search
    const searchInput = document.getElementById('docs-search-input');
    const resultsPanel = document.getElementById('docs-search-results');
    const resultsList = document.getElementById('docs-search-list');
    const resultsCount = document.getElementById('docs-search-count');
    const categoryCards = Array.from(document.querySelectorAll('[data-category-card]'));
    const searchIndexEl = document.getElementById('docs-search-index');

    if (searchInput && resultsPanel && resultsList && searchIndexEl) {
        let index = [];
        try {
            index = JSON.parse(searchIndexEl.textContent || '[]');
        } catch {
            index = [];
        }

        const runSearch = () => {
            const q = searchInput.value.trim().toLowerCase();
            if (!q) {
                resultsPanel.hidden = true;
                categoryCards.forEach((card) => card.classList.remove('hidden'));
                return;
            }

            const matchedCategories = new Set();
            const matches = index.filter((item) => {
                const hit =
                    item.title.toLowerCase().includes(q) ||
                    item.summary.toLowerCase().includes(q) ||
                    item.category_title.toLowerCase().includes(q);
                if (hit) matchedCategories.add(item.category_slug);
                return hit;
            });

            categoryCards.forEach((card) => {
                const slug = card.getAttribute('data-category-card');
                card.classList.toggle('hidden', !matchedCategories.has(slug));
            });

            resultsList.innerHTML = '';
            if (matches.length === 0) {
                if (resultsCount) resultsCount.textContent = '0 matching articles';
                const li = document.createElement('li');
                li.className = 'text-sm text-slate-400 py-2';
                li.textContent = `No articles matched "${searchInput.value.trim()}".`;
                resultsList.appendChild(li);
            } else {
                if (resultsCount) resultsCount.textContent = `${matches.length} matching article${matches.length === 1 ? '' : 's'}`;
                matches.slice(0, 12).forEach((item) => {
                    const li = document.createElement('li');
                    const a = document.createElement('a');
                    a.href = item.url;
                    a.className = 'flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3 hover:border-emerald-400/40 hover:bg-white/[0.06] transition-colors';
                    a.innerHTML = `<span class="text-sm font-medium text-white"></span><span class="text-xs font-mono text-emerald-300"></span>`;
                    a.querySelector('span:first-child').textContent = item.title;
                    a.querySelector('span:last-child').textContent = item.category_title;
                    li.appendChild(a);
                    resultsList.appendChild(li);
                });
            }
            resultsPanel.hidden = false;
        };

        searchInput.addEventListener('input', runSearch);
    }

    // Inner docs: collapsible left sidebar categories
    document.querySelectorAll('[data-sidebar-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('aria-controls');
            const list = targetId ? document.getElementById(targetId) : null;
            if (!list) return;
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', String(!expanded));
            list.hidden = expanded;
            const chevron = btn.querySelector('[data-chevron]');
            if (chevron) {
                chevron.classList.toggle('rotate-90', !expanded);
            }
        });
    });

    // Inner docs: mobile sidebar drawer toggle
    const sidebarDrawerBtn = document.getElementById('docs-sidebar-drawer-toggle');
    const sidebarEl = document.getElementById('docs-sidebar');
    if (sidebarDrawerBtn && sidebarEl) {
        sidebarDrawerBtn.addEventListener('click', () => {
            const expanded = sidebarDrawerBtn.getAttribute('aria-expanded') === 'true';
            sidebarDrawerBtn.setAttribute('aria-expanded', String(!expanded));
            sidebarEl.classList.toggle('hidden', expanded);
        });
    }

    // Training: Knowledge Check reveal toggles
    document.querySelectorAll('[data-quiz-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-quiz-toggle');
            const ans = targetId ? document.getElementById(targetId) : null;
            if (!ans) return;
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', String(!expanded));
            ans.hidden = expanded;
            btn.textContent = expanded ? 'Reveal Answer' : 'Hide Answer';
        });
    });

    // Training: Screenshot lightbox (<dialog>)
    const lightbox = document.getElementById('screenshot-lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxTitle = document.getElementById('lightbox-title');
    const lightboxClose = document.getElementById('lightbox-close');
    if (lightbox && lightboxImg && lightboxTitle) {
        document.querySelectorAll('[data-lightbox-src]').forEach((el) => {
            el.addEventListener('click', () => {
                lightboxImg.src = el.getAttribute('data-lightbox-src') || '';
                const title = el.getAttribute('data-lightbox-title') || '';
                lightboxImg.alt = title;
                lightboxTitle.textContent = title;
                lightbox.showModal();
            });
        });
        if (lightboxClose) {
            lightboxClose.addEventListener('click', () => lightbox.close());
        }
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) lightbox.close();
        });
    }

    // Training: Lab & Capstone checklist persistence (localStorage)
    const STORAGE_KEY = 'anyam_training_labs_v1';
    const loadProgress = () => {
        try {
            return JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
        } catch {
            return {};
        }
    };
    const saveProgress = (data) => {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
        } catch {
            // ignore storage quota errors
        }
    };

    const labChecks = Array.from(document.querySelectorAll('[data-lab-check]'));
    if (labChecks.length > 0) {
        const state = loadProgress();
        const updateCounter = () => {
            const modSlug = labChecks[0].getAttribute('data-lab-check');
            const doneCount = labChecks.filter((cb) => cb.checked).length;
            const counterEl = document.querySelector(`[data-lab-counter="${modSlug}"]`);
            if (counterEl) counterEl.textContent = `${doneCount} / ${labChecks.length} done`;
        };

        labChecks.forEach((cb) => {
            const modSlug = cb.getAttribute('data-lab-check');
            const idx = cb.getAttribute('data-step-index');
            if (state[modSlug] && state[modSlug][idx]) {
                cb.checked = true;
            }
            cb.addEventListener('change', () => {
                const nextState = loadProgress();
                nextState[modSlug] = nextState[modSlug] || {};
                nextState[modSlug][idx] = cb.checked;
                saveProgress(nextState);
                updateCounter();
            });
        });
        updateCounter();
    }

    // Training Hub: Overall progress bar
    const progressRoot = document.querySelector('[data-training-progress]');
    if (progressRoot) {
        const state = loadProgress();
        const badges = Array.from(document.querySelectorAll('[data-module-badge]'));
        let totalSteps = 0;
        let doneSteps = 0;

        badges.forEach((badge) => {
            const slug = badge.getAttribute('data-module-badge');
            const match = (badge.textContent || '').match(/(\d+)/);
            const count = match ? parseInt(match[1], 10) : 0;
            totalSteps += count;
            const modDone = state[slug] ? Object.values(state[slug]).filter(Boolean).length : 0;
            doneSteps += Math.min(modDone, count);
            if (modDone > 0) {
                badge.textContent = `${modDone}/${count} done`;
            }
        });

        const pct = totalSteps > 0 ? Math.round((doneSteps / totalSteps) * 100) : 0;
        const label = document.getElementById('training-progress-label');
        const fill = document.getElementById('training-progress-fill');
        const bar = document.getElementById('training-progress-bar');
        if (label) label.textContent = `${doneSteps} / ${totalSteps} steps completed (${pct}%)`;
        if (fill) fill.style.width = `${pct}%`;
        if (bar) bar.setAttribute('aria-valuenow', String(pct));
    }
});
