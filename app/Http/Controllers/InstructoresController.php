<?php

namespace App\Http\Controllers;

use App\Models\Eps;
use App\Models\Instructore;
use App\Models\Rolesadministrativo;
use App\Models\Tiposdocumento;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class InstructoresController extends Controller
{
    public function index()
    {
        $instructores = Instructore::with([
            'tiposdocumento',
            'eps',
            'rolesadministrativo',
        ])
        ->orderBy('NIS')
        ->paginate(10);

        return view('Instructores.index', compact('instructores'));
    }

    public function create()
    {
        $tiposdoc   = Tiposdocumento::all();
        $listaEps   = Eps::all();
        $listaRoles = Rolesadministrativo::all();

        return view('Instructores.create', compact('tiposdoc', 'listaEps', 'listaRoles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'NumDoc'                       => 'required|integer|unique:tbl_instructores,NumDoc',
            'Nombres'                      => 'required|string|max:100',
            'Apellidos'                    => 'required|string|max:100',
            'Direccion'                    => 'required|string|max:200',
            'Telefono'                     => 'required|string|max:50',
            'CorreoInstitucional'          => 'required|email|max:50',
            'CorreoPersonal'               => 'required|email|max:50',
            'Sexo'                         => 'required|integer|in:1,2',
            'FechaNac'                     => 'required|date',
            'tbl_tiposdocumentos_NIS'      => 'required|integer|exists:tbl_tiposdocumentos,NIS',
            'tbl_eps_NIS'                  => 'required|integer|exists:tbl_eps,NIS',
            'tbl_rolesadministrativos_NIS' => 'required|integer|exists:tbl_rolesadministrativos,NIS',
        ]);

        Instructore::create($data);

        Alert::success('¡Creado!', 'El instructor se ha registrado correctamente.');

        return redirect()->route('instructores.index');
    }

    public function show(Instructore $instructore)
    {
        $instructore->load(['tiposdocumento', 'eps', 'rolesadministrativo']);

        return view('Instructores.show', ['instructor' => $instructore]);
    }

    public function edit(Instructore $instructore)
    {
        $tiposdoc   = Tiposdocumento::all();
        $listaEps   = Eps::all();
        $listaRoles = Rolesadministrativo::all();

        return view('Instructores.edit', [
            'instructor' => $instructore,
            'tiposdoc'   => $tiposdoc,
            'listaEps'   => $listaEps,
            'listaRoles' => $listaRoles,
        ]);
    }

    public function update(Request $request, Instructore $instructore)
    {
        $data = $request->validate([
            'NumDoc'                       => 'required|integer|unique:tbl_instructores,NumDoc,' . $instructore->NIS . ',NIS',
            'Nombres'                      => 'required|string|max:100',
            'Apellidos'                    => 'required|string|max:100',
            'Direccion'                    => 'required|string|max:200',
            'Telefono'                     => 'required|string|max:50',
            'CorreoInstitucional'          => 'required|email|max:50',
            'CorreoPersonal'               => 'required|email|max:50',
            'Sexo'                         => 'required|integer|in:1,2',
            'FechaNac'                     => 'required|date',
            'tbl_tiposdocumentos_NIS'      => 'required|integer|exists:tbl_tiposdocumentos,NIS',
            'tbl_eps_NIS'                  => 'required|integer|exists:tbl_eps,NIS',
            'tbl_rolesadministrativos_NIS' => 'required|integer|exists:tbl_rolesadministrativos,NIS',
        ]);

        $instructore->update($data);

        Alert::info('¡Actualizado!', 'El instructor se ha modificado correctamente.');

        return redirect()->route('instructores.index');
    }

    public function destroy(Instructore $instructore)
    {
        $instructore->delete();

        Alert::warning('¡Eliminado!', 'El instructor se ha eliminado correctamente.');

        return redirect()->route('instructores.index');
    }
}