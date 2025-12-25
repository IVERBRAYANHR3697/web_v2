<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Departamento;
use Illuminate\Http\Request;

class DepartamentoController extends Controller
{
     public function index()
    {
        $departamentos = Departamento::all();
        return view('departamentos.index', compact('departamentos'));
    }

    public function create()
    {
        return view('departamentos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:departamentos,name',
        ]);

        Departamento::create([
            'name' => strtoupper($request->name),
            'status' => $request->status ?? 1,
        ]);

        return redirect()->route('departamentos.index')->with('success', 'Departamento creado correctamente');
    }

    public function edit(Departamento $departamento)
    {
        return view('departamentos.edit', compact('departamento'));
    }

    public function update(Request $request, Departamento $departamento)
    {
        $request->validate([
            'name' => 'required|unique:departamentos,name,' . $departamento->id,
        ]);

        $departamento->update([
            'name' => strtoupper($request->name),
            'status' => $request->status ?? 1,
        ]);

        return redirect()->route('departamentos.index')->with('success', 'Departamento actualizado correctamente');
    }
}
