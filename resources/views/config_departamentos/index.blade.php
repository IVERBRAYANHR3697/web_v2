@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('plantilla/plugins/src/sweetalerts2/sweetalerts2.css') }}">
    <link href="{{ asset('plantilla/assets/css/light/scrollspyNav.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('plantilla/plugins/css/light/sweetalerts2/custom-sweetalert.css') }}" rel="stylesheet"
        type="text/css">
    <link href="{{ asset('plantilla/assets/css/dark/scrollspyNav.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('plantilla/plugins/css/dark/sweetalerts2/custom-sweetalert.css') }}" rel="stylesheet"
        type="text/css">

    {{-- Select2 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('content')
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h3 class="mb-0">CONFIGURACIÓN DE DPTO-REPARTICIÓN</h3>
        </div>

        {{-- Departamento --}}
        <div class="mb-3">
            <label for="departamento" class="form-label">SELECCIONAR:</label>
            <select id="departamento" class="form-select">
                <option value="">-- SELECCIONAR --</option>
                @foreach ($departamentos as $dep)
                    <option value="{{ $dep->id }}">{{ $dep->name }}</option>
                @endforeach
            </select>
        </div>

        <h5 id="departamentoSeleccionado" class="text-primary mb-3"></h5>

        <form id="configForm">
            @csrf
            <input type="hidden" name="departamento_id" id="departamento_id">

            <div class="mb-3">
                <label class="form-label">TITULO GENERAL</label>
                <input type="text" name="titulo_general" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">TITULO TABLA 1</label>
                <input type="text" name="titulo_tabla_1" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">TITULO TABLA 2</label>
                <input type="text" name="titulo_tabla_2" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">TITULO TABLA 3</label>
                <input type="text" name="titulo_tabla_3" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">COMANDANTE</label>
                <select id="comandante_select" class="form-control"></select>
                <input type="hidden" name="staff_general" id="staff_general">
                <small class="text-muted">
                    Se guardará el nombre en el campo comandante.
                </small>
            </div>

            <button type="submit" class="btn btn-primary">Guardar</button>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('plantilla/assets/js/scrollspyNav.js') }}"></script>
    <script src="{{ asset('plantilla/plugins/src/sweetalerts2/sweetalerts2.min.js') }}"></script>
    <script src="{{ asset('plantilla/plugins/src/sweetalerts2/custom-sweetalert.js') }}"></script>


    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.full.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const $sel = $('#comandante_select');
            const hidden = document.getElementById('staff_general');
            const form = document.getElementById('configForm');

            $sel.select2({
                placeholder: '— Selecciona comandante —',
                allowClear: true,
                width: '100%'
            });

            async function cargarComandantes(depId, preselectText = null) {
                $sel.empty().trigger('change');
                hidden.value = preselectText || '';
                $sel.append(new Option('', '', false, false));

                try {
                    const base = "{{ route('config.staffElegibles') }}";
                    const baseAbs = new URL(base, window.location.origin).href;
                    const url = depId ? `${baseAbs}?departamento_id=${encodeURIComponent(depId)}` : baseAbs;

                    const resp = await fetch(url, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });

                    if (!resp.ok) {
                        const text = await resp.text();
                        console.error('Respuesta no OK', resp.status, text);
                        throw new Error(`Error ${resp.status} al cargar elegibles`);
                    }

                    const data = await resp.json();

                    data.forEach(item => {
                        const opt = new Option(item.text, item.id, false, false);
                        $sel.append(opt);
                    });

                    if (preselectText) {
                        const match = data.find(x => x.text === preselectText);
                        if (match) {
                            $sel.val(match.id).trigger('change');
                        } else {
                            const temp = new Option(preselectText, preselectText, true, true);
                            $sel.append(temp).trigger('change');
                        }
                    } else {
                        $sel.val(null).trigger('change');
                    }
                } catch (e) {
                    console.error('Error cargando elegibles', e);
                }
            }


            $sel.on('select2:select', function(e) {
                hidden.value = e.params.data.text || '';
            });
            $sel.on('select2:clear', function() {
                hidden.value = '';
            });

            document.getElementById('departamento').addEventListener('change', async function() {
                const id = this.value;
                document.getElementById('departamento_id').value = id;
                document.getElementById('departamentoSeleccionado').textContent = this.options[this
                    .selectedIndex]?.text || '';

                form.reset();
                hidden.value = '';
                $sel.val(null).trigger('change');

                if (!id) return;

                const confResp = await fetch(`/config-departamentos/${id}`);
                const conf = await confResp.json();
                if (conf) {
                    for (const [key, value] of Object.entries(conf)) {
                        if (form.elements[key]) form.elements[key].value = value ?? '';
                    }
                }

                const textoGuardado = conf?.staff_general ?? null;
                await cargarComandantes(id, textoGuardado);
            });

            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                const formData = new FormData(form);

                try {
                    const resp = await fetch('{{ route('config.store') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: formData
                    });
                    const data = await resp.json();
                    if (!resp.ok) throw new Error(data?.message || 'Error al guardar');

                    Swal.fire({
                        icon: 'success',
                        title: '¡Guardado!',
                        text: data.message || 'Datos guardados correctamente.',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '/dashboard';
                    });
                } catch (err) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: err.message || 'Ocurrió un problema al guardar los datos.'
                    });
                }
            });

            const depSelect = document.getElementById('departamento');
            if (depSelect.value) depSelect.dispatchEvent(new Event('change'));
        });
    </script>
@endpush
