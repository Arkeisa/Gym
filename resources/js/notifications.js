/**
 * Unified Notification System
 * Uses SweetAlert2 toast mode — consistent with order-status notifications.
 *
 * Usage:
 *   notify('success', 'عنوان', 'پیام');
 *   notify('error', 'خطا', 'پیام', { timer: false });
 *   notify('warning', 'هشدار', 'پیام');
 *   notify('info', 'اطلاعات', 'پیام');
 *   notifyConfirm({ title: '...', text: '...', confirmButtonText: '...', cancelButtonText: '...' }).then(...)
 */

(function () {
    if (typeof Swal === 'undefined') return;

    var defaults = {
        success: { icon: 'success', timer: 3000, timerProgressBar: true, showConfirmButton: false },
        error:   { icon: 'error',   timer: false, showConfirmButton: true, confirmButtonText: 'بستن' },
        warning: { icon: 'warning', timer: 4000, timerProgressBar: true, showConfirmButton: false },
        info:    { icon: 'info',    timer: 3500, timerProgressBar: true, showConfirmButton: false },
    };

    var iconColors = {
        success: '#10b981',
        error:   '#ef4444',
        warning: '#f59e0b',
        info:    '#3b82f6',
    };

    /**
     * Show a toast notification.
     * @param {string} type - 'success' | 'error' | 'warning' | 'info'
     * @param {string} title - Message text (if message omitted) or title
     * @param {string} [message] - Message text when title is provided
     * @param {object} [overrides] - Extra SweetAlert2 options
     */
    window.notify = function (type, title, message, overrides) {
        type = (type && defaults[type]) ? type : 'info';
        var cfg = Object.assign({}, defaults[type], {
            toast: true,
            position: 'top-start',
            title: message || title,
            showClass: { popup: 'animate__animated animate__fadeInDown' },
            hideClass: { popup: 'animate__animated animate__fadeOutUp' },
            confirmButtonColor: iconColors[type],
            customClass: { popup: 'swal2-notify-' + type },
        }, overrides || {});

        if (title && message) {
            cfg.title = title;
            cfg.text = message;
        }

        return Swal.fire(cfg);
    };

    /**
     * Show a modal confirmation dialog (non-toast).
     * Returns the SweetAlert2 promise.
     * @param {object} opts - { title, text, confirmButtonText, cancelButtonText, icon, ... }
     */
    window.notifyConfirm = function (opts) {
        return Swal.fire(Object.assign({
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#f59e0b',
            cancelButtonColor: '#6b7280',
            confirmButtonText: opts.confirmButtonText || 'تأیید',
            cancelButtonText: opts.cancelButtonText || 'انصراف',
            customClass: { popup: 'swal2-notify-confirm' },
        }, opts));
    };

    /**
     * Process Laravel session flash messages rendered as data attributes.
     * Called once on DOMContentLoaded.
     */
    window.processFlashMessages = function () {
        document.querySelectorAll('[data-notify]').forEach(function (el) {
            var type = el.getAttribute('data-notify') || 'info';
            var title = el.getAttribute('data-notify-title') || '';
            var message = el.getAttribute('data-notify-message') || el.textContent.trim();
            var timer = el.getAttribute('data-notify-timer');
            var opts = {};
            if (timer === 'false' || timer === '0') opts.timer = false;
            else if (timer) opts.timer = parseInt(timer, 10);
            if (message) notify(type, title, message, opts);
            el.remove();
        });
    };
})();
