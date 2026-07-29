require('./bootstrap');
import 'flowbite';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Unified notification system
import './notifications';

// Gym Platform JavaScript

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
