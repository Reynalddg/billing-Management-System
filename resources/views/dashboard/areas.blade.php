@extends('dashboard')
@section('content')
@php
    use Illuminate\Support\Str;
    $isArchivedRoute = Str::contains(Route::currentRouteName(), 'archived');
@endphp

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

    <div class="container-lg">

        <section class="mt-2">
             @if ($isArchivedRoute)
                <h3 class="fw-bold"> <span class="fw-bold text-danger">Archived</span> Areas Section</h3>
            @else
                <h3 class="fw-bold"> Areas Section</h3>
            @endif
         
            <hr id="hr">
        </section>

            <section class="mt-5 d-flex justify-content-between align-items-center px-4">
            <form action="{{ route('areas.search') }}" method="get" class="d-flex align-items-center position-relative" id="searchContainer">
                <i class="fa-solid fa-search" id="searchIcon"></i>
                <input type="text" name="search" id="searchInput" value=""
                    class="form-control form-control-sm me-2 py-2 border-dark"
                    placeholder="Search..." style="text-transform: capitalize;">
                <button class="btn btn-primary btn-sm" id="searchButton">Search</button>
            </form>

                <div class="d-flex gap-2"> 
                    @if(request()->routeIs('areas.archived'))
                        <a href="{{ route('areas') }}" class="btn btn-success"><i class="fa-solid fa-user-check me-1"></i> View Active Areas</a>
                    @else
                        <a href="{{ route('areas.archived') }}" class="btn btn-secondary"><i class="fa-solid fa-box-archive me-1"></i> View Archived Areas</a>
                    @endif
                    
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                        Add Areas
                    </button>
                </div>

        </section>


        <!--Plans Table-->
           <section>
            <table class="table table-hover mt-3">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 60%">Area Name</th>
                        @if ($isArchivedRoute)
                             <th>Date Archived</th>
                         @endif
                        <th>Action</th>
                        
                    </tr>
                </thead>
                <tbody id="plansTable">
    @forelse ($areas as $area)
        <tr>
            <td style="width: 60%">{{ ucwords($area->area_name) }}</td>
            @if ($isArchivedRoute)
                <td>{{ $area->date_archived }}</td>
            @endif

                <td>
                   @if ($isArchivedRoute)
                        <form action="{{ route('areas.restore',$area->area_id) }}" method="POST" style="display:inline;">
                         @csrf
                         @method('PUT')
                            <button type="submit" class="btn btn-success btn-sm"><i class="fa-solid fa-trash-arrow-up "></i> Restore</button>
                            </form>
                            @else
                                <button class="btn btn-success btn-sm viewClientsBtn" data-id="{{ $area->area_id }}"> View Clients </button>                               
                                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#updateModal-{{ $area->area_id }}">Update</button>
                                <button class="btn btn-danger btn-sm mt-1" data-bs-toggle="modal" data-bs-target="#archivedModal-{{ $area->area_id}}"> Archived</button>
                            @endif
                </td>

             
         </tr>
    @empty
         <tr>
            <td colspan="7" class="text-center text-muted">
                No Areas Found
             </td>
         </tr>
    @endforelse
</tbody>
             </table>
              {{ $areas->links('pagination::bootstrap-5') }}
        </section>

    </div>

    <div class="modal fade" id="clientsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-success text-white">
                <h5>Area Clients</h5>
            </div>

            <div class="modal-body" style="max-height: 40vh; overflow-y: auto;">

                <h6 id="areaName">Area: </h6>

                <table class="table table-bordered mt-2">
                    <thead>
                         <tr>
                            <th>Full Name</th>
                            <th>Contact</th>
                            <th>Address</th>
                         </tr>
                    </thead>

                    <tbody id="clientsTable">
                         <tr>
                            <td colspan="3" class="text-center">Loading...</td>
                         </tr>
                    </tbody>
                 </table>

            </div>

        </div>
    </div>
</div>

         <!--Add Modal-->
       <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" data-bs-backdrop="static" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="/add/areas" method="post">
                        @csrf

                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title fs-5" id="addModalLabel">Add New Areas</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="form-label fw-bold">Area Name <span class="text-danger fw-bold" >*</span></label>
                                <input type="text" name="area_name" class="form-control border-dark" style="text-transform: capitalize;" required>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Add Area</button>
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

         {{--Update Modal--}}
        @foreach ($areas as $area)
            <div class="modal fade" id="updateModal-{{ $area->area_id }}" tabindex="-1" data-bs-backdrop="static" aria-labelledby="updateModalLabel">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="/areas/{{ $area->area_id }}" method="post">
                             @method('PUT')
                            @csrf
                            <div class="modal-header bg-warning text-white">
                                <h3 class="modal-title fs-5" id="updateModalLabel">Update Area</h3>
                            </div>

                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="" class="form-label fw-bold">Area Name <span class="text-danger fw-bold" >*</span></label>
                                    <input type="text" name="area_name" id="" class="form-control border-dark" style="text-transform: capitalize;" value=" {{ $area->area_name }}">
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

        {{--Archived Modal--}}
        <div class="modal fade" id="archivedModal-{{ $area->area_id}}" tabindex="-1" data-bs-backdrop="static" aria-labelledby="archivedModalLabel">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="/areas/{{$area->area_id}}" method="post">
                        @method('delete')
                        @csrf
                    
                        <div class="modal-header bg-danger text-white">
                            <h3 class="modal-title fs-5">Archived Area</h3>
                        </div>
                        <div class="modal-body">
                        <h5>Are You Sure You Want To Archive This Area?</h5>
                            <p class="fw-bold mt-3">Name: {{$area->area_name}}</p>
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



<script>

document.addEventListener('DOMContentLoaded', function () {

    // CLICK EVENT (WORKS EVEN AFTER AJAX TABLE UPDATE)
    document.addEventListener('click', function (e) {

        let btn = e.target.closest('.viewClientsBtn');
        if (!btn) return;

        let areaId = btn.dataset.id;

        let modalEl = document.getElementById('clientsModal');
        let modal = new bootstrap.Modal(modalEl);
        modal.show();

        document.getElementById('clientsTable').innerHTML =
            '<tr><td colspan="3" class="text-center">Loading...</td></tr>';

        fetch(`/areas/clients/${areaId}`)
            .then(res => res.json())
            .then(data => {

                document.getElementById('areaName').innerText = 'Area: ' + data.area;

                let rows = '';

                if (data.clients.length > 0) {
                    data.clients.forEach(client => {
                        rows += `
                            <tr>
                                <td>${client.fullname}</td>
                                <td>${client.contact_number ?? '-'}</td>
                                <td>${client.address ?? '-'}</td>
                            </tr>
                        `;
                    });
                } else {
                    rows = `<tr><td colspan="3" class="text-center">No clients found</td></tr>`;
                }

                document.getElementById('clientsTable').innerHTML = rows;
            })
            .catch(err => {
                console.log(err);
                document.getElementById('clientsTable').innerHTML =
                    '<tr><td colspan="3" class="text-danger text-center">Error loading data</td></tr>';
            });
    });

});

</script>
@endsection 