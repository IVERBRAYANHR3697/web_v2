<?php

namespace App\Http\ViewComposers;

use Illuminate\View\View;
use App\Models\Departamento;

class DepartamentosComposer
{
    public function compose(View $view)
    {
        $departamentos = Departamento::orderBy('id', 'asc')->get();
        $view->with('departamentos', $departamentos);
    }

}
