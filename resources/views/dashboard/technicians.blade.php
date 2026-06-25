@extends('dashboard')
@section('content')

@php
    use Illuminate\Support\Str;
    $isArchivedRoute = Str::contains(Route::currentRouteName(), 'archived');
@endphp

<div class="container-lg">

    <section class="mt-2">
        @if ($isArchivedRoute)
            <h3 class="fw-bold"><span class="text-danger">Archived</span> Technicians Section</h3>
        @else
            <h3 class="fw-bold">Technicians Section</h3>
        @endif
        <hr>
    </section>

    <!-- SEARCH + ADD -->
    <section class="mt-5 d-flex justify-content-between align-items-center px-4">

        <form action="{{ route('technicians.search') }}" method="get" class="d-flex">
            <input type="text" name="search" class="form-control me-2 border-dark"
                placeholder="Search technician...">
            <button class="btn btn-primary btn-sm">Search</button>
        </form>

        <div class="d-flex gap-2">
            @if(request()->routeIs('technicians.archived'))
                <a href="{{ route('technicians') }}" class="btn btn-success"><i class="fa-solid fa-user-check me-1"></i> View Active Technicians</a>
            @else
                <a href="{{ route('technicians.archived') }}" class="btn btn-secondary btn-danger"><i class="fa-solid fa-box-archive me-1"></i> View Archived Technicians</a>
            @endif
            
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                Add Technician
            </button>
        </div>

    </section>

    <!-- TABLE -->
    <section>
        <table class="table table-hover mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Status</th>

                    @if ($isArchivedRoute)
                        <th>Date Archived</th>
                    @endif

                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($technicians as $tech)
                    <tr>
                        <td>
                            {{ ucwords($tech->first_name) }}
                            {{ ucwords($tech->middle_name) }}
                            {{ ucwords($tech->last_name) }}
                            {{ ucwords($tech->suffix) }}
                        </td>
                        <td>{{ $tech->contact_number }}</td>
                        <td>{{ ucfirst($tech->status) }}</td>

                        @if ($isArchivedRoute)
                            <td>{{ $tech->date_archived }}</td>
                        @endif

                        <td>
                            @if ($isArchivedRoute)
                                <form action="{{ route('technicians.restore',$tech->technician_id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-success btn-sm">Restore</button>
                                </form>
                            @else
                                <button class="btn btn-warning btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#updateModal-{{ $tech->technician_id }}">
                                    Update
                                </button>

                                <button class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#archiveModal-{{ $tech->technician_id }}">
                                    Archive
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">No Technicians Found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>


</div>

<div class="modal fade" id="addModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/add/technicians" method="POST">
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5>Add Technician</h5>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">First Name <span class="text-danger fw-bold">*</span></label>
                        <input type="text" name="first_name" class="form-control border-dark" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Middle Name</label>
                        <input type="text" name="middle_name" class="form-control border-dark">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Last Name <span class="text-danger fw-bold">*</span></label>
                        <input type="text" name="last_name" class="form-control border-dark" required>
                    </div>

                     <div class="mb-3">
                        <label class="form-label">Suffix <span class="text-danger fw-bold">*</span></label>
                        <select name="suffix" class="form-control border-dark">
                            <option value="">None</option>
                            <option value="Jr.">Jr.</option>
                            <option value="Sr.">Sr.</option>
                            <option value="II">II</option>
                            <option value="III">III</option>
                            <option value="IV">IV</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contact Number</label>
                        <input type="number" name="contact_number" class="form-control border-dark">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger fw-bold">*</span></label>
                        <input type="email" name="email" class="form-control border-dark" required>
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


@foreach ($technicians as $tech)

<div class="modal fade" id="updateModal-{{ $tech->technician_id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/technicians/{{ $tech->technician_id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header bg-warning text-white">
                    <h5>Update Technician</h5>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>First Name</label>
                        <input type="text" name="first_name"
                            value="{{ $tech->first_name }}"
                            class="form-control border-dark" required>
                    </div>

                    <div class="mb-3">
                        <label>Middle Name</label>
                        <input type="text" name="middle_name"
                            value="{{ $tech->middle_name }}"
                            class="form-control border-dark" >
                    </div>

                    <div class="mb-3">
                        <label>First Name</label>
                        <input type="text" name="last_name"
                            value="{{ $tech->last_name }}"
                            class="form-control border-dark" required>
                    </div>

                    <div class="mb-3">
                        <label>Contact Number</label>
                        <input type="text" name="contact_number"
                            value="{{ $tech->contact_number }}"
                            class="form-control border-dark" required>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select border-dark">
                            <option {{ $tech->status=='active'?'selected':'' }}>Active</option>
                            <option {{ $tech->status=='inactive'?'selected':'' }}>Inactive</option>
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


<div class="modal fade" id="archiveModal-{{ $tech->technician_id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/technicians/{{ $tech->technician_id }}" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-header bg-danger text-white">
                    <h5>Archive Technician</h5>
                </div>

                <div class="modal-body">
                    <h5>Are you sure you want to archive this technician?</h5>

                    <p class="fw-bold mt-2">{{ $tech->full_name }}</p>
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