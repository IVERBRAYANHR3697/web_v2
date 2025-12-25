<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Arma;
use App\Models\Departamento;
use App\Models\Staff;
use App\Models\Especialidad;
use App\Models\Seccion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function oficiales($departamento)
    {
        $nombre_departamento = Departamento::findOrFail($departamento);

        $staffs = Staff::where('departamento_id', $departamento)
            ->orderByGrade()
            ->with(['especialidad', 'arma']) 
            ->get();
        return view('oficiales.index', compact('nombre_departamento', 'staffs'));
    }

    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departamentos = Departamento::orderBy('id', 'asc')->get();
        $especialidades = Especialidad::orderBy('nombre')->get(['id','nombre']); 
        $armas = Arma::orderBy('nombre')->get(['id','nombre']); 


        return view('oficiales.create', compact('departamentos', 'armas', 'especialidades'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'grade'        => 'required|string|max:50',
            'cimilitar'    => 'required|max:100|unique:staff,cimilitar',
            'name'         => 'required|string|max:100',
            'pat_surname'  => 'nullable|string|max:100',
            'mat_surname'  => 'nullable|string|max:100',
            'department'   => 'required|integer|exists:departamentos,id',
            'seccion_id'    => 'nullable|integer|exists:secciones,id',
            'especialidad_id' => 'nullable|integer|exists:especialidades,id',
            'arma' => 'nullable|integer|exists:armas,id',
            'rango'        => 'nullable|string|max:100', 
        ], [
            'grade.required'        => 'El campo grado es obligatorio.',
            'name.required'         => 'El campo nombre es obligatorio.',
            'cimilitar.required'    => 'El campo cedula militar es obligatorio.',
            'cimilitar.unique'    => 'Ya existe un oficial registrado con esa cédula militar.',
            'pat_surname.string'    => 'El apellido paterno debe ser texto.',
            'mat_surname.string'    => 'El apellido materno debe ser texto.',
            'department.required'   => 'El campo departamento es obligatorio.',
            'especialidad_id.exists'=> 'La especialidad seleccionada no es válida.',
            'arma.exists'=> 'El arma seleccionada no es válida.',
        ]);

        if (!empty($validatedData['seccion_id'])) {
            $ok = \App\Models\Seccion::where('id', $validatedData['seccion_id'])
                ->where('departamento_id', $validatedData['department'])
                ->exists();
            if (!$ok) {
                return back()
                    ->withErrors(['seccion_id' => 'La sección no pertenece al departamento seleccionado.'])
                    ->withInput();
            }
        }


        $staff = new Staff();
        $staff->grade            = $validatedData['grade'];
        $staff->cimilitar        = strtoupper($validatedData['cimilitar']);
        $staff->name             = strtoupper($validatedData['name']);
        $staff->pat_surname      = $validatedData['pat_surname'] ? strtoupper($validatedData['pat_surname']) : null;
        $staff->mat_surname      = $validatedData['mat_surname'] ? strtoupper($validatedData['mat_surname']) : null;
        $staff->departamento_id  = $validatedData['department'];
        $staff->seccion_id      = $validatedData['seccion_id'] ?? null;
        $staff->especialidad_id  = $validatedData['especialidad_id'] ?? null;
        $staff->arma_id  = $validatedData['arma'] ?? null;
        $staff->rango = $validatedData['rango'] ?? null; 
        $staff->save();

        return redirect()->route('departamento.oficiales', ['departamento' => $request->department])
            ->with('success', 'Personal registrado correctamente.');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($departamento, $id)
    {
        $nombre_departamento = Departamento::findOrFail($departamento);
        $oficial       = Staff::with('especialidad', 'arma')->findOrFail($id);
        $departamentos = Departamento::orderBy('id', 'asc')->get();
        $especialidades = Especialidad::orderBy('nombre')->get(['id','nombre']);
        $armas = Arma::orderBy('nombre')->get(['id','nombre']);

        $secciones = Seccion::where('departamento_id', $oficial->departamento_id)
        ->orderBy('name')->get(['id','name']);


        $grados = [
            "GRAL. DIV.",
            "GRAL. BRIG.",
            "GRAL. EJTO.",
            "GRAL.",
            "CNL.",
            "TCNL.",
            "MY.",
            "CAP.",
            "TTE.",
            "SBTTE.",
            "SOF. MAESTRE",
            "SOF. MY.",
            "SOF. 1RO.",
            "SOF. 2DO.",
            "SOF. INCL.",
            "SGTO. 1RO.",
            "SGTO. 2DO.",
            "SGTO. INCL.",
            "TEC. V",
            "TEC. IV",
            "TEC. III",
            "TEC. II",
            "TEC. I",
            "ADM. V",
            "ADM. IV",
            "ADM. III",
            "ADM. II",
            "ADM. I",
            "PROF. V",
            "PROF. IV",
            "PROF. III",
            "PROF. II",
            "PROF. I",
            "APAD. V",
            "APAD. IV",
            "APAD. III",
            "APAD. II",
            "APAD. I"
        ];

        return view('oficiales.edit', compact(
            'oficial',
            'nombre_departamento',
            'departamentos',
            'armas',
            'grados',
            'especialidades',
            'secciones'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'grade'       => 'required|string|max:50',
            'cimilitar'   => [
                'required',
                'max:100',
                Rule::unique('staff', 'cimilitar')->ignore($id),
            ],
            'name'        => 'required|string|max:100',
            'pat_surname' => 'nullable|string|max:100',
            'mat_surname' => 'nullable|string|max:100',
            'department'  => 'required|integer|exists:departamentos,id',
            'especialidad_id' => 'nullable|integer|exists:especialidades,id',
            'arma_id' => 'nullable|integer|exists:armas,id',
            'seccion_id'  => 'nullable|integer|exists:secciones,id',
            'rango'        => 'nullable|string|max:100', 
        ], [
            'grade.required'      => 'El campo grado es obligatorio.',
            'name.required'       => 'El campo nombre es obligatorio.',
            'cimilitar.required'  => 'El campo cédula militar es obligatorio.',
            'cimilitar.unique'    => 'Ya existe un oficial registrado con esa cédula militar.',
            'pat_surname.string'  => 'El apellido paterno debe ser texto.',
            'mat_surname.string'  => 'El apellido materno debe ser texto.',
            'department.required' => 'El campo departamento es obligatorio.',
            'especialidad_id.exists'=> 'La especialidad seleccionada no es válida.',
            'arma_id.exists'=> 'El arma seleccionada no es válida.',
        ]);

        if (!empty($validatedData['seccion_id'])) {
            $ok = \App\Models\Seccion::where('id', $validatedData['seccion_id'])
                ->where('departamento_id', $validatedData['department'])
                ->exists();
            if (!$ok) {
                return back()
                    ->withErrors(['seccion_id' => 'La sección no pertenece al departamento seleccionado.'])
                    ->withInput();
            }
        }


        $staff = Staff::findOrFail($id);
        $staff->grade           = $validatedData['grade'];
        $staff->name            = strtoupper($validatedData['name']);
        $staff->cimilitar       = strtoupper($validatedData['cimilitar']);
        $staff->pat_surname     = $validatedData['pat_surname'] ? strtoupper($validatedData['pat_surname']) : null;
        $staff->mat_surname     = $validatedData['mat_surname'] ? strtoupper($validatedData['mat_surname']) : null;
        $staff->departamento_id = $validatedData['department'];
        $staff->seccion_id      = $validatedData['seccion_id'] ?? null;
        $staff->especialidad_id = $validatedData['especialidad_id'] ?? null;
        $staff->arma_id = $validatedData['arma_id'] ?? null;
        $staff->rango = $validatedData['rango'] ?? null; 
        $staff->save();

        return redirect()
            ->route('departamento.oficiales', ['departamento' => $request->department])
            ->with('success', 'Personal actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $staff = Staff::findOrFail($id);
        $staff->delete();

        return redirect()->back()->with('success', 'Personal eliminado correctamente.');
    }
}
