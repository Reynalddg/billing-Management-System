@extends('dashboard')
@section('content')

@php
    use Illuminate\Support\Str;
    $isArchivedRoute = Str::contains(Route::currentRouteName(), 'archived');
@endphp

<div class="container-lg">

    <section class="mt-2">
        @if ($isArchivedRoute)
            <h3 class="fw-bold"><span class="text-success">Accomplished</span> Technical Section</h3>
        @else
            <h3 class="fw-bold">Pending Technical Section</h3>
        @endif
        <hr>
    </section>

    <section class="mt-5 d-flex justify-content-between align-items-center px-4">

        <form action="{{ route('concerns.search') }}" method="get" class="d-flex">
            <input type="text" name="search" class="form-control me-2 border-dark"
                placeholder="Search Concerns..." style="text-transform: capitalize;">
            <button class="btn btn-primary btn-sm">Search</button>
        </form>

        <div class="d-flex gap-2">
            @if(request()->routeIs('concerns.archived'))
                <a href="{{ route('concerns') }}" class="btn btn-warning">View Pending Concerns</a>
            @else
                <a href="{{ route('concerns.archived') }}" class="btn btn-success">View Accomplished Concerns</a>
            @endif
            
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                Add Concerns
            </button>
        </div>

    </section>

    <section>
        <table class="table table-hover mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Concern</th>
                    <th>Client</th>
                    <th>Technician</th>
                    <th>Status</th>

                    @if ($isArchivedRoute)
                        <th>Date Accomplished</th>
                    @endif

                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($concerns as $con)
                    <tr>
                        <td>{{ ucwords($con->concerns) }}</td>
                        <td>{{ ucwords($con->client->fullname ?? 'N/A') }}</td>
                        <td>{{ ucwords($con->technician->first_name ) }} {{ ucwords($con->technician->middle_name ) }} {{ ucwords($con->technician->last_name ) }}</td>
                        <td>{{ ucfirst($con->status) }}</td>

                        @if ($isArchivedRoute)
                            <td>{{ $con->date_archived }}</td>
                        @endif

                        <td>
                            @if ($isArchivedRoute)
                                <form action="{{ route('concerns.restore',$con->concern_id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-success btn-sm">Restore</button>
                                </form>
                            @else
                                <button class="btn btn-warning btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#updateModal-{{ $con->concern_id }}">
                                    Update
                                </button>

                                <button class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#archiveModal-{{ $con->concern_id }}">
                                    Archive
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No Concerns Found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>


<!--Add MOdal-->
<div class="modal fade" id="addModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/add/concerns" method="POST">
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5>Add Concerns</h5>
                </div>

                <div class="modal-body">

                    <!-- CLIENT -->
                    <div class="mb-3">
                        <label>Client Name</label>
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
                        <label>Concerns</label>
                            <input type="text"  name="concerns" class="form-control border-dark"  style="text-transform: capitalize;">                    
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

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                </div>

            </form>

        </div>
    </div>
</div>


@foreach ($concerns as $concern)

<div class="modal fade" id="updateModal-{{ $concern->concern_id }}" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/concerns/{{ $concern->concern_id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header bg-warning text-white">
                    <h5>Update Concern</h5>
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
                        <label>Concern</label>
                            <input type="text" value=" {{ $concern->concerns }}" name="concerns" class="form-control border-dark" style="text-transform: capitalize;">                    
                    </div>

                    <div class="mb-3">
                        <label>Technician</label>
                        <select name="technician_id" class="form-select border-dark">
                            @foreach ($technicians as $tech)
                                <option value="{{ $tech->technician_id }}">
                                    {{ $tech->first_name }} {{ $tech->middle_name }} {{ $tech->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select border-dark">
                            <option value="Pending" {{ $concern->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Accomplished" {{ $concern->status == 'Accomplished' ? 'selected' : '' }}>Accomplished</option>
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
<div class="modal fade" id="archiveModal-{{ $concern->concern_id }}" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/concerns/{{ $concern->concern_id }}" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-header bg-danger text-white">
                    <h5>Archive Concern</h5>
                </div>

                <div class="modal-body">
                    <h5>Are you sure you want to archive this install?</h5>

                @foreach ($clients as $client)
                    <p class=" mt-2">
                        Client: {{ $client->fullname ?? 'N/A' }}
                    </p>
                 @endforeach

                    <p class=" mt-1">
                        Installation Date: {{ $concern->concern }}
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




@endsection