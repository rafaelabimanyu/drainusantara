import Alpine from 'alpinejs';
import { registerWebMcpTools } from './webmcp';
import { registerCarousels } from './carousel';
import { initAutoTracking } from './tracking';

window.Alpine = Alpine;

Alpine.data('layoutData', () => ({
    init() {
        this.$watch('mobileSearchOpen', open => {
            const dialog = this.$refs.areaSearchDialog;
            if (open) {
                this.$nextTick(() => {
                    if (!this.mobileSearchOpen) return;
                    dialog.showModal();
                    dialog.querySelector('button').focus();
                });
            } else if (dialog.open) {
                dialog.close();
            }
        });

        if (window.location.pathname === '/' || window.location.pathname === '') {
            const updateFromHash = () => {
                const hash = window.location.hash;
                if (hash === '#layanan') this.activeSection = 'layanan';
                else if (hash === '#area') this.activeSection = 'area';
                else if (!hash || hash === '#') this.activeSection = 'home';
            };

            updateFromHash();
            window.addEventListener('hashchange', updateFromHash);

            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            this.activeSection = entry.target.id;
                        }
                    });
                    if (window.scrollY < 200) {
                        this.activeSection = 'home';
                    }
                }, {
                    rootMargin: '-20% 0px -60% 0px',
                    threshold: 0.1
                });

                window.addEventListener('scroll', () => {
                    if (window.scrollY < 200) {
                        this.activeSection = 'home';
                    }
                }, { passive: true });

                this.$nextTick(() => {
                    ['layanan', 'area'].forEach(id => {
                        const el = document.getElementById(id);
                        if (el) observer.observe(el);
                    });
                });
            }
        }
    },
    trapSearchFocus(event) {
        const dialog = this.$refs.areaSearchDialog;
        const items = [...dialog.querySelectorAll('a[href], button, input')]
            .filter(el => !el.disabled && el.getClientRects().length);
        const first = items[0], last = items.at(-1);
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    },
    activeSection: 'home',
    activeMenu: null,
    areaSearch: '',
    sidebarOpen: false,
    mobileSearchOpen: false,
    tentangDrawerOpen: false,
    whatsappNumber: window.__DRAINUSANTARA_WA__ || '6285609009009',
    contextualWaMsg: window.__DRAINUSANTARA_CONTEXTUAL_WA_MSG__ || 'Halo Admin Drainusantara, saluran air di rumah saya sedang mampet. Mohon info teknisi terdekat.',
    contextualWaUrl: window.__DRAINUSANTARA_DYNAMIC_WA_URL__ || 'https://wa.me/6285609009009',
    _cachedAreas: null,
    get areas() {
        if (!this._cachedAreas) {
            const el = document.getElementById('drainusantara-areas-data');
            if (el && el.textContent) {
                try {
                    this._cachedAreas = JSON.parse(el.textContent);
                } catch (e) {
                    this._cachedAreas = [];
                }
            } else {
                this._cachedAreas = window.__DRAINUSANTARA_AREAS__ || [];
            }
        }
        return this._cachedAreas;
    },
    filterArea(area) {
        const q = this.areaSearch.trim().toLowerCase();
        if (!q) {
            return area.type === 'Provinsi' || area.type === 'Kota';
        }
        if (area.search && area.search.includes(q)) {
            return true;
        }
        if (area.type === 'Kecamatan' && q.length >= 3 && q.includes(area.search)) {
            return true;
        }
        return false;
    }
}));

registerCarousels(Alpine);

registerWebMcpTools();

initAutoTracking();

Alpine.start();

