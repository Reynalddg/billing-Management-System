@extends('dashboard')
@section('content')

@php
    use Illuminate\Support\Str;
    $isArchivedRoute = Str::contains(Route::currentRouteName(), 'archived');
@endphp

<div class="container-lg">

    <section class="mt-2">
        @if ($isArchivedRoute)
            <h3 class="fw-bold"> Installed Section</h3>
        @else
            <h3 class="fw-bold">Installation Section</h3>
        @endif
        <hr>
    </section>

    <section class="mt-5 d-flex justify-content-between align-items-center px-4">

        <form action="{{ route('installations.search') }}" method="get" class="d-flex">
            <input type="text" name="search" class="form-control me-2 border-dark"
                placeholder="Search Installation..." style="text-transform: capitalize;">
            <button class="btn btn-primary btn-sm">Search</button>
        </form>

       <div class="d-flex justify-content-end gap-2">

    @if(request()->routeIs('installations.archived'))
        <a href="{{ route('installations') }}" class="btn btn-warning">
            View Installation
        </a>
    @else
        <a href="{{ route('installations.archived') }}" class="btn btn-success">
            View Installed
        </a>
    @endif

    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        Add Installation
    </button>

</div>

    </section>

    <section>
        <table class="table table-hover mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Client</th>
                    <th>Address</th>
                    <th>Technician</th>
                   
                    <th>Insllation Date</th>
                        <th>Date Installed</th>

                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($installations as $inst)
                    <tr>
                        <td> {{ ucwords($inst->client->fullname ?? 'N/A') }} </td>
                        <td>{{ $inst->client->address ?? 'N/A' }}</td>
                        <td>{{ ucwords($inst->technician->first_name ) }} {{ ucwords($inst->technician->middle_name ) }} {{ ucwords($inst->technician->last_name ) }}</td>
                        <td>{{ \Carbon\Carbon::parse($inst->installation_date)->format('F d, Y') }}</td>

                        <td>
                            {{ $inst->date_installed 
                                ? \Carbon\Carbon::parse($inst->date_installed)->format('F d, Y h:i A') 
                                : 'N/A' 
                            }}
                        </td>
                
                        <td>{{ ucfirst($inst->status) }}</td>

                        <td>
                                <button class="btn btn-warning btn-sm mt-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#updateModal-{{ $inst->installation_id }}">
                                    Update
                                </button>

                                <button class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#archiveModal-{{ $inst->installation_id }}">
                                    Archive
                                </button>
                            
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No Installations Found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>


</div>


<div class="modal fade" id="addModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/add/installations" method="POST">
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5>Add Install</h5>
                </div>

                <div class="modal-body">

                    <!-- CLIENT -->
                    <div class="mb-3">
                        <label>Client</label>
                            <select name="client_id" id="clientSelect" class="form-select border-dark">
                                <option value="" selected disabled>Select Client</option>

                                @foreach ($clients as $client)
                                    <option value="{{ $client->client_id }}" 
                                        data-address="{{ $client->address }}">
                                        {{ $client->fullname }}
                                    </option>
                                @endforeach
                            </select>
                    </div>

                    <div class="mb-3">
                        <label>Address</label>
                            <input type="text" id="addressField" name="address" class="form-control border-dark" readonly placeholder="Select client first">                    
                    </div>

                    <div class="mb-3">
                        <label>Installation Date</label>
                        <input type="date" name="installation_date"  value="{{ now()->format('Y-m-d') }}" class="form-control border-dark">
                    </div>

                    <div class="mb-3">
                        <label>Technician</label>
                        <select name="user_id" class="form-select border-dark">
                            @foreach ($technicians as $tech)
                                <option value="" selected disabled> Select Technician</option>
                                <option value="{{ $tech->user_id }}">
                                    {{ $tech->first_name }} {{ $tech->middle_name }} {{ $tech->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select border-dark">
                            <option>Pending</option>
                            <option>Installed</option>
                        </select>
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



@foreach ($installations as $install)

<div class="modal fade" id="updateModal-{{ $install->installation_id }}" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/installations/{{ $install->installation_id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header bg-warning text-white">
                    <h5>Update Install</h5>
                </div>

                <div class="modal-body">

                     <div class="mb-3">
                        <label>Client</label>
                        <select name="client_id" class="form-select border-dark">
                            @foreach ($clients as $client)
                                <option value="{{ $client->client_id }}">
                                    {{ $client->fullname }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Address</label>
                            <input type="text" id="addressField" value=" {{ $install->address }}" name="address" class="form-control border-dark" readonly placeholder="Select client first">                    
                    </div>

                    <div class="mb-3">
                        <label>Installation Date</label>
                        <input type="date" name="installation_date"
                            class="form-control border-dark"
                            value="{{ $install->installation_date }}">
                    </div>

                    <div class="mb-3">
                        <label>Client</label>
                        <select name="technician_id" class="form-select border-dark">
                            @foreach ($technicians as $tech)
                                <option value="{{ $tech->technician_id }}">
                                    {{ $tech->first_name }} {{ $tech->middle_name }} {{ $tech->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                   <div class="mb-3">
                        <label>Date Installed</label>
                        <input type="datetime-local" name="date_installed"
                            value="{{ $install->date_installed 
                                ? \Carbon\Carbon::parse($install->date_installed)->format('Y-m-d\TH:i') 
                                : '' }}"
                            class="form-control border-dark">
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select border-dark">
                            <option value="Pending" {{ $install->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Install" {{ $install->status == 'Install' ? 'selected' : '' }}>Install</option>
                        </select>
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
<div class="modal fade" id="archiveModal-{{ $install->installation_id }}" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/installations/{{ $install->installation_id }}" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-header bg-danger text-white">
                    <h5>Archive Payment</h5>
                </div>

                <div class="modal-body">
                    <h5>Are you sure you want to archive this install?</h5>

                @foreach ($clients as $client)
                    <p class=" mt-2">
                        Client: {{ $client->fullname ?? 'N/A' }}
                    </p>
                 @endforeach
                    
                 @foreach ($technicians as $tech)
                    <p class=" mt-2">
                        Technician: {{ $tech->first_name }} {{ $tech->middle_name }} {{ $tech->last_name }}
                    </p>
                 @endforeach

                    <p class=" mt-1">
                        Installation Date: {{ $install->installation_date }}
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
document.getElementById('clientSelect').addEventListener('change', function() {
    let selected = this.options[this.selectedIndex];
    let address = selected.getAttribute('data-address');

    document.getElementById('addressField').value = address ?? '';
});
</script>

@endsection