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
                        <h4>PARTE DEL PERSONAL DEL {{ $departamento->name }}</h4>
                    </div>
                </div>
                <div class="row g-3">
                    <form method="GET" action="{{ route('partes.buscarPorFecha') }}" class="row g-3 align-items-end">
                        <input type="hidden" name="departamento_id" value="{{ $departamento->id }}">
                        <div class="col-md-4">
                            <label for="fecha" class="form-label">FECHA:</label>
                            <input type="date" name="fecha" id="fecha" class="form-control"
                                value="{{ request('fecha', \Carbon\Carbon::today()->toDateString()) }}">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary">
                                Filtrar
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    {{-- TU TABLA --}}
    <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
        <div class="widget-content widget-content-area br-8">
            <table id="zero-config" class="table dt-table-hover" style="width:100%">
                <thead>
                    <tr>
                        <th>NRO</th>
                        <th>COMANDANTE</th>
                        <th>LLAMADO POR:</th>
                        <th>FECHA DEL PARTE</th>
                        <th>VERIFICACION</th>
                        <th>ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($partes as $parte)
                        <tr>
                            <td>{{ $parte->id }}</td>
                            <td>{{ $parte->configDepartamento->staff_general ?? '' }}</td>
                            <td>{{ $parte->staff->getFullNameAttribute() }}</td>
                            <td>{{ \Carbon\Carbon::parse($parte->date)->format('d/m/Y H:i') }}</td>
                            <td>
                                @if ($parte->verify == 1)
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                        height="24" class="main-grid-item-icon" fill="none" stroke="#28a745"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                        <polyline points="22 4 12 14.01 9 11.01" />
                                    </svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                        height="24" class="main-grid-item-icon" fill="none" stroke="#dc3545"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="15" x2="9" y1="9" y2="15" />
                                        <line x1="9" x2="15" y1="9" y2="15" />
                                    </svg>
                                @endif

                            </td>
                            <td>

                                <a href="{{ route('reportes.resumen.parte.departamento', ['parteId' => $parte->id]) }}"
                                    target="_blank" class="bs-tooltip">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                        height="24" class="main-grid-item-icon" fill="none" stroke="currentColor"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z" />
                                        <polyline points="13 2 13 9 20 9" />
                                    </svg>


                                </a>

                                <a href="{{ route('partedetallado.pdf', $parte->id) }}" target="_blank" class="bs-tooltip"
                                    title="Parte Detallado PDF">
                                    <!-- https://feathericons.dev/?search=file-text&iconset=feather -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                        height="24" class="main-grid-item-icon" fill="none" stroke="currentColor"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <polyline points="14 2 14 8 20 8" />
                                        <line x1="16" x2="8" y1="13" y2="13" />
                                        <line x1="16" x2="8" y1="17" y2="17" />
                                        <polyline points="10 9 9 9 8 9" />
                                    </svg>

                                </a>


                                <a href="#" class="bs-tooltip" data-bs-toggle="modal" data-bs-target="#imageModal"
                                    data-img="{{ asset('storage/' . $parte->image) }}" data-preal="{{ $parte->p_real }}"
                                    data-pforge="{{ $parte->p_forge }}">

                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                        height="24" class="main-grid-item-icon" fill="none" stroke="currentColor"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <rect height="18" rx="2" ry="2" width="18" x="3" y="3" />
                                        <circle cx="8.5" cy="8.5" r="1.5" />
                                        <polyline points="21 15 16 10 5 21" />
                                    </svg>


                                </a>

                                <a href="#" class="bs-tooltip" data-bs-toggle="modal"
                                    data-bs-target="#bitacoraModal{{ $parte->id }}" title="Ver Bitácora">
                                    <!-- Ícono a tu gusto -->
                                    <!-- https://feathericons.dev/?search=eye&iconset=feather -->
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                        height="24" class="main-grid-item-icon" fill="none" stroke="currentColor"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>

                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">NO HAY PARTES PARA ESTA FECHA.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @foreach ($partes as $parte)
                <div class="modal fade" id="bitacoraModal{{ $parte->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Bitácora del Parte #{{ $parte->id }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                @if ($parte->bitacoras->isEmpty())
                                    <p class="text-center text-muted">Sin registros en la bitácora.</p>
                                @else
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Acción</th>
                                                <th>Realizado por</th>
                                                <th>Fecha/Hora</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($parte->bitacoras as $i => $b)
                                                <tr>
                                                    <td>{{ $i + 1 }}</td>
                                                    <td>{{ $b->tipo }}</td>
                                                    <td>{{ $b->staff->full_name_grade ?? '' }}</td>
                                                    <td>{{ $b->created_at->format('d/m/Y H:i') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>

    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-body p-0 text-center position-relative">

                    <button type="button" class="btn-close position-absolute end-0 m-2" data-bs-dismiss="modal"
                        aria-label="Close"></button>

                    <img id="modalImage" src="" alt="Imagen" class="img-fluid rounded mb-3"
                        style="max-width: 500px; max-height: 70vh;">

                    <p class="mb-1 fw-bold text-success">Probabilidades de firma y sello.</p>
                    <div class="progress br-30 mb-1" style="height: 20px; max-width: 500px; margin: 0 auto;">
                        <div id="progressReal" class="progress-bar bg-success" role="progressbar" style="width: 0%"
                            aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                            0%
                        </div>
                    </div>

                    <p class="mb-1 fw-bold text-danger">Probabilidades baja de firma y sello.</p>
                    <div class="progress br-30" style="height: 20px; max-width: 500px; margin: 0 auto;">
                        <div id="progressForge" class="progress-bar bg-danger" role="progressbar" style="width: 0%"
                            aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                            0%
                        </div>
                    </div>

                </div>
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
        document.addEventListener("DOMContentLoaded", function() {
            var imageModal = document.getElementById('imageModal');
            imageModal.addEventListener('show.bs.modal', function(event) {
                var button = event.relatedTarget;


                var imageSrc = button.getAttribute('data-img');
                var modalImage = document.getElementById('modalImage');
                modalImage.src = imageSrc;


                var pReal = parseFloat(button.getAttribute('data-preal')) || 0;
                var pForge = parseFloat(button.getAttribute('data-pforge')) || 0;


                var realPercent = Math.round(pReal * 100);
                var forgePercent = Math.round(pForge * 100);


                var realBar = document.getElementById('progressReal');
                realBar.style.width = realPercent + "%";
                realBar.setAttribute("aria-valuenow", realPercent);
                realBar.textContent = realPercent + "%";

                var forgeBar = document.getElementById('progressForge');
                forgeBar.style.width = forgePercent + "%";
                forgeBar.setAttribute("aria-valuenow", forgePercent);
                forgeBar.textContent = forgePercent + "%";
            });
        });
    </script>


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
                "sInfoFiltered": "",
                "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                "sSearchPlaceholder": "Buscar...",
                "sLengthMenu": "Resultados :  _MENU_",
                "sEmptyTable": "No hay datos disponibles en la tabla"
            },
            "stripeClasses": [],
            "lengthMenu": [5, 10, 20, 50],
            "pageLength": 10,
            "order": []
        });
    </script>
@endpush
