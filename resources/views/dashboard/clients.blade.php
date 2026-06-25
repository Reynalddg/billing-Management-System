@extends('dashboard')
@section('content')

@php
    use Illuminate\Support\Str;
    $isArchivedRoute = Str::contains(Route::currentRouteName(), 'archived');
@endphp

<div class="container-lg">

    <!-- TITLE -->
    <section class="mt-2">
        @if ($isArchivedRoute)
            <h3 class="fw-bold"><span class="text-danger">Pull Out</span> Clients Section</h3>
        @else
            <h3 class="fw-bold">Clients Section</h3>
        @endif
        <hr>
    </section>

    <!-- SEARCH + ADD -->
    <section class="mt-5 d-flex justify-content-between align-items-center px-4">
        <form action="{{ route('clients.search') }}" method="get" class="d-flex">
            <input type="text" name="search" class="form-control me-2 border-dark"
                placeholder="Search client..." style="text-transform: capitalize;">
            <button class="btn btn-primary btn-sm">Search</button>
        </form>

        <div class="d-flex gap-2">
            @if(request()->routeIs('clients.archived'))
                <a href="{{ route('clients') }}" class="btn btn-success">View Active Clients</a>
            @else
                <a href="{{ route('clients.archived') }}" class="btn btn-danger">View Pull Out Clients</a>
            @endif

            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                Add Client
            </button>
        </div>
    </section>

    <!-- TABLE -->
    <section>
        <div style="max-height: 550px; overflow-y: auto;">
        <table class="table table-hover mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Area</th>
                    <th>Plan</th>
                    <th>Status</th>
                    <th>Date Registered</th>
                    <th>Reconnection Date</th>
                    <th>Balance</th>
                    @if ($isArchivedRoute)
                        <th>Date Archived</th>
                    @endif
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($clients as $client)
                    <tr>
                        <td>{{ ucwords($client->fullname) }}</td>
                        <td>{{ $client->contact_number }}</td>
                        <td>{{ $client->address }}</td>
                        <td>{{ $client->area->area_name ?? 'N/A' }}</td>
                        <td>{{ $client->plan->plan_name ?? 'N/A' }}</td>
                        <td>{{ $client->status }}</td>
                        <td>{{ \Carbon\Carbon::parse($client->date_registered)->format('F d, Y') }}</td>
                        <td>
                            {{ $client->reconnection_date 
                                ? \Carbon\Carbon::parse($client->reconnection_date)->format('F d, Y') 
                                : '--' 
                            }}
                        </td>
                        <td>{{ isset($client->balance) ? number_format($client->balance, 0) : '0' }}</td>
                        @if ($isArchivedRoute)
                            <td>{{ $client->date_archived }}</td>
                        @endif

                      <td>
    <div class="d-grid gap-1" style="font-size: 11px;">

        @if ($isArchivedRoute)
            <form action="{{ route('clients.restore', $client->client_id) }}" method="POST">
                @csrf
                @method('PUT')
                <button class="btn btn-success btn-sm w-100 text-nowrap"
                    style="font-size: 11px; white-space: nowrap;">
                    Reconnect
                </button>
            </form>
        @else

            <button class="btn btn-warning btn-sm w-100 text-nowrap"
                style="font-size: 13px; white-space: nowrap;"
                data-bs-toggle="modal"
                data-bs-target="#updateModal-{{ $client->client_id }}">
                Update
            </button>

            <button class="btn btn-danger btn-sm w-100 text-nowrap"
                style="font-size: 13px; white-space: nowrap;"
                data-bs-toggle="modal"
                data-bs-target="#archiveModal-{{ $client->client_id }}">
                Pull Out
            </button>

            <button class="btn btn-info btn-sm w-100 text-nowrap view-bills"
                style="font-size: 13px; white-space: nowrap;"
                data-id="{{ $client->client_id }}"
                data-bs-toggle="modal"
                data-bs-target="#billsModal">
                View Bills
            </button>

            <button class="btn btn-dark btn-sm w-100 text-nowrap"
                style="font-size: 13px; white-space: nowrap;"
                onclick="openSOAModal('{{ $client->client_id }}', '{{ addslashes($client->fullname) }}')">
                Print SOA
            </button>

        @endif

    </div>
