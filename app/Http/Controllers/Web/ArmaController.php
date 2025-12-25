<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Arma;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArmaController extends Controller
{
      public function index()
    {
        return response()->json(
            Arma::orderBy('nombre')->get(['id','nombre'])
        );
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'nombre' => 'required|string|max:100|unique:especialidades,nombre'
        ]);
        return response()->json(Arma::create($data), 201);
    }

    public function update(Request $r, Arma $arma)
    {
        $data = $r->validate([
            'nombre' => [
                'required','string','max:100',
                Rule::unique('armas','nombre')->ignore($arma->id)
            ]
        ]);
        $arma->update($data);
        return response()->json($arma);
    }
}
