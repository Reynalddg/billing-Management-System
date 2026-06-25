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
            <h3 class="fw-bold"><span class="text-danger">Archived</span> Payments Section</h3>
        @else
            <h3 class="fw-bold">Payments Section</h3>
        @endif
        <hr>
    </section>

    <!-- SEARCH + ADD -->
    <section class="mt-5 d-flex justify-content-between align-items-center px-4">

        <form action="{{ route('payments.search') }}" method="get" class="d-flex">
            <input type="text" name="search" class="form-control me-2 border-dark"
                placeholder="Search client..." style="text-transform: capitalize;">
            <button class="btn btn-primary btn-sm">Search</button>
        </form>

        <div class="d-flex gap-2">
            @if(request()->routeIs('payments.archived'))
                <a href="{{ route('payments') }}" class="btn btn-success">View Active Payments</a>
            @else
                <a href="{{ route('payments.archived') }}" class="btn btn-danger">View Archived Payments</a>
            @endif

            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                Add Payment
            </button>
        </div>

    </section>

    <!-- TABLE -->
    <section>
        <table class="table table-hover mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Client</th>
                    <th>Payment Date</th>
                    <th>Amount Paid</th>
                    <th>Method</th>
                    <th>Reference</th>
                    <th>Due Date</th>
                    <th>User Name</th>

                    @if ($isArchivedRoute)
                        <th>Date Archived</th>
                    @endif

                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td>{{ $payment->client->fullname ?? '--' }}</td>
                        <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('F d, Y') ?? 'N/A' }}</td>
                        <td>{{ $payment->bill->amount ?? '--' }}</td>
                        <td>{{ $payment->payment_method }}</td>
                        <td>{{ $payment->reference_number ?? '--' }}</td>
                        <td>{{ \Carbon\Carbon::parse($payment->bill->billing_date)->format('F d, Y') ?? 'N/A' }}</td>

                        <td>
                            {{
                                $payment->user
                                ? $payment->user->first_name . ' ' .
                                $payment->user->middle_name . ' ' .
                                $payment->user->last_name
                                : 'N/A'
                            }}
                        </td>

                        @if ($isArchivedRoute)
                            <td>{{ $payment->date_archived }}</td>
                        @endif

                        <td>
                            @if ($isArchivedRoute)
                                <form action="{{ route('payments.restore', $payment->payment_id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-success btn-sm">Restore</button>
                                </form>
                            @else
                                <button class="btn btn-warning btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#updateModal-{{ $payment->payment_id }}">
                                    Update
                                </button>

                                <button class="btn btn-danger btn-sm mt-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#archiveModal-{{ $payment->payment_id }}">
                                    Archive
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No Payments Found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $payments->links('pagination::bootstrap-5') }}
    </section>
    

</div>

<!-- ================= ADD MODAL ================= -->
<div class="modal fade" id="addModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/add/payments" method="POST">
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5>Add Payment</h5>
                </div>

                <div class="modal-body">

                    <!-- CLIENT -->
                    <div class="mb-3">
                        <label>Client</label>
                        <select name="client_id" class="form-select border-dark" id="clientSelect">
                            
                            @foreach ($clients as $client)
                                <option value="{{ $client->client_id }}">
                                    {{ $client->fullname }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- BILL -->
                    <div class="mb-3">
                        <label>Bill</label>
                        <select name="bill_id" class="form-select border-dark" id="billSelect">
                            <option disabled selected>Select Bill</option>
                        </select>
                    </div>

                    

                    <div class="mb-3">
                        <label>Payment Method</label>
                        <select name="payment_method" class="form-select border-dark">
                            <option value="" selected disabled> Select Payment Method</option>
                            <option>Cash</option>
                            <option>GCash</option>
                            <option>Bank</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Reference Number</label>
                        <input type="text" name="reference_number" class="form-control border-dark">
                    </div>

                    <div class="mb-3">
                        <label>Payment Date</label>
                        <input type="date" name="payment_date"
                            class="form-control border-dark"
                            value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                </div>

            </form>

        </div>
    </div>
</div>


@foreach ($payments as $payment)

<div class="modal fade" id="updateModal-{{ $payment->payment_id }}" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/payments/{{ $payment->payment_id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header bg-warning text-white">
                    <h5>Update Payment</h5>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Amount Paid</label>
                        <input type="number" name="amount_paid"
                            class="form-control border-dark"
                            value="{{ $payment->amount_paid }}">
                    </div>

                    <div class="mb-3">
                        <label>Payment Method</label>
                        <select name="payment_method" class="form-select border-dark">
                            <option {{ $payment->payment_method=='Cash'?'selected':'' }}>Cash</option>
                            <option {{ $payment->payment_method=='GCash'?'selected':'' }}>GCash</option>
                            <option {{ $payment->payment_method=='Bank'?'selected':'' }}>Bank</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Reference Number</label>
                        <input type="text" name="reference_number"
                            class="form-control border-dark"
                            value="{{ $payment->reference_number }}">
                    </div>

                    <div class="mb-3">
                        <label>Payment Date</label>
                        <input type="date" name="payment_date"
                            class="form-control border-dark"
                            value="{{ $payment->payment_date }}">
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

<!-- ARCHIVE -->
<div class="modal fade" id="archiveModal-{{ $payment->payment_id }}" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/payments/{{ $payment->payment_id }}" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-header bg-danger text-white">
                    <h5>Archive Payment</h5>
                </div>

                <div class="modal-body">
                    <h5>Are you sure you want to archive this payment?</h5>

                    <p class="fw-bold mt-2">
                        Client: {{ $payment->client->fullname ?? 'N/A' }}
                    </p>

                    <p>
                        Amount: {{ $payment->amount_paid }}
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

    let clientSelect = document.getElementById('clientSelect');
    let billSelect = document.getElementById('billSelect');

    if (!clientSelect || !billSelect) return;

    function formatDate(dateString) {
    const date = new Date(dateString);

    return date.toLocaleString('en-US', {
        month: 'long',
        year: 'numeric'
    });
}

    clientSelect.addEventListener('change', function () {

        let clientId = this.value;

        billSelect.innerHTML = '<option disabled selected>Loading...</option>';

        fetch(`/get-bills/${clientId}`)
            .then(res => res.json())
            .then(data => {

                billSelect.innerHTML = '<option disabled selected>Select Bill</option>';

                if (!data.length) {
                    billSelect.innerHTML = '<option disabled>No unpaid bills</option>';
                    return;
                }

                data.forEach(bill => {
                    billSelect.innerHTML += `
                        <option value="${bill.bill_id}">
                            ${formatDate(bill.billing_date)} 
                        </option>
                    `;
                });
            })
            .catch(err => {
                console.log(err);
                billSelect.innerHTML = '<option disabled>Error loading bills</option>';
            });

    });

});
</script>

@endsection