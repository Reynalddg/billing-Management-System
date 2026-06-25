    @extends('dashboard')
    @section('content')

    <style>
/* ========== WHITE & GOLD THEME - FRESH & ELEGANT ========== */
:root {
    --gold: #C9A03D;
    --gold-soft: #D4AF6A;
    --gold-light: #F5E6C8;
    --gold-glow: rgba(201, 160, 61, 0.12);
    --white-bg: #FFFFFF;
    --white-card: #FFFFFF;
    --white-surface: #F8F9FC;
    --gray-light: #F0F2F5;
    --gray-border: #E8ECF0;
    --text-dark: #1A1A2E;
    --text-muted: #6C6F78;
    --text-soft: #4A4D59;
}

/* Main Container */
.container-lg {
    background: var(--white-bg);
    border-radius: 28px;
    padding: 24px 28px !important;
    margin: 20px auto;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
}

/* Section Header */
section.mt-2 h3 {
    color: var(--text-dark);
    font-weight: 700;
    font-size: 1.75rem;
    letter-spacing: -0.3px;
    position: relative;
    display: inline-block;
    margin-bottom: 8px;
}

section.mt-2 h3 .text-danger {
    color: var(--gold) !important;
    font-weight: 700;
}

section.mt-2 h3::after {
    content: '';
    position: absolute;
    bottom: -12px;
    left: 0;
    width: 65px;
    height: 3px;
    background: linear-gradient(90deg, var(--gold), var(--gold-light));
    border-radius: 4px;
}

#hr {
    display: none;
}

/* Search Section - White & Gold */
#searchContainer {
    background: var(--white-surface);
    border-radius: 60px;
    padding: 4px 4px 4px 20px;
    border: 1px solid var(--gray-border);
    transition: all 0.3s ease;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
}

#searchContainer:focus-within {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px var(--gold-glow);
}

#searchIcon {
    color: var(--gold);
    font-size: 0.95rem;
}

#searchInput {
    background: transparent;
    border: none;
    color: var(--text-dark);
    font-size: 0.9rem;
    min-width: 220px;
}

#searchInput:focus {
    box-shadow: none;
    background: transparent;
    color: var(--text-dark);
}

#searchInput::placeholder {
    color: var(--text-muted);
    font-weight: 400;
}

#searchButton {
    background: linear-gradient(145deg, var(--gold), #B8922E);
    color: white;
    font-weight: 600;
    border: none;
    border-radius: 50px;
    padding: 7px 26px;
    font-size: 0.85rem;
    transition: all 0.25s ease;
}

#searchButton:hover {
    background: linear-gradient(145deg, #B8922E, #9E7D28);
    transform: scale(0.98);
    box-shadow: 0 2px 8px rgba(201, 160, 61, 0.25);
}

/* Action Buttons */
.d-flex.gap-2 .btn {
    border-radius: 12px;
    padding: 8px 22px;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.25s ease;
}

