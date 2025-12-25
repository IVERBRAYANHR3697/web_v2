@extends('layouts.app')

@section('content')
    <div class="col-md-8">
        <h4>EDITAR PERSONAL</h4>
    </div>

    <div class="card">
        <div class="card-body">
            <h3 class="card-title">EDITAR DATOS </h3>
            <p class="mb-2">Modifica los campos necesarios.</p>
        </div>

        <div class="card-body">
            <form class="row g-3" action="{{ route('departamento.update', $oficial->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Select Grado --}}
                <div class="col-md-2">
                    <label for="grade" class="form-label">GRADO</label>
                    <select id="grade" name="grade" class="form-select" required>
                        <option value="">SELECCIONAR...</option>
                        @foreach ($grados as $grado)
                            <option value="{{ $grado }}"
                                {{ old('grade', $oficial->grade) == $grado ? 'selected' : '' }}>
                                {{ $grado }}
                            </option>
                        @endforeach
                    </select>
                    @error('grade')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Select Arma --}}
                <div class="col-md-3">
                    <label for="arma" class="form-label">ARMA</label>
                    <select id="arma" name="arma_id" class="form-select">
                        <option value="" {{ old('arma_id', $oficial->arma_id) ? '' : 'selected' }}>SELECCIONAR...
                        </option>
                        @foreach ($armas as $arm)
                            <option value="{{ $arm->id }}"
                                {{ old('arma_id', $oficial->arma_id) == $arm->id ? 'selected' : '' }}>
                                {{ $arm->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('arma_id')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>


                {{-- Select Especialidad --}}
                <div class="col-md-3">
                    <label for="especialidad_id" class="form-label">ESPECIALIDAD</label>
                    <select id="especialidad_id" name="especialidad_id" class="form-select">
                        <option value="">SELECCIONAR...</option>
                        @foreach ($especialidades as $esp)
                            <option value="{{ $esp->id }}"
                                {{ old('especialidad_id', $oficial->especialidad_id) == $esp->id ? 'selected' : '' }}>
                                {{ $esp->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('especialidad_id')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>


                {{-- Select Departamento --}}
                <div class="col-md-4">
                    <label for="department" class="form-label">DEPTOS/REPARTICIONES</label>
                    <select id="department" name="department" class="form-select" required>
                        <option value="" disabled>SELECCIONAR...</option>
                        @foreach ($departamentos as $dep)
                            <option value="{{ $dep->id }}"
                                {{ old('department', $oficial->departamento_id) == $dep->id ? 'selected' : '' }}>
                                {{ $dep->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="seccion_id" class="form-label">SECCIÓN</label>
                    <select id="seccion_id" name="seccion_id" class="form-select">
                        <option value="">SELECCIONAR...</option>
                        @foreach ($secciones as $s)
                            <option value="{{ $s->id }}"
                                {{ old('seccion_id', $oficial->seccion_id) == $s->id ? 'selected' : '' }}>
                                {{ $s->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('seccion_id')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>


                {{-- CI Militar --}}
                <div class="col-md-3">
                    <label for="cimilitar" class="form-label">C. M.</label>
                    <input type="text" class="form-control" id="cimilitar" name="cimilitar"
                        value="{{ old('cimilitar', $oficial->cimilitar) }}" required autocomplete="off" spellcheck="false">
                    @error('cimilitar')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nombre --}}
                <div class="col-md-3">
                    <label for="name" class="form-label">NOMBRE</label>
                    <input type="text" class="form-control" id="name" name="name"
                        value="{{ old('name', $oficial->name) }}" required>
                    @error('name')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Apellido paterno --}}
                <div class="col-md-3">
                    <label for="pat_surname" class="form-label">AP. PATERNO</label>
                    <input type="text" class="form-control" id="pat_surname" name="pat_surname"
                        value="{{ old('pat_surname', $oficial->pat_surname) }}">
                    @error('pat_surname')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Apellido materno --}}
                <div class="col-md-3">
                    <label for="mat_surname" class="form-label">AP. MATERNO</label>
                    <input type="text" class="form-control" id="mat_surname" name="mat_surname"
                        value="{{ old('mat_surname', $oficial->mat_surname) }}">
                    @error('mat_surname')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Botones --}}
                <div class="row justify-content-end mt-3">
                    <div class="col-auto">
                        <button type="submit" class="btn btn-success">ACTUALIZAR PERSONAL</button>
                    </div>
                    <div class="col-auto">
                        <a href="#" onclick="history.back(); return false;" class="btn btn-danger">CANCELAR</a>
                    </div>
                </div>

            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const armaSel = document.getElementById('arma');
            const espSel = document.getElementById('especialidad_id');

            function isEmpty(v) {
                return v === '' || v === null;
            }

            function hint(el, msg) {
                if (el.disabled) {
                    el.setAttribute('title', msg);
                } else {
                    el.removeAttribute('title');
                }
            }

            function sync() {
                const armaVal = armaSel ? armaSel.value : '';
                const espVal = espSel ? espSel.value : '';

                if (!isEmpty(armaVal)) {
                    espSel.value = '';
                    espSel.disabled = true;
                    armaSel.disabled = false;
                    hint(espSel, 'Deshabilitado porque seleccionaste un Arma');
                    hint(armaSel, '');
                    return;
                }

                if (!isEmpty(espVal)) {
                    armaSel.value = '';
                    armaSel.disabled = true;
                    espSel.disabled = false;
                    hint(armaSel, 'Deshabilitado porque seleccionaste una Especialidad');
                    hint(espSel, '');
                    return;
                }

                armaSel.disabled = false;
                espSel.disabled = false;
                hint(armaSel, '');
                hint(espSel, '');
            }

            armaSel.addEventListener('change', sync);
            espSel.addEventListener('change', sync);
            sync();
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const depSel = document.getElementById('department');
            const secSel = document.getElementById('seccion_id');

            function resetSecciones() {
                secSel.innerHTML = '<option value="">SELECCIONAR...</option>';
                secSel.disabled = true;
            }

            async function cargarSecciones(depId, selectedId = null) {
                resetSecciones();
                if (!depId) return;

                try {
                    const res = await fetch(`/departamentos/${depId}/secciones`, {
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        }
                    });

                    if (!res.ok) {
                        console.error('Error HTTP', res.status);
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
                        if (selectedId) secSel.value = String(selectedId);
                    } else {
                        const opt = document.createElement('option');
                        opt.value = '';
                        opt.text = '— Sin secciones —';
                        secSel.appendChild(opt);
                        secSel.disabled = false;
                    }
                } catch (e) {
                    console.error(e);
                }
            }

            depSel.addEventListener('change', (e) => {
                cargarSecciones(e.target.value);
            });

            const depInicial = '{{ old('department', $oficial->departamento_id) }}';
            const secInicial = '{{ old('seccion_id', $oficial->seccion_id) }}';
            cargarSecciones(depInicial, secInicial);
        });
    </script>
@endpush
