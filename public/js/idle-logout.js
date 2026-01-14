console.log('Idle logout script loading...');

var idleLogout = {
    // Configuration: All timeouts in milliseconds
timeouts: {
    teacher:    { idle: 30 * 30 * 1000, warning: 15 * 1000 },
    accounting: { idle: 30 * 30 * 1000, warning: 15 * 1000 },
    admin:      { idle: 30 * 30 * 1000, warning: 15 * 1000 }
},


    userType: null,
    idleTimer: null,
    warningTimer: null,
    countdownInterval: null,
    warningShown: false,
    isInitialized: false,
    lastActivityTime: null,
    lastKeepAliveSent: 0,

    detectUserType() {
        const path = window.location.pathname;

        if (path.startsWith('/accounting')) this.userType = 'accounting';
        else if (path.includes('/teacher')) this.userType = 'teacher';
        else if (path.includes('/admin') || path.includes('/hr')) this.userType = 'admin';

        console.log('Detected user type:', this.userType || 'unknown');
        return this.userType;
    },

    getLogoutUrl() {
        return this.userType === 'teacher' ? '/teacher/logout' : '/admin/logout';
    },

    getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    },

    showWarning() {
        if (this.warningShown) return;
        this.warningShown = true;

        const config = this.timeouts[this.userType] || this.timeouts.admin;
        let secondsLeft = config.warning / 1000;

        const existing = document.getElementById('idleWarningModal');
        if (existing) existing.remove();

        const modalHtml = `
        <div class="modal fade" id="idleWarningModal" tabindex="-1"
             data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Session Expiring Soon
                        </h5>
                    </div>
                    <div class="modal-body text-center">
                        <p class="mb-2">
                            Your session will expire in
                            <strong><span id="idleCountdown">05:00</span></strong>
                            due to inactivity.
                        </p>
                        <p class="text-muted small">
                            Move your mouse, press a key, or click below to stay logged in.
                        </p>
                    </div>
                    <div class="modal-footer justify-content-center gap-3">
                        <button type="button" class="btn btn-primary px-4" id="stayLoggedInBtn">
                            Stay Logged In
                        </button>
                        <form method="POST" action="${this.getLogoutUrl()}">
                            <input type="hidden" name="_token" value="${this.getCsrfToken()}">
                            <button type="submit" class="btn btn-outline-danger">
                                Logout Now
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>`;

        document.body.insertAdjacentHTML('beforeend', modalHtml);

        const modalEl = document.getElementById('idleWarningModal');
        const modal = new bootstrap.Modal(modalEl);
        modal.show();

        const countdownEl = document.getElementById('idleCountdown');

        const updateCountdown = () => {
            const min = Math.floor(secondsLeft / 60);
            const sec = secondsLeft % 60;
            countdownEl.textContent =
                `${String(min).padStart(2, '0')}:${String(sec).padStart(2, '0')}`;
        };

        updateCountdown();

        this.countdownInterval = setInterval(() => {
            secondsLeft--;
            updateCountdown();

            if (secondsLeft <= 0) {
                clearInterval(this.countdownInterval);
            }
        }, 1000);

        document.getElementById('stayLoggedInBtn').addEventListener('click', () => {
            this.resetIdleTimer();
        });

        modalEl.addEventListener('hidden.bs.modal', () => {
            this.resetIdleTimer();
        });
    },

    autoLogout() {
        console.log('Auto logout triggered');

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = this.getLogoutUrl();

        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = this.getCsrfToken();

        form.appendChild(tokenInput);
        document.body.appendChild(form);
        form.submit();
    },

    resetIdleTimer() {
        clearTimeout(this.idleTimer);
        clearTimeout(this.warningTimer);
        clearInterval(this.countdownInterval);

        this.warningShown = false;
        this.lastActivityTime = Date.now();

        const modal = document.getElementById('idleWarningModal');
        if (modal) {
            const bsModal = bootstrap.Modal.getInstance(modal);
            if (bsModal) bsModal.hide();
            modal.remove();
        }

        const config = this.timeouts[this.userType] || this.timeouts.admin;
        const timeToWarning = config.idle - config.warning;

        this.warningTimer = setTimeout(() => this.showWarning(), timeToWarning);
        this.idleTimer = setTimeout(() => this.autoLogout(), config.idle);

        this.sendKeepAlive();
    },

    sendKeepAlive() {
        const now = Date.now();
        if (now - this.lastKeepAliveSent < 5000) return;
        if (!document.hasFocus() || !this.getCsrfToken()) return;

        this.lastKeepAliveSent = now;

        fetch('/keep-alive', {
            method: 'GET',
            credentials: 'include'
        }).catch(err => console.log('Keep-alive failed:', err));
    },

    init() {
        if (this.isInitialized) return;
        if (!this.getCsrfToken()) return;

        this.detectUserType();
        if (!this.userType) return;

        const events = ['mousemove', 'mousedown', 'keypress', 'scroll', 'click', 'keydown', 'touchstart'];
        events.forEach(evt => {
            document.addEventListener(evt, e => {
                if (e.target?.closest('#idleWarningModal')) return;
                this.resetIdleTimer();
            }, { passive: true, capture: true });
        });

        this.resetIdleTimer();

        setInterval(() => {
            if (document.visibilityState === 'visible') {
                this.sendKeepAlive();
            }
        }, 5 * 60 * 1000);

        this.isInitialized = true;
        console.log('Idle logout initialized successfully');
    }
};

// Start on DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => idleLogout.init());
} else {
    idleLogout.init();
}
