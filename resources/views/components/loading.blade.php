<div id="loadingScreen" class="loading-overlay">
    <div class="loading-container">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-3 mb-0 text-muted fw-medium">Please wait...</p>
    </div>
</div>

<style>
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background-color: rgba(0, 0, 0, 0.65);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        backdrop-filter: blur(5px);
        transition: opacity 0.25s ease;
        opacity: 0;
    }

    .loading-overlay.show {
        display: flex !important;
        opacity: 1;
    }

    .loading-container {
        background-color: white;
        padding: 2.5rem 3.5rem;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        min-width: 220px;
        animation: pulse 1.5s ease-in-out infinite alternate;
    }

    @keyframes pulse {
        from { transform: scale(0.98); }
        to { transform: scale(1.02); }
    }

    .spinner-border {
        width: 3.5rem;
        height: 3.5rem;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const loadingScreen = document.getElementById('loadingScreen');

        const showLoading = () => loadingScreen?.classList.add('show');
        const hideLoading = () => loadingScreen?.classList.remove('show');

        hideLoading(); // Start hidden

        // 1. Full page navigation links
        document.addEventListener('click', function (e) {
            const link = e.target.closest('a[href]');
            if (!link) return;

            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;

            // === EXPLICITLY SKIP PDF DOWNLOAD BUTTONS ===
            if (link.classList.contains('pdf-download')) return;

            // Skip modal triggers
            if (link.getAttribute('data-bs-toggle') === 'modal') return;

            // Skip external links
            if (link.hostname && link.hostname !== location.hostname) return;

            showLoading();
        });

        // 2. Traditional form submissions (non-AJAX)
        document.addEventListener('submit', function (e) {
            const form = e.target;

            const isAjaxForm = 
                form.id === 'addStudentForm' ||
                form.id === 'addTeacherForm' ||
                form.id.startsWith('editStudentForm') ||
                form.id.startsWith('editTeacherForm');

            if (isAjaxForm || form.classList.contains('no-loading')) return;

            showLoading();
        }, true);

        // 3. Hide on any modal open
        document.addEventListener('show.bs.modal', hideLoading);

        // 4. Safety nets
        window.addEventListener('pageshow', hideLoading);
        window.addEventListener('load', () => setTimeout(hideLoading, 150));
        setTimeout(hideLoading, 12000); // max 12s
    });
</script>