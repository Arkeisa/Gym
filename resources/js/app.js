require('./bootstrap');
import 'flowbite';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Unified notification system
import './notifications';

// Global ambient particle background — mounts once, no-op when absent
import { initGymAmbient } from './ambient';

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initGymAmbient, { once: true });
} else {
    initGymAmbient();
}

// Public meteor layer — motion-independent, mounts once, no-op when the page
// has no [data-public-meteors] root (e.g. Admin).
import { initPublicMeteors } from './public-meteors';

function runPublicMeteors() {
    try {
        initPublicMeteors();
    } catch (e) {
        console.warn('Public meteor init failed:', e);
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', runPublicMeteors, { once: true });
} else {
    runPublicMeteors();
}

// Gym Platform JavaScript

// Brand logo entrance — lazy-loaded: the Motion chunk is only fetched when an
// entry-enabled brand is actually rendered on the page.
function runBrandEntry() {
    if (!document.querySelector('[data-brand-entry-root]')) return;
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    // Safety: if the entry animation never reports completion (chunk failure,
    // script error, etc.), signal completion once after 3s so any coordinating
    // sequence on the page can proceed.
    setTimeout(function () {
        if (!window.brandEntryComplete) {
            window.brandEntryComplete = true;
            window.dispatchEvent(new CustomEvent('brand:entry-complete'));
        }
    }, 3000);

    import(/* webpackChunkName: "brand-entry" */ './brand-entry')
        .then(function (mod) {
            try {
                mod.initBrandEntry();
            } catch (e) {
                console.warn('Brand entry init failed:', e);
            }
        })
        .catch(function (e) {
            console.warn('Brand entry chunk failed to load:', e);
        });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', runBrandEntry, { once: true });
} else {
    runBrandEntry();
}

// Member Dashboard "Power Core" entrance — lazy-loaded: the chunk is only
// fetched on the member dashboard, and Motion resolves to the shared chunk.
function runMemberDashboard() {
    if (!document.querySelector('[data-member-dashboard]')) return;
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    import(/* webpackChunkName: "member-dashboard" */ './member-dashboard')
        .then(function (mod) {
            try {
                mod.initMemberDashboard();
            } catch (e) {
                console.warn('Member dashboard entrance failed:', e);
            }
        })
        .catch(function (e) {
            console.warn('Member dashboard chunk failed to load:', e);
        });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', runMemberDashboard, { once: true });
} else {
    runMemberDashboard();
}

// Video Player Manager
class GymVideoPlayer {
    constructor(videoElement, options = {}) {
        this.video = videoElement;
        this.videoId = options.videoId;
        this.updateUrl = options.updateUrl;
        this.completeUrl = options.completeUrl;
        this.progressInterval = null;
        this.setupEventListeners();
    }

    setupEventListeners() {
        this.video.addEventListener('play', () => this.startProgressTracking());
        this.video.addEventListener('pause', () => this.stopProgressTracking());
        this.video.addEventListener('ended', () => this.onVideoComplete());
        this.video.addEventListener('timeupdate', () => this.onTimeUpdate());
    }

    startProgressTracking() {
        this.progressInterval = setInterval(() => this.updateProgress(), 10000);
    }

    stopProgressTracking() {
        if (this.progressInterval) {
            clearInterval(this.progressInterval);
        }
        this.updateProgress();
    }

    async updateProgress() {
        if (!this.updateUrl) return;
        try {
            await fetch(this.updateUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    position: Math.floor(this.video.currentTime),
                    duration: Math.floor(this.video.duration)
                })
            });
        } catch (e) {
            console.error('Progress update failed:', e);
        }
    }

    onTimeUpdate() {
        // Update progress bar
        const progress = (this.video.currentTime / this.video.duration) * 100;
        const progressBar = document.getElementById('video-progress-fill');
        if (progressBar) progressBar.style.width = progress + '%';
    }

    async onVideoComplete() {
        this.stopProgressTracking();
        if (this.completeUrl) {
            try {
                await fetch(this.completeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });
                // Show completion notification
                this.showNotification('ویدیو با موفقیت تکمیل شد!');
            } catch (e) {
                console.error('Completion update failed:', e);
            }
        }
    }

    showNotification(message) {
        if (typeof notify === 'function') {
            notify('success', message);
        }
    }

    destroy() {
        this.stopProgressTracking();
    }
}

// Dashboard Stats Updater
class DashboardUpdater {
    constructor() {
        this.refreshInterval = null;
    }

    startAutoRefresh(interval = 60000) {
        this.refreshInterval = setInterval(() => this.refreshStats(), interval);
    }

    async refreshStats() {
        // Could be used for real-time dashboard updates
    }

    stopAutoRefresh() {
        if (this.refreshInterval) {
            clearInterval(this.refreshInterval);
        }
    }
}

// Admin Sidebar Component with hover expansion and localStorage persistence
function sidebar() {
    const STORAGE_KEY = 'admin-sidebar-collapsed';

    return {
        sidebarOpen: true,
        mobileSidebar: false,
        sidebarHovered: false,

        init() {
            const stored = localStorage.getItem(STORAGE_KEY);
            if (stored !== null) {
                this.sidebarOpen = stored === 'true';
            } else {
                this.sidebarOpen = false;
            }
            this.applySidebarState();

            this.$watch('sidebarOpen', (value) => {
                localStorage.setItem(STORAGE_KEY, value);
                this.applySidebarState();
            });
        },

        applySidebarState() {},

        toggleSidebar() {
            this.sidebarOpen = !this.sidebarOpen;
        },

        onSidebarMouseEnter() {
            if (window.innerWidth >= 1024) {
                this.sidebarHovered = true;
            }
        },

        onSidebarMouseLeave() {
            this.sidebarHovered = false;
        },
    };
}

// Toast Notifications (unified via notifications.js notify())
function showToast(message, type = 'success') {
    if (typeof notify === 'function') {
        notify(type, message);
    }
}

// Make available globally
window.GymVideoPlayer = GymVideoPlayer;
window.DashboardUpdater = DashboardUpdater;
window.sidebar = sidebar;
window.showToast = showToast;
