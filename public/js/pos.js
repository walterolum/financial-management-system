/**
 * LOMAM-MOT AIFMS — POS Utilities Module
 * Lightweight helpers used by the POS page (create.php)
 * The main POS logic lives in create.php inline JS.
 * This file provides shared utilities.
 */

const POSUtils = {
    /**
     * Format a number as UGX currency
     * @param {number} amount
     * @returns {string}
     */
    formatMoney(amount) {
        return 'UGX ' + Number(amount).toLocaleString('en-UG', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
    },

    /**
     * Debounce function — limits how often a function fires
     * @param {Function} fn
     * @param {number} delay - milliseconds
     * @returns {Function}
     */
    debounce(fn, delay = 300) {
        let timer;
        return function (...args) {
            clearTimeout(timer);
            timer = setTimeout(() => fn.apply(this, args), delay);
        };
    },

    /**
     * Show a toast notification
     * @param {string} message
     * @param {string} type - 'success' | 'error' | 'warning' | 'info'
     * @param {number} duration - ms before auto-dismiss
     */
    toast(message, type = 'success', duration = 3000) {
        let container = document.getElementById('posToastContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'posToastContainer';
            container.style.cssText = 'position:fixed;top:80px;right:20px;z-index:99999;display:flex;flex-direction:column;gap:8px;pointer-events:none;';
            document.body.appendChild(container);
        }

        const colors = {
            success: '#2e7d32',
            error: '#d32f2f',
            warning: '#f57c00',
            info: '#1565c0'
        };
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };

        const toast = document.createElement('div');
        toast.style.cssText = `
            background: ${colors[type] || colors.info};
            color: #fff;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 8px;
            pointer-events: auto;
            animation: posToastIn 0.3s ease-out;
            max-width: 360px;
        `;
        toast.innerHTML = `<i class="fas ${icons[type] || icons.info}"></i> <span>${this.escapeHtml(message)}</span>`;
        container.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            toast.style.transition = 'all 0.3s ease-in';
            setTimeout(() => toast.remove(), 300);
        }, duration);
    },

    /**
     * Escape HTML to prevent XSS
     * @param {string} str
     * @returns {string}
     */
    escapeHtml(str) {
        if (!str) return '';
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    },

    /**
     * Print a receipt in a new window
     * @param {string} html - receipt HTML content
     */
    printReceipt(html) {
        const win = window.open('', '_blank', 'width=400,height=600');
        if (!win) {
            this.toast('Pop-up blocked. Please allow pop-ups for printing.', 'warning');
            return;
        }
        win.document.write(`<!DOCTYPE html><html><head><title>Receipt</title>
            <style>
                body{font-family:'Courier New',monospace;font-size:12px;padding:10px;margin:0;width:300px;}
                .center{text-align:center;}.right{text-align:right;}
                table{width:100%;border-collapse:collapse;}
                th,td{padding:3px 0;text-align:left;}
                .divider{border-top:1px dashed #000;margin:8px 0;}
                .double-divider{border-top:2px solid #000;margin:8px 0;}
                .totals-row td{padding:2px 0;}
                .grand-total td{font-size:14px;font-weight:bold;border-top:2px solid #000;padding-top:4px;}
                .footer-note{text-align:center;margin-top:10px;font-size:11px;}
                @media print{body{padding:0;}}
            </style></head><body>${html}</body></html>`);
        win.document.close();
        win.focus();
        setTimeout(() => { win.print(); }, 400);
    },

    /**
     * Update the live clock element
     * @param {string} elementId
     */
    startClock(elementId) {
        const el = document.getElementById(elementId);
        if (!el) return;
        const update = () => {
            const now = new Date();
            el.textContent = now.toLocaleDateString('en-US', { weekday: 'short', hour: '2-digit', minute: '2-digit', second: '2-digit' });
        };
        update();
        setInterval(update, 1000);
    }
};

// Add CSS animation for toasts
if (!document.getElementById('posToastStyles')) {
    const style = document.createElement('style');
    style.id = 'posToastStyles';
    style.textContent = '@keyframes posToastIn{from{transform:translateX(100%);opacity:0}to{transform:translateX(0);opacity:1}}';
    document.head.appendChild(style);
}