.btn-primary {
    background: linear-gradient(145deg, var(--gold), #B8922E);
    color: white;
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(145deg, #B8922E, #9E7D28);
    transform: translateY(-1px);
    color: white;
    box-shadow: 0 4px 12px rgba(201, 160, 61, 0.3);
}

.btn-success {
    background: #F0F7EE;
    color: #2E7D32;
    border: 1px solid #D4E8D3;
}

.btn-success:hover {
    background: #E8F3E6;
    color: #1B5E20;
    border-color: #81C784;
}

.btn-secondary {
    background: var(--white-surface);
    color: var(--text-dark);
    border: 1px solid var(--gray-border);
}

.btn-secondary:hover {
    background: var(--gray-light);
    border-color: var(--gold);
    color: var(--gold);
}

/* Elegant Table Design - Clean White */
.table {
    background: transparent;
    border-collapse: separate;
    border-spacing: 0 10px;
    margin-top: 20px !important;
}

.table thead th {
    background: transparent;
    color: var(--text-muted);
    font-weight: 600;
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 16px 16px;
    border: none;
    border-bottom: 1px solid var(--gray-border);
}

.table tbody tr {
    background: var(--white-card);
    border-radius: 20px;
    transition: all 0.25s ease;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
}

.table tbody tr:hover {
    background: var(--white-surface);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px -12px rgba(0, 0, 0, 0.12);
}

.table tbody td {
    color: var(--text-dark);
    font-weight: 500;
    padding: 16px;
    border: none;
    font-size: 0.9rem;
    border-bottom: 1px solid var(--gray-border);
}

/* Table Action Buttons */
.table tbody .btn-sm {
    padding: 6px 14px;
    font-size: 0.73rem;
    font-weight: 500;
    border-radius: 10px;
    margin: 0 3px;
    transition: all 0.2s;
}

.btn-warning {
    background: rgba(201, 160, 61, 0.1);
    color: var(--gold);
    border: 1px solid rgba(201, 160, 61, 0.2);
}

.btn-warning:hover {
    background: rgba(201, 160, 61, 0.18);
    color: #B07E1A;
    border-color: var(--gold);
}

.btn-danger {
    background: rgba(220, 53, 69, 0.08);
    color: #DC3545;
    border: 1px solid rgba(220, 53, 69, 0.15);
}

.btn-danger:hover {
    background: rgba(220, 53, 69, 0.13);
    color: #B02A37;
}

/* Pagination */
.pagination {
    margin-top: 28px;
    gap: 6px;
}

.pagination .page-item .page-link {
    background: var(--white-card);
    border: 1px solid var(--gray-border);
    color: var(--text-muted);
    border-radius: 12px;
    padding: 8px 14px;
    font-weight: 500;
    transition: 0.2s;
}

.pagination .page-item.active .page-link {
    background: linear-gradient(145deg, var(--gold), #B8922E);
    border-color: transparent;
    color: white;
    font-weight: 600;
}

.pagination .page-item .page-link:hover {
    background: var(--gray-light);
    border-color: var(--gold);
    color: var(--gold);
}

/* ========== MODAL - WHITE & GOLD LUXURY ========== */
.modal-content {
    background: var(--white-card);
    border: 1px solid var(--gray-border);
    border-radius: 28px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.2);
    overflow: hidden;
}

.modal-header {
    background: linear-gradient(135deg, #FFFFFF, #FAFBFD);
    border-bottom: 1px solid var(--gray-border);
    padding: 20px 26px;
}

.modal-header .modal-title {
    color: var(--text-dark);
    font-weight: 700;
    font-size: 1.25rem;
}

.modal-header .btn-close {
    opacity: 0.5;
    transition: 0.2s;
}

.modal-header .btn-close:hover {
    opacity: 0.8;
}

.modal-body {
    background: var(--white-card);
    padding: 26px;
}

.modal-body .form-label {
    color: var(--text-soft);
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 8px;
}

.modal-body .form-control {
    background: var(--white-surface);
    border: 1px solid var(--gray-border);
    color: var(--text-dark);
    border-radius: 14px;
    padding: 12px 16px;
    font-size: 0.9rem;
    transition: 0.2s;
}

.modal-body .form-control:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px var(--gold-glow);
    background: var(--white-card);
    color: var(--text-dark);
}

.modal-footer {
    background: var(--white-card);
    border-top: 1px solid var(--gray-border);
    padding: 18px 26px;
}

.modal-footer .btn {
    border-radius: 40px;
    padding: 8px 26px;
    font-weight: 600;
}

/* Clients Modal Specific */
#clientsModal .modal-body {
    background: var(--white-card);
}

#clientsModal #areaName {
    color: var(--gold);
    font-weight: 600;
    margin-bottom: 18px;
    font-size: 1rem;
}

#clientsModal .table {
    background: transparent;
}

#clientsModal .table thead th {
    background: var(--white-surface);
    color: var(--text-soft);
    font-size: 0.7rem;
    border-bottom: 1px solid var(--gray-border);
}

/* Loading & Empty States */
.text-muted {
    color: var(--text-muted) !important;
}

/* Responsive */
@media (max-width: 768px) {
    .container-lg {
        padding: 16px !important;
    }
    
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 16px;
    }
    
    #searchContainer {
        width: 100%;
    }
    
    #searchInput {
        width: 100%;
    }
    
    .table tbody td {
        font-size: 0.8rem;
        padding: 12px;
    }
    
    .modal-footer .btn {
        padding: 6px 18px;
    }
}

/* Scrollbar */
::-webkit-scrollbar {
    width: 5px;
}

::-webkit-scrollbar-track {
    background: var(--gray-light);
}

