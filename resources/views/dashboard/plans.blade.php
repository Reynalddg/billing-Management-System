@extends('dashboard')
@section('content')
@php
    use Illuminate\Support\Str;
    $isArchivedRoute = Str::contains(Route::currentRouteName(), 'archived');
@endphp

    <div class="container-lg">

        <section class="mt-2">
             @if ($isArchivedRoute)
                <h3 class="fw-bold"> <span class="fw-bold text-danger">Archived</span> Plans Section</h3>
            @else
                <h3 class="fw-bold"> Monthly Plan Section</h3>
            @endif
         
            <hr id="hr">
        </section>

            <section class="mt-5 d-flex justify-content-between align-items-center px-4">
            <form action="{{ route('plans.search') }}" method="get" class="d-flex align-items-center position-relative" id="searchContainer">
                <i class="fa-solid fa-search" id="searchIcon"></i>
                <input type="text" name="search" id="searchInput" value=""
                    class="form-control form-control-sm me-2 py-2 border-dark"
                    placeholder="Search..." style="text-transform: capitalize;">
                <button class="btn btn-primary btn-sm" id="searchButton">Search</button>
            </form>

                <div class="d-flex gap-2">
                    @if(request()->routeIs('plans.archived'))
                        <a href="{{ route('plans') }}" class="btn btn-success"><i class="fa-solid fa-user-check me-1"></i> View Active Advisers</a>
                    @else
                        <a href="{{ route('plans.archived') }}" class="btn btn-secondary btn-danger"><i class="fa-solid fa-box-archive me-1"></i> View Archived Advisers</a>
                    @endif
        
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                        Add Plan
                    </button>
                </div>

        </section>


        <!--Plans Table-->
           <section>
            <table class="table table-hover mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>Plan Name</th>
                        <th>Speed</th>
                        <th>Price</th>
                        <th>Status</th>
                        @if ($isArchivedRoute)
                             <th>Date Archived</th>
                         @endif
                        <th>Action</th>
                        
                    </tr>
                </thead>
                <tbody id="plansTable">
    @forelse ($plans as $plan)
        <tr>
            <td>{{ ucwords($plan->plan_name) }}</td>
            <td>{{ ucwords($plan->speed) }}</td>
            <td>{{ ucwords($plan->price) }}</td>
            <td>{{ ucwords($plan->status) }}</td>

            @if ($isArchivedRoute)
                <td>{{ $plan->date_archived }}</td>
            @endif

            <td>
                   @if ($isArchivedRoute)
                        <form action="{{ route('plans.restore',$plan->plan_id) }}" method="POST" style="display:inline;">
                         @csrf
                         @method('PUT')
                            <button type="submit" class="btn btn-success btn-sm"><i class="fa-solid fa-trash-arrow-up "></i> Restore</button>
                            </form>
                            @else
                              <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#updateModal-{{ $plan->plan_id }}">Update</button>
                                <button class="btn btn-danger btn-sm mt-1" data-bs-toggle="modal" data-bs-target="#archivedModal-{{ $plan->plan_id}}"> Archived</button>
                            @endif
            </td>
          
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center text-muted">
                No Plans Found
            </td>
        </tr>
    @endforelse
</tbody>
            </table>
              {{ $plans->links('pagination::bootstrap-5') }}
        </section>

        <!--Add Modal-->
       <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" data-bs-backdrop="static" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="/add/plans" method="post">
                        @csrf

                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title fs-5" id="addModalLabel">Add New Plans</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="form-label fw-bold">Plan Name <span class="text-danger fw-bold" >*</span></label>
                                <input type="text" name="plan_name" class="form-control border-dark" style="text-transform: capitalize;" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Speed <span class="text-danger fw-bold" >*</span></label>
                                <input type="text" name="speed" class="form-control border-dark" style="text-transform: capitalize;" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Price <span class="text-danger fw-bold" >*</span></label>
                                <input type="number" name="price" class="form-control border-dark" style="text-transform: capitalize;" required>
                            </div>

                        
                            <div class="mb-3">
                                <label for="" class="form-label fw-bold">Status <span class="text-danger fw-bold" >*</span></label>
                                <select name="status" id="" class="form-select border-dark" required>
                                    <option value="" selected disabled> Select Status</option>
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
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


    </div>


    {{--Update Modal--}}
        @foreach ($plans as $plan)
            <div class="modal fade" id="updateModal-{{ $plan->plan_id }}" tabindex="-1" data-bs-backdrop="static" aria-labelledby="updateModalLabel">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="/plan/{{ $plan->plan_id }}" method="post">
                             @method('PUT')
                            @csrf
                            <div class="modal-header bg-warning text-white">
                                <h3 class="modal-title fs-5" id="updateModalLabel">Update Plan</h3>
                            </div>

                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="" class="form-label fw-bold">Plan Name  <span class="text-danger fw-bold" >*</span></label>
                                    <input type="text" name="plan_name" id="" class="form-control   border-dark" value=" {{ $plan->plan_name }}">
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label fw-bold">Speed <span class="text-danger fw-bold" >*</span></label>
                                    <input type="text" name="speed" id="" class="form-control border-dark" value=" {{$plan->speed }}">
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label fw-bold">Price <span class="text-danger fw-bold" >*</span></label>
                                    <input type="text" name="price" id="" class="form-control border-dark"  value="{{  $plan->price }}">
                                </div>
                            
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Status <span class="text-danger fw-bold" >*</span></label>

                                    <select name="status" class="form-select border-dark" required>
                                        <option value="" disabled>Select Status</option>

                                        <option value="Active" {{ $plan->status == 'Active' ? 'selected' : '' }}>
                                            Active
                                        </option>

                                        <option value="Inactive" {{ $plan->status == 'Inactive' ? 'selected' : '' }}>
                                            Inactive
                                        </option>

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

        {{--Archived MOdal--}}
        <div class="modal fade" id="archivedModal-{{ $plan->plan_id}}" tabindex="-1" data-bs-backdrop="static" aria-labelledby="archivedModalLabel">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="/plan/{{$plan->plan_id}}" method="post">
                        @method('delete')
                        @csrf
                    
                        <div class="modal-header bg-danger text-white">
                            <h3 class="modal-title fs-5">Archived Strand</h3>
                        </div>
                        <div class="modal-body">
                        <h5>Are You Sure You Want To Archived This Plan?</h5>
                            <p class="fw-bold mt-3">Name: {{$plan->plan_name}}</p>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-warning">Archived</button>
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


            @endforeach

<script>
document.getElementById('searchInput').addEventListener('input', function () {

    let query = this.value;

    fetch(`/plans/search?search=${query}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {

        // ✅ gamitin mo yung HTML galing controller
        document.getElementById('plansTable').innerHTML = data.table;
        document.getElementById('paginationLinks').innerHTML = data.pagination;

    });

});
</script>
    @endsection