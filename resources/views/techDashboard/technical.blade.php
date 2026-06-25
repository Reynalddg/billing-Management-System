@extends('layouts.app')

@section('content')

<style>
/* DARK THEME */
body {
    background: #0f0f0f;
    color: #fff;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}

/* HEADER */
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

/* ALERT SUCCESS */
.alert-success {
    background: linear-gradient(135deg, rgba(0, 200, 83, 0.15) 0%, rgba(0, 168, 68, 0.15) 100%);
    border: 1px solid rgba(0, 200, 83, 0.3);
    color: #00c853;
    border-radius: 12px;
    font-weight: 600;
    font-size: 13px;
    backdrop-filter: blur(10px);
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

/* CARD DESIGN */
.card {
    background: linear-gradient(135deg, #1a1a1a 0%, #141414 100%);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 20px;
    color: #fff;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.03), transparent);
    transition: left 0.5s;
}

.card:hover::before {
    left: 100%;
}

.card:hover {
    transform: translateY(-2px);
    border-color: rgba(0, 200, 83, 0.3);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(0, 200, 83, 0.1);
}

/* TEXT */
.small {
    color: #bdbdbd !important;
    font-size: 12px;
}

.address {
    color: #e0e0e0;
    font-size: 13px;
    line-height: 1.5;
}

/* NAME */
.client-name {
    font-size: 17px;
    color: #ffffff;
    font-weight: 700;
    letter-spacing: -0.2px;
    margin-bottom: 8px;
}

/* STATUS BADGES */
.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.3px;
}

.status-pending {
    background: rgba(255, 193, 7, 0.15);
    color: #ffc107;
    border: 1px solid rgba(255, 193, 7, 0.3);
}

.status-done {
    background: rgba(0, 200, 83, 0.15);
    color: #00c853;
    border: 1px solid rgba(0, 200, 83, 0.3);
}

.pending-dot {
    width: 8px;
    height: 8px;
    background: #ffc107;
    border-radius: 50%;
    display: inline-block;
    margin-right: 8px;
    box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.7);
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.7);
    }
    70% {
        box-shadow: 0 0 0 6px rgba(255, 193, 7, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(255, 193, 7, 0);
    }
}

/* BUTTON */
.btn-success {
    background: linear-gradient(135deg, #00c853 0%, #00a844 100%);
    border: none;
    font-weight: 700;
    font-size: 14px;
    padding: 12px;
    border-radius: 12px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-success::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.btn-success:hover::before {
    width: 300px;
    height: 300px;
}

.btn-success:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(0, 200, 83, 0.4);
    background: linear-gradient(135deg, #00d855 0%, #00b44a 100%);
}

.btn-success:active {
    transform: translateY(0);
}

/* BUTTON DISABLED STATE */
.btn-success:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

/* ICON STYLES */
.icon-text {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* EMPTY STATE */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: linear-gradient(135deg, #1a1a1a 0%, #141414 100%);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.empty-icon {
    font-size: 48px;
    margin-bottom: 16px;
    opacity: 0.5;
}

.empty-text {
    color: #888;
    font-size: 14px;
    font-weight: 500;
}

/* DIVIDER */
.custom-hr {
    border: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
    margin: 12px 0;
}

/* CONTACT INFO */
.contact-info {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 16px;
}

.contact-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #bdbdbd;
}

/* TECHNICAL BADGE SPECIAL */
.technical-badge {
    background: rgba(33, 150, 243, 0.15);
    border: 1px solid rgba(33, 150, 243, 0.3);
    color: #2196f3;
}

.technical-dot {
    background: #2196f3;
    box-shadow: 0 0 0 0 rgba(33, 150, 243, 0.7);
}

/* ANIMATIONS */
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

.card {
    animation: fadeInUp 0.5s ease-out;
    animation-fill-mode: both;
}

.card:nth-child(1) { animation-delay: 0.05s; }
.card:nth-child(2) { animation-delay: 0.1s; }
.card:nth-child(3) { animation-delay: 0.15s; }
.card:nth-child(4) { animation-delay: 0.2s; }
.card:nth-child(5) { animation-delay: 0.25s; }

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
    .contact-info {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    
    .card-body {
        padding: 1.25rem !important;
    }
    
    .page-title {
        font-size: 16px;
    }
}
</style>

<section class="mt-3 px-3">
    <div class="d-flex justify-content-between align-items-center">
        <h6 class="fw-bold page-title mb-0">🔧 Technical Section</h6>
        <span class="badge" style="background: rgba(255,255,255,0.1); color: #fff; font-size: 11px;">
            {{ $concerns->count() }} {{ Str::plural('Technical', $concerns->count()) }}
        </span>
    </div>
    <hr class="custom-hr">
</section>

<section class="px-3 pb-4">

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success text-center mb-3" role="alert">
            <span style="margin-right: 8px;">✓</span> {{ session('success') }}
        </div>
    @endif

@forelse ($concerns as $con)

<div class="card mb-3 shadow-sm">
    <div class="card-body p-4">

        <!-- STATUS -->
        <div class="mb-3">
            @if($con->status == 'Pending')
                <div class="status-badge status-pending">
                    <span class="pending-dot"></span>
                    Pending Technical Support
                </div>
            @else
                <div class="status-badge status-done">
                    <span style="color:#00c853; margin-right: 6px;">✓</span>
                    Resolved Today
                </div>
            @endif
        </div>

        <!-- NAME -->
        <div class="client-name">
            👤 {{ ucwords($con->client->fullname) }}
        </div>

        <!-- ADDRESS & CONTACT -->
        <div class="contact-info">
            <div class="contact-item">
                📍 {{ $con->client->address }}
            </div>
            <div class="contact-item">
                📞 {{ $con->client->contact_number ?? 'N/A' }}
            </div>
        </div>

        <!-- CONCERN DESCRIPTION (if available) -->
        @if(!empty($con->concerns))
        <div class="mb-3" style="background: rgba(255,255,255,0.03); padding: 10px; border-radius: 10px; border-left: 3px solid #ffc107;">
            <div class="small" style="color: #ffc107; margin-bottom: 4px;">⚠️ Concern:</div>
            <div class="small" style="color: #bdbdbd;">{{ $con->concerns }}</div>
        </div>
        @endif

        <!-- BUTTON -->
        @if($con->status == 'Pending')
        <div class="d-grid mt-3">
            <form method="POST" action="{{ route('concern.done', $con->user_id) }}">
                @csrf
                @method('PUT')

                <button class="btn btn-success w-100"
                        onclick="this.disabled=true; this.innerHTML='✓ Processing...'; this.form.submit();">
                    ✓ Mark as Resolved
                </button>
            </form>
        </div>
        @endif

    </div>
</div>

@empty
    <div class="empty-state">
        <div class="empty-icon">🔧</div>
        <div class="empty-text">No technical concerns reported today</div>
        <small class="text-muted" style="font-size: 12px;">All systems are running smoothly</small>
    </div>
@endforelse

</section>

@endsection