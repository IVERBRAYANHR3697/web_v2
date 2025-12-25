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
                        <h4>PERSONAL DEL {{ $nombre_departamento->name }}</h4>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
        <div class="widget-content widget-content-area br-8">
            <table id="zero-config" class="table dt-table-hover" style="width:100%">
                <thead>
                    <tr>
                        <th>C. M.</th>
                        <th>GRADO</th>
                        <th>ARMA</th>
                        <th>ESPECIALIDAD</th>
                        <th>NOMBRE COMPLETO</th>
                        <th>DEPARTAMENTO</th>
                        <th>SECCION</th>
                        <th>ESTADO</th>

                        <th class="no-content">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($staffs as $staff)
                        <tr>
                            <td>{{ $staff->cimilitar }}</td>
                            <td>{{ $staff->grade }}</td>
                            <td>{{ $staff->arma->nombre ?? '—' }}</td>
                            <td>{{ $staff->especialidad->nombre ?? '—' }}</td>
                            <td>{{ $staff->name }} {{ $staff->pat_surname }} {{ $staff->mat_surname }}</td>
                            <td>{{ $staff->departamento->name }}</td>
                            <td>{{ $staff->seccion->name ?? '—' }}</td>
                            <td>
                                @if ($staff->status == 1)
                                    <span class="badge badge-light-success mb-2 me-4">ACTIVO</span>
                                @else
                                    <span class="badge badge-light-danger mb-2 me-4">INACTIVO</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('departamento.edit', ['departamento' => $nombre_departamento->id, 'id' => $staff->id]) }}"
                                    class="bs-tooltip">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                        height="24" class="main-grid-item-icon" fill="none" stroke="currentColor"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                    </svg>

                                </a>
                                <a href="{{ route('departamento.destroy', $staff->id) }}"
                                    onclick="event.preventDefault()
                                        confirmDelete({{ $staff->id }})"
                                    class="bs-tooltip">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                        height="24" class="main-grid-item-icon" fill="none" stroke="currentColor"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6" />
                                        <path
                                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                        <line x1="10" x2="10" y1="11" y2="17" />
                                        <line x1="14" x2="14" y1="11" y2="17" />
                                    </svg>

                                </a>
                                <form id="delete-form-{{ $staff->id }}"
                                    action="{{ route('departamento.destroy', $staff->id) }}" method="POST"
                                    style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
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
        function confirmDelete(staffId) {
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
                    document.getElementById('delete-form-' + staffId).submit();
                }
            });
        }
    </script>

    <script>
        $('#zero-config').DataTable({
            "dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'l><'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3'f>>>" +
                "<'table-responsive'tr>" +
                "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
            "oLanguage": {
                "oPaginate": {
                    "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',
                    "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'
                },
                "sInfo": "Mostrar pagina _PAGE_ de _PAGES_",
                "sInfoEmpty": "No hay registros disponibles",
                "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                "sSearchPlaceholder": "Buscar...",
                "sLengthMenu": "Resultados :  _MENU_",
                "sEmptyTable": "No hay datos disponibles en la tabla"
            },
            "stripeClasses": [],
            "lengthMenu": [7, 10, 20, 50],
            "pageLength": 10,
            "order": []
        });
    </script>
@endpush
