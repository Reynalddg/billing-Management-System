@extends('dashboard')
@section('content')

@php
    use Illuminate\Support\Str;
    $isArchivedRoute = Str::contains(Route::currentRouteName(), 'archived');
@endphp

<div class="container-lg">

    {{-- TITLE --}}
    <section class="mt-2">
        @if ($isArchivedRoute)
            <h3 class="fw-bold">
                <span class="fw-bold text-danger">Archived</span> Staff Section
            </h3>
        @else
            <h3 class="fw-bold">Staff Section</h3>
        @endif

        <hr id="hr">
    </section>

    {{-- SEARCH + ADD --}}
    <section class="mt-5 d-flex justify-content-between align-items-center px-4">

        <form action="{{ route('users.search') }}" method="get"
              class="d-flex align-items-center position-relative"
              id="searchContainer">

            <i class="fa-solid fa-search" id="searchIcon"></i>

            <input type="text" name="search" id="searchInput"
                class="form-control form-control-sm me-2 py-2 border-dark"
                placeholder="Search..." style="text-transform: capitalize;">

            <button class="btn btn-primary btn-sm" id="searchButton">Search</button>
        </form>

        <div class="d-flex gap-2">
            @if(request()->routeIs('users.archived'))
            <a href="{{ route('users') }}" class="btn btn-success">View Active Staffs</a>
            @else
            <a href="{{ route('users.archived') }}" class="btn btn-danger">View Archived Staffs</a>
            @endif

            <button type="button" class="btn btn-primary"
                    data-bs-toggle="modal" data-bs-target="#addModal">
                Add Staff
            </button>
        </div>

    </section>

    {{-- TABLE --}}
    <section>
        <table class="table table-hover mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>

                    @if ($isArchivedRoute)
                        <th>Date Archived</th>
                    @endif

                    <th>Action</th>
                </tr>
            </thead>

            <tbody id="usersTable">

                @forelse ($users as $user)
                    <tr>
                        <td>
                            {{ ucwords($user->first_name) }}
                            {{ ucwords($user->middle_name) }}
                            {{ ucwords($user->last_name) }}
                            {{ ucwords($user->suffix) }}
                        </td>

                        <td>{{ $user->email }}</td>
                        <td>{{ ucwords($user->role) }}</td>
                        <td>{{ ucwords($user->status) }}</td>

                        @if ($isArchivedRoute)
                            <td>{{ $user->date_archived }}</td>
                        @endif

                        <td>

                            {{-- ARCHIVED MODE --}}
                            @if ($isArchivedRoute)

                                <form action="{{ route('users.restore', $user->user_id) }}"
                                      method="POST" style="display:inline;">
                                    @csrf
                                    @method('PUT')

                                    <button type="submit"
                                            class="btn btn-success btn-sm">
                                        <i class="fa-solid fa-trash-arrow-up"></i> Restore
                                    </button>
                                </form>

                            @else

                                <button type="button"
                                    class="btn btn-warning btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#updateModal-{{ $user->user_id }}">
                                    Update
                                </button>

                                <button class="btn btn-danger btn-sm mt-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#archivedModal-{{ $user->user_id }}">
                                    Archive
                                </button>

                            @endif

                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            No Users Found
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>

        {{ $users->links('pagination::bootstrap-5') }}
    </section>

</div>

<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" data-bs-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/add/users" method="post">
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fs-5" id="addModalLabel">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                    <button type="submit" class="btn btn-primary">Add</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                </div>

            </form>

        </div>
    </div>
</div>


@foreach ($users as $user)
<div class="modal fade" id="updateModal-{{ $user->user_id }}" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/users/{{ $user->user_id }}" method="post">
                @method('PUT')
                @csrf

                <div class="modal-header bg-warning text-white">
                    <h3 class="modal-title fs-5">Update User</h3>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" class="form-control border-dark"
                               value="{{ $user->first_name }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Middle Name</label>
                        <input type="text" name="middle_name" class="form-control border-dark"
                               value="{{ $user->middle_name }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control border-dark"
                               value="{{ $user->last_name }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Suffix</label>
                        <select name="suffix" class="form-select border-dark">
                            <option value="">None</option>
                            <option value="Jr." {{ $user->suffix == 'Jr.' ? 'selected' : '' }}>Jr.</option>
                            <option value="Sr." {{ $user->suffix == 'Sr.' ? 'selected' : '' }}>Sr.</option>
                            <option value="II" {{ $user->suffix == 'II' ? 'selected' : '' }}>II</option>
                            <option value="III" {{ $user->suffix == 'III' ? 'selected' : '' }}>III</option>
                            <option value="IV" {{ $user->suffix == 'IV' ? 'selected' : '' }}>IV</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control border-dark"
                               value="{{ $user->email }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select border-dark">
                            <option value="Admin" {{ $user->role == 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="Staff" {{ $user->role == 'Staff' ? 'selected' : '' }}>Staff</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select border-dark">
                            <option value="Active" {{ $user->status == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ $user->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning">Update</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                </div>

            </form>

        </div>
    </div>
</div>


<div class="modal fade" id="archivedModal-{{ $user->user_id }}" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="/users/{{ $user->user_id }}" method="post">
                @method('DELETE')
                @csrf

                <div class="modal-header bg-danger text-white">
                    <h3 class="modal-title fs-5">Archived User</h3>
                </div>

                <div class="modal-body">
                    <h5>Are You Sure You Want To Archive This User?</h5>
                    <p class="fw-bold mt-3">
                        Name: {{ $user->first_name }} {{ $user->last_name }}
                    </p>
                    <p class="fw-bold mt-3">
                        Role: {{ucwords( $user->role) }} 
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning">Archive</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                </div>

            </form>

        </div>
    </div>
</div>


@endforeach

@endsection