</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No Clients Found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

        {{ $clients->links('pagination::bootstrap-5') }}
    </section>

</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="/add/clients" method="POST">
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5>Add New Client</h5>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-bold" >Full Name <span class="text-danger fw-bold" >*</span></label>
                        <input type="text" name="fullname" class="form-control border-dark" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Contact Number <span class="text-danger fw-bold" >*</span></label>
                        <input type="text" name="contact_number" class="form-control border-dark" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Port <span class="text-danger fw-bold" >*</span></label>
                        <input type="text" name="port" class="form-control border-dark">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Address <span class="text-danger fw-bold" >*</span></label>
                        <input type="text" name="address" class="form-control border-dark" required>
                    </div>

                    <!-- AREA -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Area <span class="text-danger fw-bold" >*</span></label>
                        <select name="area_id" class="form-select border-dark" required>
                            <option disabled selected>Select Area</option>
                            @foreach ($areas as $area)
                                <option value="{{ $area->area_id }}">{{ $area->area_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- PLAN -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Plan <span class="text-danger fw-bold" >*</span></label>
                        <select name="plan_id" class="form-select border-dark" required>
                            <option disabled selected>Select Plan</option>
                            @foreach ($plans as $plan)
                                <option value="{{ $plan->plan_id }}">{{ $plan->plan_name }} - {{ $plan->price}}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- DATE REGISTERED -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Date Registered <span class="text-danger fw-bold" >*</span></label>
                        <input type="date" name="date_registered" class="form-control border-dark" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Add</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                </div>

            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="billsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5>Client Bills</h5>
            </div>

            <!-- 🔥 SCROLL ONLY HERE -->
            <div class="modal-body" style="max-height: 40vh; overflow-y: auto;">

                <h6 id="clientName">Client Name: </h6>

                <table class="table table-bordered mt-2">
                    <thead>
                        <tr>
                            <th>Due Date</th>
                            <th>Payment Date</th>
                            <th>Amount</th>
                            <th>Balance</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody id="billsTable">
                        <tr>
                            <td colspan="5" class="text-center">Loading...</td>
                        </tr>
                    </tbody>
                </table>

            </div>

        </div>
    </div>
</div>


<div class="modal fade" id="soaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Generate Statement of Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="selectedClientId" value="">
                <div class="mb-3">
                    <label for="statementMonth" class="form-label">Select Billing Month</label>
                    <select id="statementMonth" class="form-select" required>
                        <option value="">Loading months...</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Client: <span id="clientNameDisplay"></span></label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="printSOA()">Generate SOA</button>
            </div>
        </div>
    </div>
</div>


@foreach ($clients as $client)
<div class="modal fade" id="updateModal-{{ $client->client_id }}" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/clients/{{ $client->client_id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header bg-warning text-white">
                    <h5>Update Client</h5>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Full Name <span class="text-danger fw-bold" >*</span></label>
                        <input type="text" name="fullname"
                            class="form-control border-dark"
                            value="{{ $client->fullname }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Contact Number <span class="text-danger fw-bold" >*</span></label>
                        <input type="text" name="contact_number"
                            class="form-control border-dark"
                            value="{{ $client->contact_number }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Port <span class="text-danger fw-bold" >*</span></label>
                        <input type="text" name="port"
                            class="form-control border-dark"
                            value="{{ $client->port }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Address <span class="text-danger fw-bold" >*</span></label>
                        <input type="text" name="address"
                            class="form-control border-dark"
                            value="{{ $client->address }}">
                    </div>

                    <!-- AREA -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Area <span class="text-danger fw-bold" >*</span></label>
                        <select name="area_id" class="form-select border-dark">
                            @foreach ($areas as $area)
                                <option value="{{ $area->area_id }}"
                                    {{ $client->area_id == $area->area_id ? 'selected' : '' }}>
                                    {{ $area->area_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- PLAN -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Plan <span class="text-danger fw-bold" >*</span></label>
                        <select name="plan_id" class="form-select border-dark">
                            @foreach ($plans as $plan)
                                <option value="{{ $plan->plan_id }}"
                                    {{ $client->plan_id == $plan->plan_id ? 'selected' : '' }}>
                                    {{ $plan->plan_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                

                    <div class="mb-3">
                        <label class="form-label fw-bold">Date Registered <span class="text-danger fw-bold" >*</span></label>
                        <input type="date" name="date_registered"
                            class="form-control border-dark"
                            value="{{ $client->date_registered }}">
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

<div class="modal fade" id="archiveModal-{{ $client->client_id }}" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/clients/{{$client->client_id}}" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-header bg-danger text-white">
                    <h5>Pullout Client</h5>
                </div>

                <div class="modal-body">
                    <h5>Are you sure you want to Pull Out this client?</h5>
                    <p class="fw-bold mt-2">{{ $client->full_name }}</p>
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

    const buttons = document.querySelectorAll('.view-bills');

    buttons.forEach(btn => {
        btn.addEventListener('click', function () {

            let clientId = this.getAttribute('data-id');

            fetch(`/clients/${clientId}/bills`)
                .then(res => res.json())
                .then(data => {

                    document.getElementById('clientName').innerText =
                        "Client Name: " + data.client;

                    let html = '';

                    if (!data.bills || data.bills.length === 0) {
                        html = `<tr><td colspan="5" class="text-center">No Bills Found</td></tr>`;
                    } else {

                        data.bills.forEach(bill => {

                            html += `
                                <tr>
                                    <td>${formatDate(bill.due_date)}</td>
                                    <td>${formatDate(bill.payment_date)}</td>

                                    <td>${bill.paid_amount}</td>
                                    <td>${bill.balance}</td>

                                    <td style="color:${bill.balance > 0 ? 'red' : 'green'}">
                                        ${bill.status}
                                    </td>
                                </tr>
                            `;
                        });
                    }

                    document.getElementById('billsTable').innerHTML = html;
                })
                .catch(err => {
                    console.log(err);
                    document.getElementById('billsTable').innerHTML =
                        `<tr><td colspan="5" class="text-danger text-center">Error Loading Data</td></tr>`;
                });
        });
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

let currentClientId = null;

async function openSOAModal(clientId, clientName) {
    currentClientId = clientId;
    document.getElementById('selectedClientId').value = clientId;
    document.getElementById('clientNameDisplay').innerText = clientName;
    
    const monthSelect = document.getElementById('statementMonth');
    monthSelect.innerHTML = '<option value="">Loading months...</option>';
    monthSelect.disabled = true;
    
    try {
        const response = await fetch(`/clients/${clientId}/available-months`);
        const data = await response.json();
        
        monthSelect.innerHTML = '';
        
        if (data.months && Object.keys(data.months).length > 0) {
            for (const [value, label] of Object.entries(data.months)) {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = label;
                monthSelect.appendChild(option);
            }
            monthSelect.disabled = false;
        } else {
            monthSelect.innerHTML = '<option value="">No months available</option>';
            monthSelect.disabled = true;
        }
    } catch (error) {
        console.error('Error loading months:', error);
        monthSelect.innerHTML = '<option value="">Error loading months</option>';
        monthSelect.disabled = true;
    }
    
    // Show the modal
    const modal = new bootstrap.Modal(document.getElementById('soaModal'));
    modal.show();
}

function printSOA() {
    const clientId = document.getElementById('selectedClientId').value;
    const monthYear = document.getElementById('statementMonth').value;
    
    if (!clientId) {
        alert('Invalid client');
        return;
    }
    
    if (!monthYear) {
        alert('Please select a billing month');
        return;
    }
    
    const [year, month] = monthYear.split('-');
    
    // Create a form to submit the request
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/clients/${clientId}/generate-soa`;
    form.target = '_blank';
    
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    form.appendChild(csrfToken);
    
    const monthInput = document.createElement('input');
    monthInput.type = 'hidden';
    monthInput.name = 'month';
    monthInput.value = month;
    form.appendChild(monthInput);
    
    const yearInput = document.createElement('input');
    yearInput.type = 'hidden';
    yearInput.name = 'year';
    yearInput.value = year;
    form.appendChild(yearInput);
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
    
    // Close the modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('soaModal'));
    modal.hide();
}
</script>

@endsection