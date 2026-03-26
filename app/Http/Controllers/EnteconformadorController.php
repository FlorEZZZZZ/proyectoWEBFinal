<?php

namespace App\Http\Controllers;

use App\Models\Entecoformadore;
use App\Models\Tiposdocumento;
use App\Models\Rolesadministrativo;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Log;

class EnteconformadorController extends Controller
{
    public function index()
    {
        $enteconformador = Entecoformadore::with([
            'rolesadministrativo',
            'tiposdocumento',
        ])
        ->orderBy('NIS')
        ->paginate(10);

        return view('enteconformador.index', compact('enteconformador'));
    }

    public function create()
    {
        $listaTiposDocumentos = Tiposdocumento::all();
        $listaRoles           = Rolesadministrativo::all();

        return view('enteconformador.create', compact('listaTiposDocumentos', 'listaRoles'));
    }

    public function store(Request $request)
    {
        Log::info('Datos recibidos STORE EnteConformador', $request->all());

        $data = $request->validate([
            'NumDoc'                      => 'required|integer|unique:tbl_entecoformadores,NumDoc',
            'RazonSocial'                 => 'required|string|max:100',
            'Direccion'                   => 'required|string|max:200',
            'Telefono'                    => 'required|string|max:50',
            'CorreoInstitucional'         => 'required|email|max:50',
            'tbl_tiposdocumentos_NIS'     => 'required|integer|exists:tbl_tiposdocumentos,NIS',
            'tbl_rolesadministrativos_NIS' => 'required|integer|exists:tbl_rolesadministrativos,NIS',
        ]);

        $nuevo = Entecoformadore::create($data);

        Log::info('Ente Conformador creado', ['NIS' => $nuevo->NIS]);

        Alert::success('¡Creado!', 'El Ente Conformador se ha registrado correctamente.');

        return redirect()->route('enteconformador.index');
    }

    public function show(Entecoformadore $enteconformador)
    {
        $enteconformador->load(['rolesadministrativo', 'tiposdocumento']);

        return view('enteconformador.show', compact('enteconformador'));
    }

    public function edit(Entecoformadore $enteconformador)
    {
        $listaTiposDocumentos = Tiposdocumento::all();
        $listaRoles           = Rolesadministrativo::all();

        return view('enteconformador.edit', compact('enteconformador', 'listaTiposDocumentos', 'listaRoles'));
    }

    public function update(Request $request, Entecoformadore $enteconformador)
    {
        Log::info('Datos recibidos UPDATE EnteConformador', $request->all());

        $data = $request->validate([
            'NumDoc'                      => 'required|integer|unique:tbl_entecoformadores,NumDoc,' . $enteconformador->NIS . ',NIS',
            'RazonSocial'                 => 'required|string|max:100',
            'Direccion'                   => 'required|string|max:200',
            'Telefono'                    => 'required|string|max:50',
            'CorreoInstitucional'         => 'required|email|max:50',
            'tbl_tiposdocumentos_NIS'     => 'required|integer|exists:tbl_tiposdocumentos,NIS',
            'tbl_rolesadministrativos_NIS' => 'required|integer|exists:tbl_rolesadministrativos,NIS',
        ]);

        $enteconformador->update($data);

        Alert::info('¡Actualizado!', 'El Ente Conformador se ha modificado correctamente.');

        return redirect()->route('enteconformador.index');
    }

    public function destroy(Entecoformadore $enteconformador)
    {
        Log::warning('Ente Conformador eliminado', ['NIS' => $enteconformador->NIS]);

        $enteconformador->delete();

        Alert::warning('¡Eliminado!', 'El Ente Conformador se ha eliminado correctamente.');

        return redirect()->route('enteconformador.index');
    }
}
