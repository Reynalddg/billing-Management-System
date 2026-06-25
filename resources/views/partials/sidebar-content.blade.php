<style>
/* ========== BLACK & GOLD THEME ========== */
:root {
    --gold: #D4AF37;
    --gold-dark: #B4942E;
    --gold-light: #F5E18B;
    --black-deep: #000000;
    --black-rich: #0A0A0A;
    --black-card: #111111;
    --gray-gold: #2A2A2A;
}

/* Sidebar Container - Black & Gold */
.sidebar-wrapper {
    background: var(--black-deep);
    min-height: 100vh;
    border-right: 1px solid rgba(212, 175, 55, 0.2);
}

/* Profile Image - Gold Ring Effect */
.rounded-circle {
    border: 3px solid var(--gold);
    padding: 2px;
    box-shadow: 0 0 15px rgba(212, 175, 55, 0.3);
}

/* User Name - Gold Accent */
.text-white {
    color: #ffffff !important;
    font-weight: 600;
    letter-spacing: 0.3px;
}

/* Change Password Button - Gold Gradient */
.btn-change-password {
    background: linear-gradient(90deg, var(--gold) 0%, var(--gold-dark) 100%) !important;
    color: #000000 !important;
    font-weight: 700 !important;
    border: none !important;
    border-radius: 8px !important;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(212, 175, 55, 0.2);
}

.btn-change-password:hover {
    background: linear-gradient(90deg, var(--gold-dark) 0%, #9A7B2E 100%) !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
}

.btn-change-password i {
    margin-right: 6px;
}

/* Section Headers - "Managed", "Reports", "Employees" */
.section-header {
    color: var(--gold) !important;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    padding: 0 12px;
    margin-top: 8px;
    margin-bottom: 6px;
    opacity: 0.85;
}

/* Nav Links - Default State */
.nav-link-custom {
    color: #cccccc !important;
    background: transparent;
    border-radius: 10px;
    margin: 4px 8px;
    padding: 10px 16px !important;
    transition: all 0.25s ease;
    font-weight: 500;
    font-size: 0.9rem;
}

.nav-link-custom i {
    width: 28px;
    font-size: 1.1rem;
    color: #aaaaaa;
    transition: 0.2s;
}

.nav-link-custom:hover {
    background: rgba(212, 175, 55, 0.12);
    color: var(--gold) !important;
}

.nav-link-custom:hover i {
    color: var(--gold);
}

/* ========== ACTIVE LINK - HIGHLIGHT (BLACK & GOLD) ========== */
.nav-link-custom.active {
    background: linear-gradient(95deg, rgba(212, 175, 55, 0.18) 0%, rgba(180, 148, 46, 0.08) 100%);
    color: var(--gold) !important;
    border-left: 3px solid var(--gold);
    font-weight: 700;
}

.nav-link-custom.active i {
    color: var(--gold);
}

/* Logout special - slight gold border on hover */
#logout {
    cursor: pointer;
}

#logout:hover {
    background: rgba(212, 175, 55, 0.12);
    color: var(--gold) !important;
}

hr {
    border-color: rgba(212, 175, 55, 0.2);
    margin: 12px 0;
    opacity: 0.6;
}

/* For any additional content */
.hover-effect {
    transition: all 0.2s ease;
}

/* Small text adjustments */
.small-text-gold {
    color: var(--gold-light);
    font-size: 0.7rem;
}

/* Custom Scrollbar for sidebar */
::-webkit-scrollbar {
    width: 4px;
}
::-webkit-scrollbar-track {
    background: var(--black-rich);
}
::-webkit-scrollbar-thumb {
    background: var(--gold);
    border-radius: 4px;
}
</style>

<div class="text-center mb-2 mt-1">
    <img src="{{ asset('images/userprofile.png') }}" 
         class="rounded-circle"
         width="90" 
         height="90" 
         alt="Admin Image">
    <div class="text-white mt-2 fw-semibold">
        {{ auth()->user()->first_name ?? 'Admin' }} {{ auth()->user()->last_name ?? '' }}
    </div>
    <div class="" style="color: rgb(218, 216, 212)"></div>
