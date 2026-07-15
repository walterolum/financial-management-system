/**
 * LOMAM-MOT Agro Inputs - Main Application JavaScript
 * Core app module loaded on every page
 */

const App = {
    _toastContainer: null,
    _toastCount: 0,
    _maxToasts: 5,
    _notificationInterval: null,
    _refreshInterval: null,
    _csrfToken: null,

    /**
     * Initialize the application
     */
    init() {
        this._csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        this.initSidebar();
        this.initToasts();
        this.initModals();
        this.initForms();
        this.initDeleteConfirmations();
        this.initNotifications();
        this.initDropdowns();
        this.initAutoRefresh();
        this.initDropdownsOutsideClick();
    },

    /* ===========================
       SIDEBAR
       =========================== */

    /**
     * Initialize sidebar toggle, collapse, and mobile behavior
     */
    initSidebar() {
        const sidebar = document.querySelector('.sidebar');
        const hamburger = document.querySelector('.hamburger-btn');
        const overlay = document.querySelector('.sidebar-overlay');

        if (!sidebar) return;

        // Restore state
        const collapsed = localStorage.getItem('sidebar_collapsed');
        if (collapsed === 'true' && window.innerWidth > 768) {
            sidebar.classList.add('collapsed');
            document.querySelector('.main-content')?.classList.add('sidebar-collapsed');
        }

        // Hamburger toggle
        if (hamburger) {
            hamburger.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    sidebar.classList.toggle('open');
                    overlay?.classList.toggle('active');
                } else {
                    sidebar.classList.toggle('collapsed');
                    document.querySelector('.main-content')?.classList.toggle('sidebar-collapsed');
                    localStorage.setItem('sidebar_collapsed', sidebar.classList.contains('collapsed'));
                }
            });
        }

        // Close on overlay click (mobile)
        if (overlay) {
            overlay.addEventListener('click', () => {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
            });
        }

        // Highlight active menu item
        this.highlightActiveMenu();

        // Close sidebar on resize to mobile
        window.addEventListener('resize', () => {
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('collapsed');
                document.querySelector('.main-content')?.classList.remove('sidebar-collapsed');
            }
        });
    },

    /**
     * Highlight the current page's menu item in the sidebar
     */
    highlightActiveMenu() {
        const currentPath = window.location.pathname;
        const menuLinks = document.querySelectorAll('.sidebar .nav-link, .sidebar a');

        menuLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (!href) return;

            const linkPath = new URL(href, window.location.origin).pathname;
            if (currentPath === linkPath || (linkPath !== '/' && currentPath.startsWith(linkPath))) {
                link.classList.add('active');
                const parent = link.closest('.nav-item, .menu-item, li');
                if (parent) parent.classList.add('active');
            }
        });
    },

    /* ===========================
       TOAST NOTIFICATIONS
       =========================== */

    /**
     * Initialize toast container
     */
    initToasts() {
        this._createToastContainer();
    },

    /**
     * Create the toast container element
     * @private
     */
    _createToastContainer() {
        if (this._toastContainer) return;
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.style.cssText = 'position:fixed;bottom:20px;right:20px;z-index:10000;display:flex;flex-direction:column-reverse;gap:10px;pointer-events:none;';
        document.body.appendChild(container);
        this._toastContainer = container;
    },

    /**
     * Show a toast notification
     * @param {string} message - The message to display
     * @param {string} type - success, error, warning, info
     * @param {number} duration - Auto-dismiss time in ms
     */
    toast(message, type = 'success', duration = 4000) {
        this._createToastContainer();

        // Limit visible toasts
        const existing = this._toastContainer.querySelectorAll('.app-toast');
        if (existing.length >= this._maxToasts) {
            existing[0].remove();
        }

        const colors = {
            success: '#22c55e',
            error: '#ef4444',
            warning: '#f59e0b',
            info: '#3b82f6'
        };

        const icons = {
            success: '&#10003;',
            error: '&#10007;',
            warning: '&#9888;',
            info: '&#8505;'
        };

        const toast = document.createElement('div');
        toast.className = 'app-toast';
        toast.style.cssText = `
            pointer-events:auto;background:${colors[type] || colors.info};color:#fff;
            padding:14px 20px;border-radius:8px;box-shadow:0 4px 20px rgba(0,0,0,0.25);
            display:flex;align-items:center;gap:12px;min-width:300px;max-width:450px;
            transform:translateX(120%);transition:transform 0.35s cubic-bezier(0.34,1.56,0.64,1),opacity 0.3s;
            font-size:14px;line-height:1.4;position:relative;opacity:0;cursor:pointer;
        `;

        toast.innerHTML = `
            <span style="font-size:18px;font-weight:bold;flex-shrink:0;">${icons[type] || icons.info}</span>
            <span style="flex:1;">${this._escapeHtml(message)}</span>
            <button class="toast-close" style="background:none;border:none;color:#fff;font-size:18px;cursor:pointer;opacity:0.7;padding:0 0 0 8px;flex-shrink:0;" aria-label="Close">&times;</button>
        `;

        // Animate in
        this._toastContainer.appendChild(toast);
        requestAnimationFrame(() => {
            toast.style.transform = 'translateX(0)';
            toast.style.opacity = '1';
        });

        const closeBtn = toast.querySelector('.toast-close');
        const dismiss = () => {
            toast.style.transform = 'translateX(120%)';
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 400);
        };

        closeBtn.addEventListener('click', (e) => { e.stopPropagation(); dismiss(); });
        toast.addEventListener('click', dismiss);

        if (duration > 0) {
            setTimeout(dismiss, duration);
        }

        return toast;
    },

    /* ===========================
       MODALS
       =========================== */

    /**
     * Initialize modal functionality
     */
    initModals() {
        // Close on overlay click
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal-overlay') || e.target.classList.contains('modal')) {
                const modal = e.target.closest('.modal-overlay') || e.target;
                if (modal?.id) this.closeModal(modal.id);
            }
        });

        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const openModals = document.querySelectorAll('.modal-overlay.active, .modal.show, .modal[style*="display: flex"]');
                openModals.forEach(modal => {
                    if (modal.id) this.closeModal(modal.id);
                });
            }
        });

        // Close buttons inside modals
        document.addEventListener('click', (e) => {
            if (e.target.matches('[data-modal-close]') || e.target.closest('[data-modal-close]')) {
                const btn = e.target.closest('[data-modal-close]');
                const modalId = btn?.getAttribute('data-modal-close');
                if (modalId) this.closeModal(modalId);
            }
        });
    },

    /**
     * Open a modal by ID
     * @param {string} modalId - The modal element ID
     */
    openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        document.body.style.overflow = 'hidden';
        modal.style.display = 'flex';
        modal.classList.add('active');

        requestAnimationFrame(() => {
            modal.classList.add('show');
            modal.style.opacity = '1';
        });

        // Focus first focusable element
        const focusable = modal.querySelector('input:not([type="hidden"]), select, textarea, button:not([data-modal-close])');
        if (focusable) focusable.focus();
    },

    /**
     * Close a modal by ID
     * @param {string} modalId - The modal element ID
     */
    closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        modal.style.opacity = '0';
        modal.classList.remove('show');

        setTimeout(() => {
            modal.style.display = 'none';
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }, 300);
    },

    /* ===========================
       FORMS
       =========================== */

    /**
     * Initialize AJAX form handling and validation
     */
    initForms() {
        document.querySelectorAll('form[data-ajax]').forEach(form => {
            form.addEventListener('submit', (e) => this.handleAjaxForm(e));
        });

        // Real-time validation for required fields
        document.querySelectorAll('input[required], select[required], textarea[required]').forEach(input => {
            input.addEventListener('blur', () => this.validateField(input));
            input.addEventListener('input', () => {
                if (input.classList.contains('is-invalid')) {
                    this.validateField(input);
                }
            });
        });

        // Phone number validation
        document.querySelectorAll('input[type="tel"], input[data-type="phone"]').forEach(input => {
            input.addEventListener('blur', () => this.validatePhone(input));
        });
    },

    /**
     * Handle AJAX form submission
     * @param {Event} e - Submit event
     * @returns {Promise<void>}
     */
    async handleAjaxForm(e) {
        e.preventDefault();
        const form = e.target;

        if (!this.validateForm(form)) return;

        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn?.innerHTML;

        try {
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner"></span> Processing...';
            }

            const formData = new FormData(form);
            const url = form.action || window.location.href;
            const method = form.method || 'POST';

            const response = await fetch(url, {
                method,
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': this._csrfToken,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (response.ok && data.success !== false) {
                this.toast(data.message || 'Operation completed successfully', 'success');
                if (data.redirect) {
                    setTimeout(() => window.location.href = data.redirect, 1000);
                } else if (data.reload) {
                    setTimeout(() => window.location.reload(), 1000);
                }
                form.dispatchEvent(new CustomEvent('ajax-success', { detail: data }));
            } else {
                this.toast(data.message || 'An error occurred', 'error');
                if (data.errors) {
                    this.showValidationErrors(form, data.errors);
                }
                form.dispatchEvent(new CustomEvent('ajax-error', { detail: data }));
            }
        } catch (err) {
            console.error('Form submission error:', err);
            this.toast('Network error. Please try again.', 'error');
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        }
    },

    /**
     * Validate all required fields in a form
     * @param {HTMLFormElement} form
     * @returns {boolean}
     */
    validateForm(form) {
        let valid = true;
        form.querySelectorAll('[required]').forEach(field => {
            if (!this.validateField(field)) valid = false;
        });

        const phoneField = form.querySelector('input[data-type="phone"], input[type="tel"]');
        if (phoneField && phoneField.value && !this.validatePhone(phoneField)) {
            valid = false;
        }

        return valid;
    },

    /**
     * Validate a single field
     * @param {HTMLElement} field
     * @returns {boolean}
     */
    validateField(field) {
        const value = field.value?.trim();
        let isValid = true;
        let message = '';

        if (field.hasAttribute('required') && !value) {
            isValid = false;
            message = 'This field is required';
        }

        if (isValid && field.type === 'email' && value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                isValid = false;
                message = 'Please enter a valid email address';
            }
        }

        if (isValid && (field.type === 'number' || field.dataset.type === 'number') && value) {
            const min = parseFloat(field.min);
            const max = parseFloat(field.max);
            const num = parseFloat(value);
            if (!isNaN(min) && num < min) { isValid = false; message = `Minimum value is ${min}`; }
            if (!isNaN(max) && num > max) { isValid = false; message = `Maximum value is ${max}`; }
        }

        this._showFieldError(field, isValid ? '' : message);
        return isValid;
    },

    /**
     * Validate Ugandan phone number format
     * @param {HTMLInputElement} field
     * @returns {boolean}
     */
    validatePhone(field) {
        const value = field.value?.trim();
        if (!value) return true; // Not required

        const cleaned = value.replace(/[\s\-()]/g, '');
        const validFormats = /^(?:\+256|256|0)[7]\d{8}$/;

        const isValid = validFormats.test(cleaned);
        this._showFieldError(field, isValid ? '' : 'Enter a valid Ugandan phone number (+256 or 0...)');
        return isValid;
    },

    /**
     * Show error message below a field
     * @private
     * @param {HTMLElement} field
     * @param {string} message
     */
    _showFieldError(field, message) {
        let errorEl = field.parentElement?.querySelector('.field-error');
        if (message) {
            field.classList.add('is-invalid');
            if (!errorEl) {
                errorEl = document.createElement('span');
                errorEl.className = 'field-error';
                errorEl.style.cssText = 'color:#ef4444;font-size:12px;margin-top:4px;display:block;';
                field.parentElement?.appendChild(errorEl);
            }
            errorEl.textContent = message;
            errorEl.style.display = 'block';
        } else {
            field.classList.remove('is-invalid');
            if (errorEl) errorEl.style.display = 'none';
        }
    },

    /**
     * Show validation errors from server response
     * @private
     * @param {HTMLFormElement} form
     * @param {Object} errors
     */
    showValidationErrors(form, errors) {
        Object.entries(errors).forEach(([field, messages]) => {
            const input = form.querySelector(`[name="${field}"], [name="${field}[]"]`);
            if (input) {
                this._showFieldError(input, Array.isArray(messages) ? messages[0] : messages);
            }
        });
    },

    /* ===========================
       DELETE CONFIRMATIONS
       =========================== */

    /**
     * Initialize delete confirmation handlers
     */
    initDeleteConfirmations() {
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-confirm-delete]');
            if (!btn) return;
            e.preventDefault();

            const message = btn.dataset.confirmDelete || 'Are you sure you want to delete this item?';
            const url = btn.dataset.url || btn.href;

            this.confirmDelete(message, () => {
                if (url) window.location.href = url;
            });
        });
    },

    /**
     * Show a delete confirmation dialog
     * @param {string} message - Confirmation message
     * @param {Function} callback - Called on confirm
     */
    confirmDelete(message = 'Are you sure you want to delete this item?', callback) {
        const modalId = 'confirm-delete-modal';
        let modal = document.getElementById(modalId);

        if (modal) modal.remove();

        modal = document.createElement('div');
        modal.id = modalId;
        modal.style.cssText = 'position:fixed;inset:0;z-index:10001;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,0.5);opacity:0;transition:opacity 0.3s;';
        modal.innerHTML = `
            <div style="background:#fff;border-radius:12px;padding:30px;max-width:420px;width:90%;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,0.3);transform:scale(0.9);transition:transform 0.3s;">
                <div style="width:60px;height:60px;border-radius:50%;background:#fef2f2;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                    <span style="font-size:28px;color:#ef4444;">&#9888;</span>
                </div>
                <h3 style="margin:0 0 10px;font-size:18px;color:#1f2937;">Confirm Delete</h3>
                <p style="margin:0 0 24px;color:#6b7280;font-size:14px;line-height:1.5;">${this._escapeHtml(message)}</p>
                <div style="display:flex;gap:12px;justify-content:center;">
                    <button id="confirm-cancel-btn" style="padding:10px 24px;border:1px solid #d1d5db;background:#fff;border-radius:8px;cursor:pointer;font-size:14px;color:#374151;transition:background 0.2s;">Cancel</button>
                    <button id="confirm-ok-btn" style="padding:10px 24px;border:none;background:#ef4444;color:#fff;border-radius:8px;cursor:pointer;font-size:14px;font-weight:600;transition:background 0.2s;">Delete</button>
                </div>
            </div>
        `;

        document.body.appendChild(modal);
        document.body.style.overflow = 'hidden';

        requestAnimationFrame(() => {
            modal.style.opacity = '1';
            modal.querySelector('div').style.transform = 'scale(1)';
        });

        const cleanup = () => {
            modal.style.opacity = '0';
            modal.querySelector('div').style.transform = 'scale(0.9)';
            setTimeout(() => { modal.remove(); document.body.style.overflow = ''; }, 300);
        };

        modal.querySelector('#confirm-cancel-btn').addEventListener('click', cleanup);
        modal.querySelector('#confirm-ok-btn').addEventListener('click', () => {
            cleanup();
            if (typeof callback === 'function') callback();
        });
        modal.addEventListener('click', (e) => {
            if (e.target === modal) cleanup();
        });
    },

    /* ===========================
       NOTIFICATIONS
       =========================== */

    /**
     * Initialize notification polling
     */
    initNotifications() {
        this._fetchUnreadCount();
        this._notificationInterval = setInterval(() => this._fetchUnreadCount(), 30000);
    },

    /**
     * Fetch unread notification count from server
     * @private
     */
    async _fetchUnreadCount() {
        try {
            const res = await fetch('/api/notifications/unread-count', {
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this._csrfToken }
            });
            const data = await res.json();
            const badges = document.querySelectorAll('.notification-badge, .notif-badge');
            badges.forEach(badge => {
                const count = data.count || 0;
                badge.textContent = count;
                badge.style.display = count > 0 ? '' : 'none';
            });

            if (data.notifications && data.notifications.length > 0) {
                data.notifications.forEach(n => {
                    if (!sessionStorage.getItem(`notif_shown_${n.id}`)) {
                        this.toast(n.message || n.text || 'New notification', 'info', 6000);
                        sessionStorage.setItem(`notif_shown_${n.id}`, '1');
                    }
                });
            }
        } catch {
            // Silently fail - polling should not show errors
        }
    },

    /* ===========================
       DROPDOWNS
       =========================== */

    /**
     * Initialize dropdown menus
     */
    initDropdowns() {
        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-dropdown]');
            if (trigger) {
                e.preventDefault();
                e.stopPropagation();
                const targetId = trigger.getAttribute('data-dropdown');
                const dropdown = document.getElementById(targetId);
                if (!dropdown) return;

                // Close other open dropdowns
                document.querySelectorAll('.dropdown-menu.show, .dropdown-menu.active').forEach(d => {
                    if (d !== dropdown) d.classList.remove('show', 'active');
                });

                dropdown.classList.toggle('show');
                dropdown.classList.toggle('active');
            }
        });
    },

    /**
     * Close dropdowns when clicking outside
     */
    initDropdownsOutsideClick() {
        document.addEventListener('click', (e) => {
            if (!e.target.closest('[data-dropdown]') && !e.target.closest('.dropdown-menu')) {
                document.querySelectorAll('.dropdown-menu.show, .dropdown-menu.active').forEach(d => {
                    d.classList.remove('show', 'active');
                });
            }
        });
    },

    /* ===========================
       AUTO REFRESH
       =========================== */

    /**
     * Initialize auto-refresh for dashboard stats
     */
    initAutoRefresh() {
        const dashboard = document.querySelector('.dashboard-stats, [data-auto-refresh]');
        if (!dashboard) return;

        this._refreshInterval = setInterval(() => {
            this._refreshDashboardStats();
        }, 60000);
    },

    /**
     * Refresh dashboard stat cards
     * @private
     */
    async _refreshDashboardStats() {
        try {
            const res = await fetch('/api/dashboard/stats', {
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this._csrfToken }
            });
            const data = await res.json();

            Object.entries(data).forEach(([key, value]) => {
                const el = document.querySelector(`[data-stat="${key}"]`);
                if (el) {
                    if (typeof value === 'number') {
                        el.textContent = this.formatMoney(value);
                    } else {
                        el.textContent = value;
                    }
                    el.classList.add('stat-updated');
                    setTimeout(() => el.classList.remove('stat-updated'), 1000);
                }
            });
        } catch {
            // Silently fail
        }
    },

    /* ===========================
       UTILITY FUNCTIONS
       =========================== */

    /**
     * Format a number as UGX currency
     * @param {number} amount
     * @returns {string}
     */
    formatMoney(amount) {
        const num = parseFloat(amount) || 0;
        return 'UGX ' + num.toLocaleString('en-UG', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
    },

    /**
     * Format a date string
     * @param {string|Date} date
     * @param {Object} options - Intl.DateTimeFormat options
     * @returns {string}
     */
    formatDate(date, options = {}) {
        const d = new Date(date);
        if (isNaN(d.getTime())) return 'Invalid date';
        const defaults = { year: 'numeric', month: 'short', day: 'numeric' };
        return d.toLocaleDateString('en-UG', { ...defaults, ...options });
    },

    /**
     * Debounce a function
     * @param {Function} func
     * @param {number} wait - Milliseconds
     * @returns {Function}
     */
    debounce(func, wait = 300) {
        let timeout;
        return function (...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    },

    /**
     * Make an AJAX request
     * @param {string} url
     * @param {string} method - GET, POST, PUT, DELETE
     * @param {Object|FormData} data
     * @returns {Promise<Object>}
     */
    async ajax(url, method = 'GET', data = null) {
        const options = {
            method: method.toUpperCase(),
            headers: {
                'X-CSRF-TOKEN': this._csrfToken,
                'Accept': 'application/json'
            }
        };

        if (data) {
            if (data instanceof FormData) {
                options.body = data;
            } else {
                options.headers['Content-Type'] = 'application/json';
                options.body = JSON.stringify(data);
            }
        }

        const response = await fetch(url, options);
        return response.json();
    },

    /**
     * Get a URL query parameter by name
     * @param {string} name
     * @returns {string|null}
     */
    getUrlParam(name) {
        const params = new URLSearchParams(window.location.search);
        return params.get(name);
    },

    /**
     * Copy text to clipboard
     * @param {string} text
     * @returns {Promise<void>}
     */
    async copyToClipboard(text) {
        try {
            await navigator.clipboard.writeText(text);
            this.toast('Copied to clipboard', 'success', 2000);
        } catch {
            // Fallback
            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.style.cssText = 'position:fixed;left:-9999px;';
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            textarea.remove();
            this.toast('Copied to clipboard', 'success', 2000);
        }
    },

    /**
     * Escape HTML to prevent XSS
     * @private
     * @param {string} str
     * @returns {string}
     */
    _escapeHtml(str) {
        if (!str) return '';
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }
};

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', () => App.init());
