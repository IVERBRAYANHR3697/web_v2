@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Crear Usuario</h2>

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="col-md-8 mb-3">
                <label for="idStaff" class="form-label">Seleccionar Personal</label>
                <select name="idStaff" id="idStaff" class="form-control" required>
                    <option value="">-- Seleccionar --</option>
                    @foreach ($staffs->groupBy('departamento.name') as $departamento => $grupo)
                        <optgroup label="{{ $departamento }}">
                            @foreach ($grupo as $s)
                                <option value="{{ $s->id }}">
                                    {{ $s->full_name }} ({{ $departamento }})
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>

            <div class="col-md-8 mb-3">
                <label for="role" class="form-label">Rol</label>
                <select name="role" id="role" class="form-control" required>
                    <option value="user">Usuario</option>
                    <option value="comand">Comandante</option>
                    <option value="admin">Administrador</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Guardar</button>
        </form>

    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#idStaff').select2({
                placeholder: "Buscar personal...",
                allowClear: true,
                width: '100%'
            });
        });
    </script>
@endpush
