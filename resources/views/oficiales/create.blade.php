@extends('layouts.app')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h4 class="m-0">CREAR UN NUEVO PERSONAL</h4>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary" id="btnOpenArm">
                Crear arma
            </button>
            <button type="button" class="btn btn-outline-primary" id="btnOpenEsp">
                Crear especialidad
            </button>
        </div>
    </div>



    <div class="card">
        <div class="card-body">
            <h3 class="card-title">DATOS</h3>
            <p class="mb-2">Llena los campos con los datos correctos.</p>
        </div>

        <div class="card-body">
            <form class="row g-3" action="{{ route('departamento.store') }}" method="POST">
                @csrf

                {{-- Select Grado --}}
                <div class="col-md-3">
                    <label for="grade" class="form-label">GRADO</label>
                    <select id="grade" name="grade" class="form-select" required>
                        <option value="" disabled {{ old('grade') ? '' : 'selected' }}>SELECCIONAR...</option>
                        @foreach (['GRAL. DIV.', 'GRAL. BRIG.', 'GRAL. EJTO.', 'GRAL.', 'CNL.', 'TCNL.', 'MY.', 'CAP.', 'TTE.',  'SBTTE.', 'SOF. MAESTRE', 'SOF. MY.', 'SOF. 1RO.', 'SOF. 2DO.', 'SOF. INCL.', 'SGTO. 1RO.', 'SGTO. 2DO.', 'SGTO. INCL.', 'TEC. V', 'TEC. IV', 'TEC. III', 'TEC. II', 'TEC. I', 'ADM. V', 'ADM. IV', 'ADM. III', 'ADM. II', 'ADM. I', 'PROF. V', 'PROF. IV', 'PROF. III', 'PROF. II', 'PROF. I', 'APAD. V', 'APAD. IV', 'APAD. III', 'APAD. II', 'APAD. I'] as $g)
                            <option value="{{ $g }}" {{ old('grade') == $g ? 'selected' : '' }}>
                                {{ $g }}</option>
                        @endforeach
                    </select>
                    @error('grade')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="arma" class="form-label">ARMA</label>
                    <select id="arma" name="arma" class="form-select">
                        <option value="" {{ old('arma') ? '' : 'selected' }}>SELECCIONAR...</option>
                        @foreach ($armas as $arm)
                            <option value="{{ $arm->id }}" {{ old('arma') == $arm->id ? 'selected' : '' }}>
                                {{ $arm->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('arma')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>



                <div class="col-md-3">
                    <label for="especialidad_id" class="form-label">ESPECIALIDAD</label>
                    <select id="especialidad_id" name="especialidad_id" class="form-select">
                        <option value="" {{ old('especialidad_id') ? '' : 'selected' }}>SELECCIONAR...</option>
                        @foreach ($especialidades as $esp)
                            <option value="{{ $esp->id }}"
                                {{ old('especialidad_id') == $esp->id ? 'selected' : '' }}>
                                {{ $esp->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('especialidad_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>


                <div class="col-md-5">
                    <label for="department" class="form-label">DPTOS/REPARTICIONES</label>
                    <select id="department" name="department" class="form-select" required>
                        <option value="" disabled {{ old('department') ? '' : 'selected' }}>SELECCIONAR...</option>
                        @foreach ($departamentos as $dep)
                            <option value="{{ $dep->id }}" {{ old('department') == $dep->id ? 'selected' : '' }}>
                                {{ $dep->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-5">
                    <label for="seccion_id" class="form-label">SECCIÓN</label>
                    <select id="seccion_id" name="seccion_id" class="form-select" disabled>
                        <option value="" selected>SELECCIONAR...</option>
                    </select>
                    @error('seccion_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>



                <div class="col-md-3">
                    <label for="cimilitar" class="form-label">C. M.</label>
                    <input type="text" class="form-control" id="cimilitar" name="cimilitar" placeholder="Ej:(12122323)"
                        value="{{ old('cimilitar') }}" required autocomplete="off" spellcheck="false">
                    @error('cimilitar')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>


                <div class="col-md-3">
                    <label for="name" class="form-label">NOMBRE</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                        name="name" placeholder="Ej:(Juan)" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                <div class="col-md-3">
                    <label for="pat_surname" class="form-label">AP. PATERNO</label>
                    <input type="text" class="form-control @error('pat_surname') is-invalid @enderror" id="pat_surname"
                        name="pat_surname" placeholder="Ej:(Solis)" value="{{ old('pat_surname') }}">
                    @error('pat_surname')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                <div class="col-md-3">
                    <label for="mat_surname" class="form-label">AP. MATERNO</label>
                    <input type="text" class="form-control @error('mat_surname') is-invalid @enderror" id="mat_surname"
                        name="mat_surname" placeholder="Ej:(Quino)" value="{{ old('mat_surname') }}">
                    @error('mat_surname')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Botones --}}
                <div class="row justify-content-end mt-3">
                    <div class="col-auto">
                        <button type="submit" class="btn btn-success">GUARDAR PERSONAL</button>
                    </div>
                    <div class="col-auto">
                        <a href="#" onclick="history.back(); return false;" class="btn btn-danger">CANCELAR</a>
                    </div>
                </div>

            </form>
        </div>
    </div>

    {{-- Modal Especialidades --}}
    <div class="modal fade" id="modalEsp" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Gestión de especialidades</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="formEsp" class="row g-2 align-items-end mb-3">
                        @csrf
                        <input type="hidden" id="esp_id">
                        <div class="col-md-8">
                            <label class="form-label">Nombre de la especialidad</label>
                            <input type="text" id="esp_nombre" class="form-control" maxlength="100" required
                                autocomplete="off">
                        </div>
                        <div class="col-md-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-fill" id="esp_submit">Guardar</button>
                            <button type="button" class="btn btn-secondary" id="esp_cancel" hidden>Cancelar
                                edición</button>
                        </div>
                        <div class="col-12">
                            <div class="alert alert-danger d-none mt-2" id="esp_error"></div>
                            <div class="alert alert-success d-none mt-2" id="esp_ok"></div>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th style="width:90px">ID</th>
                                    <th>Nombre</th>
                                    <th style="width:120px">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="esp_tbody">
                                @foreach ($especialidades as $esp)
                                    <tr data-id="{{ $esp->id }}">
                                        <td>{{ $esp->id }}</td>
                                        <td class="esp-nombre">{{ $esp->nombre }}</td>
                                        <td>
                                            <button type="button"
                                                class="btn btn-sm btn-outline-secondary esp-edit">Editar</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                </div>

            </div>
        </div>
    </div>

    {{-- Modal Armas --}}
    <div class="modal fade" id="modalArm" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Gestión de armas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="formArm" class="row g-2 align-items-end mb-3">
                        @csrf
                        <input type="hidden" id="arm_id">
                        <div class="col-md-8">
                            <label class="form-label">Nombre del arma</label>
                            <input type="text" id="arm_nombre" class="form-control" maxlength="100" required
                                autocomplete="off">
                        </div>
                        <div class="col-md-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-fill" id="arm_submit">Guardar</button>
                            <button type="button" class="btn btn-secondary" id="arm_cancel" hidden>Cancelar
                                edición</button>
                        </div>
                        <div class="col-12">
                            <div class="alert alert-danger d-none mt-2" id="arm_error"></div>
                            <div class="alert alert-success d-none mt-2" id="arm_ok"></div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th style="width:90px">ID</th>
                                    <th>Nombre</th>
                                    <th style="width:120px">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="arm_tbody">
                                @foreach ($armas as $arm)
                                    {{-- Si $armas es colección con id/nombre --}}
                                    @if (is_object($arm))
                                        <tr data-id="{{ $arm->id }}">
                                            <td>{{ $arm->id }}</td>
                                            <td class="arm-nombre">{{ $arm->nombre }}</td>
                                            <td>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-secondary arm-edit">Editar</button>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                </div>

            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btnOpen = document.getElementById('btnOpenEsp');
            const modalEl = document.getElementById('modalEsp');
            const modal = new bootstrap.Modal(modalEl);

            const form = document.getElementById('formEsp');
            const inputId = document.getElementById('esp_id');
            const inputNombre = document.getElementById('esp_nombre');
            const btnCancel = document.getElementById('esp_cancel');
            const errorBox = document.getElementById('esp_error');
            const okBox = document.getElementById('esp_ok');
            const tbody = document.getElementById('esp_tbody');

            const select = document.getElementById('especialidad_id');
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');


            btnOpen.addEventListener('click', () => {
                resetFormEsp();
                modal.show();
            });

            tbody.addEventListener('click', (e) => {
                if (!e.target.classList.contains('esp-edit')) return;
                const tr = e.target.closest('tr');
                const id = tr.dataset.id;
                const nombre = tr.querySelector('.esp-nombre').textContent.trim();

                inputId.value = id;
                inputNombre.value = nombre;
                btnCancel.hidden = false;
                errorBox.classList.add('d-none');
                okBox.classList.add('d-none');
            });


            btnCancel.addEventListener('click', resetFormEsp);

            function resetFormEsp() {
                inputId.value = '';
                inputNombre.value = '';
                btnCancel.hidden = true;
                errorBox.classList.add('d-none');
                okBox.classList.add('d-none');
                form.reset();
            }


            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                errorBox.classList.add('d-none');
                okBox.classList.add('d-none');

                const id = inputId.value.trim();
                const nombre = inputNombre.value.trim();
                if (!nombre) return;

                const url = id ? `/especialidades/${id}` : `/especialidades`;
                const method = id ? 'PUT' : 'POST';

                try {
                    const res = await fetch(url, {
                        method,
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify({
                            nombre
                        })
                    });

                    const data = await res.json();

                    if (!res.ok) {
                        const msg = data?.message || data?.errors?.nombre?.[0] || 'Error al guardar';
                        errorBox.textContent = msg;
                        errorBox.classList.remove('d-none');
                        return;
                    }


                    upsertRow(data.id, data.nombre);

                    upsertSelectOption(data.id, data.nombre);

                    okBox.textContent = id ? 'Especialidad actualizada' : 'Especialidad creada';
                    okBox.classList.remove('d-none');
                    if (!id) inputNombre.value = '';

                } catch (err) {
                    errorBox.textContent = 'Error de red';
                    errorBox.classList.remove('d-none');
                }
            });

            function upsertRow(id, nombre) {
                let tr = tbody.querySelector(`tr[data-id="${id}"]`);
                if (!tr) {
                    tr = document.createElement('tr');
                    tr.dataset.id = id;
                    tr.innerHTML = `
        <td>${id}</td>
        <td class="esp-nombre"></td>
        <td><button type="button" class="btn btn-sm btn-outline-secondary esp-edit">Editar</button></td>
      `;

                    tbody.appendChild(tr);
                }
                tr.querySelector('.esp-nombre').textContent = nombre;
            }

            function upsertSelectOption(id, nombre) {
                let opt = select.querySelector(`option[value="${id}"]`);
                if (!opt) {
                    opt = document.createElement('option');
                    opt.value = id;
                    select.appendChild(opt);
                }
                opt.text = nombre;
                select.value = String(id);
            }
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const armaSel = document.getElementById('arma');
            const espSel = document.getElementById('especialidad_id');

            function isEmpty(val) {
                return val === null || val === '';
            }

            function explain(el, msg) {
                if (el.disabled) el.setAttribute('title', msg);
                else el.removeAttribute('title');
            }

            function syncMutualExclusion(trigger = null) {
                const armaVal = armaSel.value;
                const espVal = espSel.value;

                if (!isEmpty(armaVal)) {
                    espSel.value = '';
                    espSel.disabled = true;
                    explain(espSel, 'Deshabilitado porque seleccionaste un Arma');
                    armaSel.disabled = false;
                    explain(armaSel, '');
                    return;
                }

                if (!isEmpty(espVal)) {
                    armaSel.value = '';
                    armaSel.disabled = true;
                    explain(armaSel, 'Deshabilitado porque seleccionaste una Especialidad');
                    espSel.disabled = false;
                    explain(espSel, '');
                    return;
                }

                armaSel.disabled = false;
                espSel.disabled = false;
                explain(armaSel, '');
                explain(espSel, '');
            }

            armaSel.addEventListener('change', () => syncMutualExclusion('arma'));
            espSel.addEventListener('change', () => syncMutualExclusion('esp'));

            syncMutualExclusion();
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btnOpenArm = document.getElementById('btnOpenArm');
            const modalArmEl = document.getElementById('modalArm');
            const modalArm = new bootstrap.Modal(modalArmEl);

            const formArm = document.getElementById('formArm');
            const inputArmId = document.getElementById('arm_id');
            const inputArmNombre = document.getElementById('arm_nombre');
            const btnArmCancel = document.getElementById('arm_cancel');
            const armErrorBox = document.getElementById('arm_error');
            const armOkBox = document.getElementById('arm_ok');
            const armTbody = document.getElementById('arm_tbody');

            const armaSelect = document.getElementById('arma');

            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            if (btnOpenArm) {
                btnOpenArm.addEventListener('click', () => {
                    resetFormArm();
                    modalArm.show();
                });
            }

            if (armTbody) {
                armTbody.addEventListener('click', (e) => {
                    if (!e.target.classList.contains('arm-edit')) return;
                    const tr = e.target.closest('tr');
                    const id = tr.dataset.id;
                    const nombre = tr.querySelector('.arm-nombre').textContent.trim();

                    inputArmId.value = id;
                    inputArmNombre.value = nombre;
                    btnArmCancel.hidden = false;
                    armErrorBox.classList.add('d-none');
                    armOkBox.classList.add('d-none');
                });
            }

            if (btnArmCancel) {
                btnArmCancel.addEventListener('click', resetFormArm);
            }

            function resetFormArm() {
                inputArmId.value = '';
                inputArmNombre.value = '';
                btnArmCancel.hidden = true;
                armErrorBox.classList.add('d-none');
                armOkBox.classList.add('d-none');
                formArm.reset();
            }

            if (formArm) {
                formArm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    armErrorBox.classList.add('d-none');
                    armOkBox.classList.add('d-none');

                    const id = inputArmId.value.trim();
                    const nombre = inputArmNombre.value.trim();
                    if (!nombre) return;

                    const url = id ? `/armas/${id}` : `/armas`;
                    const method = id ? 'PUT' : 'POST';

                    try {
                        const res = await fetch(url, {
                            method,
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrf
                            },
                            body: JSON.stringify({
                                nombre
                            })
                        });

                        const data = await res.json();

                        if (!res.ok) {
                            const msg = data?.message || data?.errors?.nombre?.[0] ||
                            'Error al guardar';
                            armErrorBox.textContent = msg;
                            armErrorBox.classList.remove('d-none');
                            return;
                        }

                        upsertArmRow(data.id, data.nombre);
                        upsertArmaSelectOption(data.id, data.nombre);

                        armOkBox.textContent = id ? 'Arma actualizada' : 'Arma creada';
                        armOkBox.classList.remove('d-none');
                        if (!id) inputArmNombre.value = '';

                    } catch (err) {
                        armErrorBox.textContent = 'Error de red';
                        armErrorBox.classList.remove('d-none');
                    }
                });
            }

            function upsertArmRow(id, nombre) {
                if (!armTbody) return;
                let tr = armTbody.querySelector(`tr[data-id="${id}"]`);
                if (!tr) {
                    tr = document.createElement('tr');
                    tr.dataset.id = id;
                    tr.innerHTML = `
                <td>${id}</td>
                <td class="arm-nombre"></td>
                <td><button type="button" class="btn btn-sm btn-outline-secondary arm-edit">Editar</button></td>
            `;
                    armTbody.appendChild(tr);
                }
                tr.querySelector('.arm-nombre').textContent = nombre;
            }

            function upsertArmaSelectOption(id, nombre) {
                if (!armaSelect) return;
                let opt = armaSelect.querySelector(`option[value="${id}"]`);
                if (!opt) {
                    opt = document.createElement('option');
                    opt.value = id;
                    armaSelect.appendChild(opt);
                }
                opt.text = nombre;
                armaSelect.value = String(id);

                const changeEvent = new Event('change', {
                    bubbles: true
                });
                armaSelect.dispatchEvent(changeEvent);
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const depSel = document.getElementById('department');
            const secSel = document.getElementById('seccion_id');

            function resetSecciones() {
                secSel.innerHTML = '<option value="">SELECCIONAR...</option>';
                secSel.value = '';
                secSel.disabled = true;
                secSel.setAttribute('title', 'Seleccione primero un Departamento');
            }

            async function cargarSecciones(depId) {
                resetSecciones();
                if (!depId) return;

                try {
                    const res = await fetch(`/departamentos/${depId}/secciones`, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });

                    if (!res.ok) {
                        console.error('HTTP error', res.status);
                        return;
                    }

                    const data = await res.json();
                    const items = Array.isArray(data?.secciones) ? data.secciones : [];

                    if (items.length) {
                        items.forEach(s => {
                            const opt = document.createElement('option');
                            opt.value = s.id;
                            opt.text = s.name;
                            secSel.appendChild(opt);
                        });
                        secSel.disabled = false;
                        secSel.removeAttribute('title');
                    } else {
                        const opt = document.createElement('option');
                        opt.value = '';
                        opt.text = '— Sin secciones —';
                        secSel.appendChild(opt);
                    }
                } catch (e) {
                    console.error(e);
                }
            }

            depSel.addEventListener('change', (e) => {
                cargarSecciones(e.target.value);
            });

            @if (old('department'))
                cargarSecciones('{{ old('department') }}').then(() => {
                    const oldSec = '{{ old('seccion_id') }}';
                    if (oldSec) secSel.value = oldSec;
                });
            @else
                resetSecciones();
            @endif
        });
    </script>
@endpush
