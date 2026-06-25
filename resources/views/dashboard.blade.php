@include('partials.header')
@include('partials.modal')

<style>
    /* PAGE TRANSITION ANIMATIONS */
    #main {
        animation: fadeInUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* EXIT ANIMATION (bago mag redirect) */
    .page-exit {
        animation: fadeOutDown 0.25s ease-out forwards !important;
    }
    
    @keyframes fadeOutDown {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(15px);
        }
    }
    
    /* SIDEBAR LINK HOVER ANIMATION */
    .sidebar-content a {
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .sidebar-content a:hover {
        transform: translateX(5px);
        background: rgba(0, 200, 83, 0.1);
    }
    
    /* ACTIVE PAGE INDICATOR ANIMATION */
    .sidebar-content a.active {
        background: linear-gradient(90deg, rgba(0, 200, 83, 0.2), transparent);
        border-left: 3px solid #00c853;
    }
    
    /* MAIN CONTENT TRANSITION */
    .content-wrapper {
        transition: all 0.3s ease;
    }
    
    /* LOADING SPINNER */
    .page-loader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }
    
    .page-loader.active {
        opacity: 1;
        visibility: visible;
    }
    
    .loader-spinner {
        width: 50px;
        height: 50px;
        border: 3px solid rgba(0, 200, 83, 0.3);
        border-top-color: #00c853;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    /* SIDEBAR MOBILE SLIDE ANIMATION */
    .offcanvas {
        transition: transform 0.3s ease-in-out;
    }
    
    /* CARD ANIMATIONS (staggered) */
    .card {
        animation: fadeInScale 0.4s ease-out;
        animation-fill-mode: both;
    }
    
    @keyframes fadeInScale {
        from {
            opacity: 0;
            transform: scale(0.98);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    /* Staggered card animations */
    .card:nth-child(1) { animation-delay: 0.05s; }
    .card:nth-child(2) { animation-delay: 0.1s; }
    .card:nth-child(3) { animation-delay: 0.15s; }
    .card:nth-child(4) { animation-delay: 0.2s; }
    .card:nth-child(5) { animation-delay: 0.25s; }
    
    /* SMOOTH SCROLL */
    html {
        scroll-behavior: smooth;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <!-- Mobile Offcanvas Sidebar -->
        <nav id="sidebarMenuMobile" class="offcanvas offcanvas-start d-md-none fw-bold" tabindex="-1" style="background:#131212;">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title text-white">Menu</h5>
                <button type="button" class="btn-close btn-close-white text-reset" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body">
                @include('partials.sidebar-content')
            </div>
        </nav>

        <!-- Desktop Sidebar -->
        <div class="col-md-3 col-lg-2 d-none d-md-block text-dark fw-bold sidebar p-3 min-vh-100" style="background: #131212;">
            @include('partials.sidebar-content')
        </div>

        <!-- Main Content with Animation -->
        <main class="col-md-9 col-lg-10 px-md-4 mt-4" id="main">
            <div class="content-wrapper" id="contentWrapper">
                @yield('content')
            </div>
        </main>
    </div>
</div>

<!-- Page Loader -->
<div class="page-loader" id="pageLoader">
    <div class="loader-spinner"></div>
</div>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-dark fw-bold">Change Password</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small">
                    Update your password to keep your account secure.
                </p>
                <form action="{{ route('change.password') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-dark fw-bold">Current Password</label>
                        <input type="password" name="current_password"
                               class="form-control  text-dark border-secondary"
                               placeholder="Enter current password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-bold">New Password</label>
                        <input type="password" name="new_password"
                               class="form-control text-dark border-secondary"
                               placeholder="Enter new password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-bold">Confirm Password</label>
                        <input type="password" name="new_password_confirmation"
                               class="form-control  text-dark border-secondary"
                               placeholder="Confirm new password" required>
                    </div>
                    <small class="text-muted">
                        Tip: Use strong password (letters + numbers + symbols).
                    </small>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-success w-100">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Dark Mode Toggle
document.getElementById('darkModeSwitch')?.addEventListener('change', function () {
    document.body.classList.toggle('dark-mode');
});

// PAGE TRANSITION - Add exit animation when clicking sidebar links
document.addEventListener('DOMContentLoaded', function () {
    const contentWrapper = document.getElementById('contentWrapper');
    const pageLoader = document.getElementById('pageLoader');
    
    // Get all sidebar links
    const sidebarLinks = document.querySelectorAll('.sidebar-content a, .offcanvas-body a');
    
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            // Check if it's an internal link (not modal or external)
            if (href && href !== '#' && !href.startsWith('#') && !href.startsWith('http')) {
                e.preventDefault();
                
                // Add exit animation
                if (contentWrapper) {
                    contentWrapper.style.animation = 'fadeOutDown 0.25s ease-out forwards';
                }
                
                // Show loader
                if (pageLoader) {
                    pageLoader.classList.add('active');
                }
                
                // Navigate to new page after animation
                setTimeout(() => {
                    window.location.href = href;
                }, 250);
            }
        });
    });
    
    // Remove animation class when page loads
    window.addEventListener('pageshow', function() {
        if (contentWrapper) {
            contentWrapper.style.animation = '';
        }
        if (pageLoader) {
            pageLoader.classList.remove('active');
        }
    });
    
    // Handle success/error modals
    @if(session('error'))
        var errorModalEl = document.getElementById('errorModal');
        if (errorModalEl) {
            errorModalEl.addEventListener('hidden.bs.modal', function () {
                var changePasswordModal = new bootstrap.Modal(document.getElementById('changePasswordModal'));
                changePasswordModal.show();
            });
        }
    @endif
});

// Add active class to current sidebar link
document.addEventListener('DOMContentLoaded', function() {
    const currentUrl = window.location.pathname;
    const sidebarLinks = document.querySelectorAll('.sidebar-content a');
    
    sidebarLinks.forEach(link => {
        const linkUrl = link.getAttribute('href');
        if (linkUrl && currentUrl === linkUrl) {
            link.classList.add('active');
        }
    });
});
</script>

@include('partials.footer')