<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function index()
    {
        $users = User::with('staff.departamento')
            ->leftJoin('staff', 'users.idStaff', '=', 'staff.id')
            ->leftJoin('departamentos', 'staff.departamento_id', '=', 'departamentos.id')
            ->orderBy('departamentos.name')   
            ->orderBy('staff.name')           
            ->select('users.*')               
            ->get();

        return view('users.index', compact('users'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $staffs = Staff::with('departamento')->get();
        return view('users.create', compact('staffs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'idStaff' => 'required|exists:staff,id',
            'role'    => 'required|in:user,comand,admin',
        ]);

        $staff = Staff::findOrFail($request->idStaff);
        $nick  = $staff->nick;

        if (User::where('email', $nick)->exists()) {
            return redirect()->back()
                ->withErrors(['idStaff' => 'Ya existe un usuario con este nombre.']);
        }

        User::create([
            'email'    => $nick,
            'password' => Hash::make($nick),
            'role'     => $request->role,
            'idStaff'  => $staff->id,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Usuario creado correctamente');
    }



    public function resetPassword($id)
    {
        $user = User::with('staff')->findOrFail($id);

        $user->update([
            'password' => Hash::make($user->staff->nick)
        ]);

        return redirect()->route('users.index')->with('success', 'Contraseña restablecida correctamente');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente');
    }
}
