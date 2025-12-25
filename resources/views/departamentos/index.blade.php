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
@endpush

@section('content')
    <div class="col-12 p-20 mb-3">
        <div class="card">
            <div class="card-body d-flex justify-content-between">
                <h4>LISTA DE DEPARTAMENTOS</h4>
                <a href="{{ route('departamentos.create') }}" class="btn btn-primary">+ Nuevo Departamento</a>
            </div>
        </div>
    </div>

    <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
        <div class="widget-content widget-content-area br-8">
            <table id="zero-config" class="table dt-table-hover" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NOMBRE</th>
                        <th>ESTADO</th>
                        <th class="no-content">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($departamentos as $dep)
                        <tr>
                            <td>{{ $dep->id }}</td>
                            <td>{{ $dep->name }}</td>
                            <td>
                                @if ($dep->status == 1)
                                    <span class="badge badge-light-success">ACTIVO</span>
                                @else
                                    <span class="badge badge-light-danger">INACTIVO</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('departamentos.edit', $dep->id) }}"
                                    class="btn btn-sm btn-warning">Editar</a>

                                <button type="button" class="btn btn-sm btn-info btn-secciones"
                                    data-departamento-id="{{ $dep->id }}" data-departamento-name="{{ $dep->name }}">
                                    Secciones
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Secciones -->
    <div class="modal fade" id="modalSecciones" tabindex="-1" aria-labelledby="modalSeccionesLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="modalSeccionesLabel" class="modal-title">Secciones de <span id="depNombreSpan"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body">
                    <form id="formCrearSeccion" class="row g-2 mb-3">
                        @csrf
                        <input type="hidden" id="depIdHidden">
                        <div class="col-md-8">
                            <input type="text" class="form-control" id="seccionName" placeholder="Nombre de la sección"
                                required>
                        </div>
                        <div class="col-md-4 d-grid gap-2">
                            <button type="submit" class="btn btn-primary">+ Crear sección</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-sm table-striped align-middle" id="tablaSecciones">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Estado</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Editar Sección -->
    <div class="modal fade" id="modalEditarSeccion" tabindex="-1" aria-labelledby="modalEditarSeccionLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form id="formEditarSeccion" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 id="modalEditarSeccionLabel" class="modal-title">Editar Sección</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editSeccionId">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" id="editSeccionName" class="form-control" required>
                    </div>

                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" type="submit">Guardar</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('plantilla/plugins/src/global/vendors.min.js') }}"></script>
    <script src="{{ asset('plantilla/assets/js/custom.js') }}"></script>
    <script src="{{ asset('plantilla/plugins/src/table/datatable/datatables.js') }}"></script>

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

    <script>
        (function() {
            const modalSecciones = new bootstrap.Modal(document.getElementById('modalSecciones'));
            const modalEditarSeccion = new bootstrap.Modal(document.getElementById('modalEditarSeccion'));

            const tablaBody = document.querySelector('#tablaSecciones tbody');
            const depNombreSpan = document.getElementById('depNombreSpan');
            const depIdHidden = document.getElementById('depIdHidden');
            const formCrear = document.getElementById('formCrearSeccion');
            const inputSeccionName = document.getElementById('seccionName');

            const formEditar = document.getElementById('formEditarSeccion');
            const editSeccionId = document.getElementById('editSeccionId');
            const editSeccionName = document.getElementById('editSeccionName');

            const msgBox = document.getElementById('seccionesMsg');
            const editMsgBox = document.getElementById('editSeccionesMsg');

            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            $('#zero-config').on('click', '.btn-secciones', function() {
                const depId = $(this).data('departamentoId');
                const depName = $(this).data('departamentoName');

                depNombreSpan.textContent = depName;
                depIdHidden.value = depId;

                cargarSecciones(depId);
                modalSecciones.show();
            });

            function showMsg(el, text, type = 'success') {
                if (!el) return;
                el.classList.remove('d-none', 'alert-success', 'alert-danger', 'alert-info');
                el.classList.add('alert-' + type);
                el.textContent = text;
                setTimeout(() => {
                    el.classList.add('d-none');
                    el.textContent = '';
                    el.classList.remove('alert-' + type);
                }, 2000);
            }

            function showError(el, errDefault = 'Ocurrió un error') {
                let msg = errDefault;
                try {
                    if (typeof errDefault === 'object' && errDefault !== null) {
                        // nada
                    }
                } catch (_) {}
                showMsg(el, msg, 'danger');
            }



            function cargarSecciones(depId) {
                tablaBody.innerHTML = `<tr><td colspan="4" class="text-center">Cargando...</td></tr>`;


                fetch(`{{ url('departamentos') }}/${depId}/secciones`, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    })
                    .then(async r => {
                        if (!r.ok) {
                            const t = await safeJson(r);
                            throw t || {
                                message: 'Error al cargar secciones'
                            };
                        }
                        return r.json();
                    })
                    .then(data => {
                        renderTablaSecciones(data.secciones || []);
                    })
                    .catch(() => {
                        tablaBody.innerHTML =
                            `<tr><td colspan="4" class="text-center text-danger">Error al cargar</td></tr>`;
                    });
            }

            function renderTablaSecciones(secciones) {
                if (!secciones.length) {
                    tablaBody.innerHTML = `<tr><td colspan="4" class="text-center">Sin secciones</td></tr>`;
                    return;
                }
                tablaBody.innerHTML = secciones.map(s => `
            <tr data-id="${s.id}">
                <td>${s.id}</td>
                <td>${escapeHtml(s.name)}</td>
                <td>${s.status ? '<span class="badge badge-light-success">ACTIVO</span>' : '<span class="badge badge-light-danger">INACTIVO</span>'}</td>
                <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-edit-seccion"
                        data-id="${s.id}" data-name="${escapeHtml(s.name)}" data-status="${s.status ? 1 : 0}">
                        Editar
                    </button>
                </td>
            </tr>
        `).join('');
                tablaBody.querySelectorAll('.btn-edit-seccion').forEach(b => {
                    b.addEventListener('click', () => {
                        editSeccionId.value = b.dataset.id;
                        editSeccionName.value = b.dataset.name;
                        if (editMsgBox) {
                            editMsgBox.classList.add('d-none');
                            editMsgBox.textContent = '';
                        }
                        modalEditarSeccion.show();
                    });
                });
            }
            formCrear.addEventListener('submit', function(e) {
                e.preventDefault();
                const depId = depIdHidden.value;
                const name = inputSeccionName.value.trim();
                if (!name) {
                    showMsg(msgBox, 'Ingresa un nombre', 'danger');
                    return;
                }

                fetch(`{{ url('departamentos') }}/${depId}/secciones`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify({
                            name
                        })
                    })
                    .then(async r => {
                        const data = await safeJson(r);
                        if (!r.ok) throw data;
                        return data;
                    })
                    .then(() => {
                        inputSeccionName.value = '';
                        showMsg(msgBox, 'Sección creada', 'success');
                        cargarSecciones(depId);
                    })
                    .catch(err => {
                        const msg = err?.message || err?.errors?.name?.[0] || 'No se pudo crear';
                        showMsg(msgBox, msg, 'danger');
                    });
            });
            formEditar.addEventListener('submit', function(e) {
                e.preventDefault();
                const id = editSeccionId.value;
                const name = editSeccionName.value.trim();
                if (!id || !name) {
                    showMsg(editMsgBox, 'Datos incompletos', 'danger');
                    return;
                }

                fetch(`{{ url('secciones') }}/${id}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify({
                            name
                        })
                    })
                    .then(async r => {
                        const data = await safeJson(r);
                        if (!r.ok) throw data;
                        return data;
                    })
                    .then(() => {
                        showMsg(editMsgBox, 'Sección actualizada', 'success');
                        modalEditarSeccion.hide();
                        cargarSecciones(depIdHidden.value);
                    })
                    .catch(err => {
                        const msg = err?.message || err?.errors?.name?.[0] || 'No se pudo actualizar';
                        showMsg(editMsgBox, msg, 'danger');
                    });
            });

            function escapeHtml(str) {
                return (str ?? '').replace(/[&<>"'`=\/]/g, s => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
                '/': '&#x2F;',
                '`': '&#x60;',
                    '=': '&#x3D;'
                } [s]));
            }
            async function safeJson(resp) {
                try {
                    return await resp.json();
                } catch {
                    return null;
                }
            }
        })();
    </script>


    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: '{{ session('success') }}',
                timer: 2000,
                showConfirmButton: false,
            });
        </script>
    @endif
@endpush
