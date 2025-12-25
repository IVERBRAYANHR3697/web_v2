@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-body">
            <h4>Editar Departamento</h4>
            <form action="{{ route('departamentos.update', $departamento->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Nombre del Departamento</label>
                    <input type="text" name="name" id="name" 
                           class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $departamento->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">Actualizar</button>
                <a href="{{ route('departamentos.index') }}" class="btn btn-danger">Cancelar</a>
            </form>
        </div>
    </div>
@endsection
