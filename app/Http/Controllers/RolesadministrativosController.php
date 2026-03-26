<?php

namespace App\Http\Controllers;

use App\Models\Rolesadministrativo;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class RolesadministrativosController extends Controller
{
    public function index()
    {
        $roles = Rolesadministrativo::orderBy('NIS')->paginate(10);

        return view('Rolesadministrativos.index', compact('roles'));
    }

    public function create()
    {
        return view('Rolesadministrativos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'Descripcion' => 'required|string|max:200',
        ]);

        Rolesadministrativo::create($data);

        Alert::success('Muy Bien', 'Rol creado correctamente.');

        return redirect()->route('rolesadministrativos.index');
    }

    public function show(Rolesadministrativo $rolesadministrativo)
    {
        return view('Rolesadministrativos.show', compact('rolesadministrativo'));
    }

    public function edit(Rolesadministrativo $rolesadministrativo)
    {
        return view('Rolesadministrativos.edit', compact('rolesadministrativo'));
    }

    public function update(Request $request, Rolesadministrativo $rolesadministrativo)
    {
        $data = $request->validate([
            'Descripcion' => 'required|string|max:200',
        ]);

        $rolesadministrativo->update($data);

        Alert::info('¡Actualizado!', 'El rol administrativo se ha modificado correctamente.');

        return redirect()->route('rolesadministrativos.index');
    }

    public function destroy(Rolesadministrativo $rolesadministrativo)
    {
        $rolesadministrativo->delete();

        Alert::warning('¡Eliminado!', 'El rol administrativo se ha eliminado correctamente.');

        return redirect()->route('rolesadministrativos.index');
    }
}