::-webkit-scrollbar-thumb {
    background: var(--gold);
    border-radius: 10px;
}
</style>

    @php
        use Illuminate\Support\Str;
        $isArchivedRoute = Str::contains(Route::currentRouteName(), 'archived');
    @endphp

    <div class="container-lg">

        <!-- TITLE -->
        <section class="mt-2">
            @if ($isArchivedRoute)
                <h3 class="fw-bold"><span class="text-danger">Archived</span> Bills Section</h3>
            @else
                <h3 class="fw-bold">Billing Section</h3>
            @endif
            <hr>
        </section>

        <!-- SEARCH + ADD -->
        <section class="mt-5 d-flex justify-content-between align-items-center px-4">

            <form action="{{ route('bills.search') }}" method="get" class="d-flex">
                <input type="text" name="search" class="form-control me-2 border-dark"
                    placeholder="Search client..." style="text-transform: capitalize;">
                <button class="btn btn-primary btn-sm">Search</button>
            </form>

            <div class="d-flex gap-2">
            @if(request()->routeIs('bills.archived'))
                <a href="{{ route('bills') }}" class="btn btn-success">View Active Bills</a>
            @else
                <a href="{{ route('bills.archived') }}" class="btn btn-danger">View Archived Clients</a>
            @endif

            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                Add Bill
            </button>
        </div>

        </section>

        <!-- TABLE -->
        <section>
            <table class="table table-hover mt-3">
                <thead class="table-dark">
                    <tr>
                        <th class="fw-bold">Client</th>
                        <th class="fw-bold">Payment Date  </th>
                        <th class="fw-bold">Due Date </th>
                        <th class="fw-bold">Amount </th>
                        <th class="fw-bold">Method </th>
                        <th class="fw-bold">Reference Number </th>
                        <th class="fw-bold">Status </th>

                        @if ($isArchivedRoute)
                            <th>Date Archived</th>
                        @endif

                        <th class="fw-bold">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($bills as $bill)
                        <tr>
                            <td>{{ $bill->client->fullname ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($bill->payment_date)->format('F d, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($bill->billing_date)->format('F Y') }}</td>
                            <td>{{ $bill->amount }}</td>
                            <td>{{ $bill->payment_method }}</td>
                            <td>{{ $bill->reference_number ?? '--' }}</td>
                            <td>{{ $bill->status }}</td>

                            @if ($isArchivedRoute)
                                <td>{{ $bill->date_archived }}</td>
                            @endif

                            <td>
                                @if ($isArchivedRoute)
                                    <form action="{{ route('bills.restore', $bill->bill_id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-success btn-sm">Restore</button>
                                    </form>
                                @else
                                    <button class="btn btn-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#updateModal-{{ $bill->bill_id }}">
                                        Update
                                    </button>

                                    <button class="btn btn-danger btn-sm mt-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#archiveModal-{{ $bill->bill_id }}">
                                        Archive
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No Bills Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $bills->links('pagination::bootstrap-5') }}
        </section>

       

    </div>

    <!-- ADD MODAL -->
    <div class="modal fade" id="addModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <form action="/add/bills" method="POST">
                    @csrf

                    <div class="modal-header bg-primary text-white">
                        <h5>Add Bill</h5>
                    </div>

                    <div class="modal-body">

                        <!-- CLIENT -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Client <span class="text-danger fw-bold" >*</span></label>
                            <select name="client_id" class="form-select border-dark" id="clientSelect">
                                <option selected disabled>Select Client</option>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->client_id }}">
                                        {{ $client->fullname }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Payment Date <span class="text-danger fw-bold" >*</span></label>
                            
                            <input type="date" name="payment_date"
                                class="form-control border-dark"
                                value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Date of Due <span class="text-danger fw-bold" >*</span></label>
                            <select name="billing_date" class="form-select border-dark" id="billSelect" disabled>
                                <option selected disabled>-- Select Client First --</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Advance Payment (Months)</label>

                            <select name="advance_months" class="form-select border-dark">
                                <option value="">-- Select Months --</option>
                                @for ($i = 2; $i <= 12; $i++)
                                    <option value="{{ $i }}">{{ $i }} Months</option>
                                @endfor
                            </select>
                                <small class="text-danger"> Only Select if this is an Advance Payment </small>

                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Amount <span class="text-danger fw-bold" >*</span></label>
                            <input type="number" name="amount" class="form-control border-dark">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Payment Method <span class="text-danger fw-bold" >*</span></label>
                            <select name="payment_method" class="form-select border-dark">
                                <option value="" selected disabled> Select Payment Method</option>
                                <option>Cash</option>
                                <option>GCash</option>
                                <option>Bank</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Reference Number</label>
                            <input type="text" name="reference_number" class="form-control border-dark">
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="submit" name="type" value="advance" class="btn btn-success">
                            Advance Payment
                        </button>
                        <button class="btn btn-primary">Add</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                    </div>

                </form>

            </div>
        </div>
    </div>


    @foreach ($bills as $bill)
    <div class="modal fade" id="updateModal-{{ $bill->bill_id }}" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <form action="/bills/{{ $bill->bill_id }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="modal-header bg-warning text-dark fw-bold">
                        <h5>Update Bill</h5>
                    </div>

                    <div class="modal-body">

                        <!-- CLIENT -->
                        <div class="mb-3">
                            <label  class="form-label fw-bold">Client <span class="text-danger fw-bold" >*</span></label>
                            <select name="client_id" class="form-select border-dark">
                                @foreach ($clients as $client)
                                    <option value="{{ $client->client_id }}"
                                        {{ $bill->client_id == $client->client_id ? 'selected' : '' }}>
                                        {{ $client->fullname }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label  class="form-label fw-bold">Billing Date <span class="text-danger fw-bold" >*</span></label>
                            <input type="date" name="billing_date"
                                class="form-control border-dark"
                                value="{{ $bill->payment_date }}">
                        </div>

                        <div class="mb-3">
                            <label  class="form-label fw-bold">Due Date <span class="text-danger fw-bold" >*</span></label>
                            <input type="date" name="due_date"
                                class="form-control border-dark"
                                value="{{ $bill->due_date }}">
                        </div>

                        <div class="mb-3">
                            <label  class="form-label fw-bold">Amount <span class="text-danger fw-bold" >*</span></label>
                            <input type="number" name="amount"
                                class="form-control border-dark"
                                value="{{ $bill->amount }}">
                        </div>

                          <div class="mb-3">
                        <label  class="form-label fw-bold">Payment Method <span class="text-danger fw-bold" >*</span></label>
                        <select name="payment_method" class="form-select border-dark">
                            <option {{ $bill->payment_method=='Cash'?'selected':'' }}>Cash</option>
                            <option {{ $bill->payment_method=='GCash'?'selected':'' }}>GCash</option>
                            <option {{ $bill->payment_method=='Bank'?'selected':'' }}>Bank</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label  class="form-label fw-bold">Reference Number</label>
                        <input type="text" name="reference_number"
                            class="form-control border-dark"
                            value="{{ $bill->reference_number }}">
                    </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-warning">Update</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                    </div>

                </form>

            </div>
        </div>
    </div>


    <div class="modal fade" id="archiveModal-{{ $bill->bill_id }}" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <form action="/bills/{{ $bill->bill_id }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="modal-header bg-danger text-white">
                        <h5>Archive Bill</h5>
                    </div>

                    <div class="modal-body">
                        <h5>Are you sure you want to archive this bill?</h5>

                        <p class="fw-bold mt-2">
                            Client: {{ $bill->client->fullname ?? 'N/A' }}
                        </p>

                        <p>
                            Amount: {{ $bill->amount }}
                        </p>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-warning">Archive</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
    @endforeach

<script>

document.addEventListener('DOMContentLoaded', function () {

    const clientSelect = document.getElementById('clientSelect');
    const billSelect = document.getElementById('billSelect');

    if (!clientSelect || !billSelect) return;

    // PHP → JS data
    const months = @json($months);

    clientSelect.addEventListener('change', function () {

        let clientId = this.value;

        billSelect.innerHTML = '<option disabled selected>-- Select Due Date --</option>';

        let clientMonths = months[clientId] || [];

        if (clientMonths.length === 0) {
            billSelect.innerHTML = '<option disabled>No Due Dates Available</option>';
            billSelect.disabled = true;
            return;
        }

        clientMonths.forEach(item => {
            let option = document.createElement('option');
            option.value = item.date;
            option.textContent = item.label;
            billSelect.appendChild(option);
        });

        billSelect.disabled = false;
    });

});

function formatDate(dateStr) {
    if (!dateStr) return '--';

    const date = new Date(dateStr);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

function formatMonthYear(dateStr) {
    if (!dateStr) return '--';

    const date = new Date(dateStr);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long'
    });
}
</script>

    @endsection