</div>

<div class="text-center">
    <button class="btn btn-sm w-75 text-white fw-semibold btn-change-password"
        style="background: linear-gradient(90deg, #0821c3, #0d0254); border: none; border-radius: 8px;"
        data-bs-toggle="modal" data-bs-target="#changePasswordModal">
        <i class="bi bi-key-fill"></i> Change Password
    </button>
</div>

<ul class="nav flex-column">
    <hr>
    <p class="small px-2 section-header">Managed</p>

    <a class="nav-link px-3 py-2 text-white d-flex align-items-center hover-effect nav-link-custom {{ request()->routeIs('areas*') ? 'active' : '' }}" 
       id="attendance" href="{{ route('areas') }}">
        <i class="fas fa-users me-2"></i>
        Areas 
    </a>

    <a class="nav-link px-3 py-2 text-white d-flex align-items-center hover-effect nav-link-custom {{ request()->routeIs('plans*') ? 'active' : '' }}" 
       id="attendance" href="{{ route('plans') }}">
        <i class="fas fa-graduation-cap me-2"></i>
        Plans 
    </a>

    <a class="nav-link px-3 py-2 text-white d-flex align-items-center hover-effect nav-link-custom {{ request()->routeIs('clients*') ? 'active' : '' }}" 
       id="attendance" href="{{ route('clients') }}">
        <i class="fa-solid fa-users me-2"></i>
        Clients 
    </a>

    <a class="nav-link px-3 py-2 text-white d-flex align-items-center hover-effect nav-link-custom {{ request()->routeIs('bills*') ? 'active' : '' }}" 
       id="attendance" href="{{ route('bills') }}">
        <i class="fas fa-file-invoice-dollar me-2"></i>
        Bills 
    </a>

    <hr>
    <p class="small px-2 section-header">Reports</p>

    <a class="nav-link px-3 py-2 text-white d-flex align-items-center hover-effect nav-link-custom {{ request()->routeIs('installations*') ? 'active' : '' }}" 
       id="attendance" href="{{ route('installations') }}">
        <i class="fa-solid fa-tools me-2"></i>
        Install
    </a>

    <a class="nav-link px-3 py-2 text-white d-flex align-items-center hover-effect nav-link-custom {{ request()->routeIs('concerns*') ? 'active' : '' }}" 
       id="attendance" href="{{ route('concerns') }}">
        <i class="fas fa-headset me-2"></i>
        Technical
    </a>

    <hr>

    @if(Auth::user()->role == 'admin')
        <p class="small px-2 section-header">Employees</p>

        <a class="nav-link px-3 py-2 text-white d-flex align-items-center hover-effect nav-link-custom {{ request()->routeIs('users*') ? 'active' : '' }}"
           href="{{ route('users') }}">
            <i class="fas fa-user-shield me-2"></i>
            Staff
        </a>

        <a class="nav-link px-3 py-2 text-white d-flex align-items-center hover-effect nav-link-custom {{ request()->routeIs('technicians*') ? 'active' : '' }}" 
           id="attendance" href="{{ route('technicians') }}">
            <i class="fas fa-wrench me-2"></i>
            Technicians
        </a>

        <li class="nav-item">
            <a href="#" class="nav-link px-3 py-2 text-white d-flex align-items-center hover-effect nav-link-custom" id="logout"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-right-from-bracket me-2"></i> Log Out
            </a>
            <form id="logout-form" action="/logout" method="POST" class="d-none">
                @csrf
            </form>
        </li>
    @endif
</ul>

<!-- Optional: Add JavaScript to ensure active class persist on click (pure CSS also works if routes match) -->
<script>
    // This ensures any manual click also highlights correctly after page navigation is handled by backend
    document.querySelectorAll('.nav-link-custom').forEach(link => {
        link.addEventListener('click', function() {
            // The active class will be set by the server-side condition (request()->routeIs)
            // This just removes any conflict; we keep blade logic primary.
        });
    });
</script>