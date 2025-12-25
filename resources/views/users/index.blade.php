@extends('layouts.app')

@push('styles')
    <!-- BEGIN PAGE LEVEL STYLES -->
    <link rel="stylesheet" type="text/css" href="{{ asset('plantilla/plugins/src/table/datatable/datatables.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('plantilla/plugins/css/light/table/datatable/dt-global_style.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('plantilla/plugins/css/dark/table/datatable/dt-global_style.css') }}">
    <!-- END PAGE LEVEL STYLES -->

    <link rel="stylesheet" href="{{ asset('plantilla/plugins/src/sweetalerts2/sweetalerts2.css') }}">
    <link href="{{ asset('plantilla/assets/css/light/scrollspyNav.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('plantilla/plugins/css/light/sweetalerts2/custom-sweetalert.css') }}" rel="stylesheet"
        type="text/css">
    <link href="{{ asset('plantilla/assets/css/dark/scrollspyNav.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('plantilla/plugins/css/dark/sweetalerts2/custom-sweetalert.css') }}" rel="stylesheet"
        type="text/css">
@endpush

@section('content')
    <div class="col-12 p-20 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <h4>LISTA DE USUARIOS</h4>
                    </div>

                    <div class="col-md-4 d-flex justify-content-end">
                        <a href="{{ route('users.create') }}" class="btn btn-primary mb-2 me-4">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                                fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2">
                                <line x1="12" x2="12" y1="5" y2="19" />
                                <line x1="5" x2="19" y1="12" y2="12" />
                            </svg>
                            <span class="btn-text-inner">CREAR ROLES</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">

        <div class="simple-pill mb-4">
            <ul class="nav nav-pills" id="roleTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-role="all" type="button">TODOS</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-role="user" type="button">USUARIOS</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-role="comand" type="button">COMANDANTES</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-role="admin" type="button">ADMINISTRADORES</button>
                </li>
            </ul>
        </div>

        <div class="widget-content widget-content-area br-8">
            <table id="zero-config" class="table dt-table-hover" style="width:100%">
                <thead>
                    <tr>
                        <th>USUARIO</th>
                        <th>NOMBRE</th>
                        <th>DEPARTAMENTO</th>
                        <th>ROL</th>
                        <th class="no-content">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $u)
                        <tr data-role="{{ $u->role }}">
                            <td>{{ $u->email }}</td>
                            <td>{{ $u->staff->full_name ?? '-' }}</td>
                            <td>{{ $u->staff->departamento->name ?? '-' }}</td>
                            <td>
                                @if ($u->role == 'user')
                                    USUARIO
                                @elseif($u->role == 'admin')
                                    ADMINISTRADOR
                                @elseif($u->role == 'comand')
                                    COMANDANTE
                                @else
                                    {{ $u->role }}
                                @endif
                            </td>
                            <td>
                                <a href="#"
                                    onclick="event.preventDefault(); document.getElementById('reset-password-form-{{ $u->id }}').submit();"
                                    class="bs-tooltip" title="Restablecer Contraseña">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                        height="24" fill="none" stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2">
                                        <polyline points="23 4 23 10 17 10" />
                                        <polyline points="1 20 1 14 7 14" />
                                        <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15" />
                                    </svg>
                                </a>
                                <form id="reset-password-form-{{ $u->id }}"
                                    action="{{ route('users.reset-password', $u->id) }}" method="POST"
                                    style="display:none;">
                                    @csrf
                                    @method('PUT')
                                </form>

                                @if ($u->role == 'comand' || $u->role == 'user')
                                    <a href="#"
                                        onclick="event.preventDefault(); confirmDelete({{ $u->id }});"
                                        class="bs-tooltip" title="Eliminar Usuario">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                            height="24" fill="none" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6" />
                                            <path
                                                d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                            <line x1="10" x2="10" y1="11" y2="17" />
                                            <line x1="14" x2="14" y1="11" y2="17" />
                                        </svg>
                                    </a>
                                    <form id="delete-form-{{ $u->id }}"
                                        action="{{ route('users.destroy', $u->id) }}" method="POST"
                                        style="display:none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @endif

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('plantilla/plugins/src/global/vendors.min.js') }}"></script>
    <script src="{{ asset('plantilla/assets/js/custom.js') }}"></script>
    <script src="{{ asset('plantilla/plugins/src/table/datatable/datatables.js') }}"></script>
    <script src="{{ asset('plantilla/assets/js/scrollspyNav.js') }}"></script>
    <script src="{{ asset('plantilla/plugins/src/sweetalerts2/sweetalerts2.min.js') }}"></script>
    <script src="{{ asset('plantilla/plugins/src/sweetalerts2/custom-sweetalert.js') }}"></script>

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: '{{ session('success') }}',
                    timer: 2000,
                    showConfirmButton: false,
                });
            });
        </script>
    @endif

    <script>
        function confirmDelete(userId) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, ¡eliminarlo!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + userId).submit();
                }
            });
        }

        let table = $('#zero-config').DataTable({
            "dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'l><'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3'f>>>" +
                "<'table-responsive'tr>" +
                "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
            "oLanguage": {
                 "oPaginate": {
                    "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',
                    "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'
                },
                "sInfo": "Mostrar página _PAGE_ de _PAGES_",
                "sInfoEmpty": "No hay registros disponibles",
                "sInfoFiltered": "",  
                "sSearch": "Buscar:",
                "sLengthMenu": "Resultados :  _MENU_",
                "sEmptyTable": "No hay datos disponibles en la tabla"
            },
           
            "lengthMenu": [7, 10, 20, 50],
            "pageLength": 10,
            "order": []
        });


        document.querySelectorAll('#roleTabs .nav-link').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('#roleTabs .nav-link').forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const role = this.dataset.role;
                if (role === 'all') {
                    table.column(3).search('').draw();
                } else {

                    let searchTerm = role === 'user' ? 'USUARIO' :
                        role === 'comand' ? 'COMANDANTE' :
                        'ADMINISTRADOR';
                    table.column(3).search(searchTerm, true, false).draw();
                }
            });
        });
    </script>
@endpush
