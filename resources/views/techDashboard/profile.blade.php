@extends('layouts.app')

@section('content')
<style>
    body { 
        background: #0f0f0f; 
        color: #fff; 
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    .page-title { 
        color: #fff; 
        font-size: 18px;
        font-weight: 700;
        letter-spacing: -0.3px;
        background: linear-gradient(135deg, #fff 0%, #a0a0a0 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .card {
        background: linear-gradient(135deg, #1a1a1a 0%, #141414 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 20px;
        color: #fff;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .card:hover {
        transform: translateY(-2px);
        border-color: #D4AF37;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
    }

    .form-control {
        background: #121212;
        border: 1px solid #2a2a2a;
        color: #fff;
        border-radius: 12px;
        padding: 10px 14px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        background: #121212;
        color: #fff;
         border-color: #D4AF37;
        box-shadow: 0 0 0 3px rgba(0, 200, 83, 0.1);
        outline: none;
    }

    .form-label {
        font-size: 12px;
        font-weight: 600;
        color: #bdbdbd;
        margin-bottom: 6px;
        letter-spacing: 0.3px;
    }

    .btn-success {
            background: linear-gradient(90deg, #D4AF37, #FFD966, #D4AF37);

        border: none;
        font-weight: 700;
        font-size: 14px;
        padding: 12px;
        border-radius: 12px;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-success:hover { 
            background: linear-gradient(90deg, #D4AF37, #FFD966, #d0b24e);

        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(0, 200, 83, 0.4);
    }

    .btn-danger {
        background: linear-gradient(135deg, #ff3b30 0%, #e53935 100%);
        border: none;
        font-weight: 700;
        font-size: 14px;
        padding: 12px;
        border-radius: 12px;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-danger:hover { 
        background: linear-gradient(135deg, #ff5248 0%, #f44336 100%);
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(255, 59, 48, 0.4);
    }

    .btn:active {
        transform: translateY(0);
    }

    /* PROFILE HEADER */
    .profile-header {
        text-align: center;
        margin-bottom: 25px;
        animation: fadeInUp 0.5s ease-out;
    }

    .profile-icon {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: auto;
        font-size: 45px;
        color:#D4AF37;
        border: 3px solid #c39b16;
        transition: all 0.3s ease;
    }

    .profile-icon:hover {
        transform: scale(1.05);
        border-color: #D4AF37;
    }

    .profile-name {
        margin-top: 12px;
        font-size: 20px;
        font-weight: 700;
        background: linear-gradient(135deg, #fff 0%, #a0a0a0 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .profile-role {
        font-size: 12px;
        color: #D4AF37;
        margin-top: 4px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .section-title {
        font-size: 14px;
        font-weight: 700;
        color: #D4AF37;
        margin-bottom: 16px;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title::before {
        content: '';
        width: 4px;
        height: 20px;
        background: #D4AF37;
        border-radius: 2px;
    }

    .custom-hr {
        border: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        margin: 12px 0;
    }

    /* ALERTS */
    .alert-success {
        background: linear-gradient(135deg, rgba(0, 200, 83, 0.15) 0%, rgba(0, 168, 68, 0.15) 100%);
        border: 1px solid #c39b16;
        color: #D4AF37;
        border-radius: 12px;
        font-weight: 600;
        font-size: 13px;
        padding: 12px 16px;
        margin-bottom: 20px;
        animation: slideDown 0.5s ease-out;
    }

    .alert-danger {
        background: linear-gradient(135deg, rgba(255, 59, 48, 0.15) 0%, rgba(229, 57, 53, 0.15) 100%);
        border: 1px solid rgba(255, 59, 48, 0.3);
        color: #ff3b30;
        border-radius: 12px;
        font-weight: 600;
        font-size: 13px;
        padding: 12px 16px;
        margin-bottom: 20px;
        animation: slideDown 0.5s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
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

    /* LOGOUT MODAL */
    .modal-content {
        background: linear-gradient(135deg, #1a1a1a 0%, #141414 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 20px;
        color: #fff;
    }

    .modal-header {
        border-bottom-color: rgba(255, 255, 255, 0.08);
    }

    .modal-footer {
        border-top-color: rgba(255, 255, 255, 0.08);
    }

    .btn-secondary {
        background: #2a2a2a;
        border: none;
        border-radius: 10px;
        padding: 8px 20px;
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        background: #3a3a3a;
        transform: translateY(-1px);
    }

    /* ANIMATIONS */
    .card {
        animation: fadeInUp 0.5s ease-out;
        animation-fill-mode: both;
    }

    .card:nth-child(1) { animation-delay: 0.1s; }
    .card:nth-child(2) { animation-delay: 0.2s; }
    .card:nth-child(3) { animation-delay: 0.3s; }

    /* SCROLLBAR */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #1a1a1a;
    }

    ::-webkit-scrollbar-thumb {
        background: #2a2a2a;
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #3a3a3a;
    }

    /* RESPONSIVE */
    @media (max-width: 576px) {
        .profile-icon {
            width: 80px;
            height: 80px;
            font-size: 35px;
        }
        
        .profile-name {
            font-size: 18px;
        }
        
        .card-body {
            padding: 1.25rem !important;
        }
    }
</style>

<section class="mt-3 px-3">
    <div class="d-flex justify-content-between align-items-center">
        <h6 class="fw-bold page-title mb-0">👤 Technician Profile</h6>
        <span class="badge" style="background: #3e3001;; color: #D4AF37;; font-size: 11px;">
            {{ date('F d, Y') }}
        </span>
    </div>
    <hr class="custom-hr">
</section>

<section class="px-3 pb-4">

    <!-- SUCCESS/ERROR MESSAGES -->
    @if(session('success'))
        <div class="alert alert-success" role="alert">
            <span style="margin-right: 8px;">✓</span> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <span style="margin-right: 8px;">⚠</span> 
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    @endif

    <!-- PROFILE HEADER -->
    <div class="profile-header">
        <div class="profile-icon">
            <i class="bi bi-person-fill"></i>
        </div>
        <div class="profile-name">{{ auth()->user()->first_name }} {{ auth()->user()->middle_name }} {{ auth()->user()->last_name }}</div>
        <div class="profile-role">⚡ TECHNICIAN</div>
    </div>

    <!-- EDIT NAME -->
    <div class="card p-4 mb-3">
        <div class="section-title mb-3">
            📝 Edit Full Name
        </div>

        <form action="{{ route('profile.update.name') }}" method="POST">
            @csrf
            @method('PUT')

            <label for="first_name" class="form-label">FIRST NAME</label>
            <input type="text" 
                   name="first_name" 
                   class="form-control mb-3" 
                   value="{{ auth()->user()->first_name }}" 
                   required>

            <label for="middle_name" class="form-label">MIDDLE NAME</label>
            <input type="text" 
                   name="middle_name" 
                   class="form-control mb-3" 
                   value="{{ auth()->user()->middle_name }}" 
                   required>

            <label for="last_name" class="form-label">LAST NAME</label>
            <input type="text" 
                   name="last_name" 
                   class="form-control mb-3" 
                   value="{{ auth()->user()->last_name }}" 
                   required>

            <button class="btn btn-success w-100" type="submit">
                💾 Save Name
            </button>
        </form>
    </div>

    <!-- CHANGE PASSWORD -->
    <div class="card p-4 mb-3">
        <div class="section-title mb-3">
            🔒 Change Password
        </div>

        <form action="{{ route('profile.update.password') }}" method="POST">
            @csrf
            @method('PUT')

            <input type="password" 
                   name="current_password" 
                   class="form-control mb-3" 
                   placeholder="Current Password" 
                   required>

            <input type="password" 
                   name="new_password" 
                   class="form-control mb-3" 
                   placeholder="New Password" 
                   required>

            <input type="password" 
                   name="new_password_confirmation" 
                   class="form-control mb-3" 
                   placeholder="Confirm New Password" 
                   required>

            <button class="btn btn-success w-100" type="submit">
                🔄 Update Password
            </button>
        </form>
    </div>

    <!-- LOGOUT WITH CONFIRMATION MODAL -->
    <div class="card p-4">
        <div class="section-title mb-3">
            🚪 Account Actions
        </div>
        
        <button class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#logoutModal">
            🚪 Logout
        </button>
    </div>

</section>

<!-- LOGOUT CONFIRMATION MODAL -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel" style="font-weight: 700;">Confirm Logout</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div style="font-size: 60px; margin-bottom: 16px;">👋</div>
                <h6 style="font-weight: 600; margin-bottom: 8px;">Ready to leave?</h6>
                <p class="small text-muted" style="margin-bottom: 0;">Are you sure you want to logout from your account?</p>
            </div>
            <div class="modal-footer d-flex gap-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="flex: 1;">Cancel</button>
                <form action="{{ route('logout') }}" method="POST" style="flex: 1;">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100">Yes, Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection