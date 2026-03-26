<?php

namespace App\Http\Controllers;

use App\Models\Tiposdocumento;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Log;

class TiposdocumentoController extends Controller
{
    public function index()
    {
        $tipos = Tiposdocumento::paginate(10);

        return view('Tiposdocumento.index', compact('tipos'));
    }

    public function create()
    {
        return view('Tiposdocumento.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'Denominacion'  => 'required|string|max:100|unique:tbl_tiposdocumentos,Denominacion',
            'Observaciones' => 'nullable|string|max:200',
        ]);

        try {
            $tipo = Tiposdocumento::create($data);
            Alert::success('¡Creado!', 'El tipo de documento se ha registrado correctamente.');
            Log::info("Tipo de documento creado: NIS {$tipo->NIS}");
        } catch (\Exception $e) {
            Alert::error('Error', 'No se pudo crear el tipo de documento.');
            Log::error("Error creando tipo de documento: " . $e->getMessage());
        }

        return redirect()->route('tiposdocumento.index');
    }

    public function show(Tiposdocumento $tiposdocumento)
    {
        return view('Tiposdocumento.show', compact('tiposdocumento'));
    }

    public function edit(Tiposdocumento $tiposdocumento)
    {
        return view('Tiposdocumento.edit', compact('tiposdocumento'));
    }

    public function update(Request $request, Tiposdocumento $tiposdocumento)
    {
        $data = $request->validate([
            'Denominacion'  => 'required|string|max:100|unique:tbl_tiposdocumentos,Denominacion,' . $tiposdocumento->NIS . ',NIS',
            'Observaciones' => 'nullable|string|max:200',
        ]);

        try {
            $tiposdocumento->update($data);
            Alert::info('¡Actualizado!', 'El tipo de documento se ha modificado correctamente.');
            Log::info("Tipo de documento actualizado: NIS {$tiposdocumento->NIS}");
        } catch (\Exception $e) {
            Alert::error('Error', 'No se pudo actualizar el tipo de documento.');
            Log::error("Error actualizando tipo de documento: " . $e->getMessage());
        }

        return redirect()->route('tiposdocumento.index');
    }

    public function destroy(Tiposdocumento $tiposdocumento)
    {
        try {
            $nis = $tiposdocumento->NIS;
            $tiposdocumento->delete();
            Alert::warning('¡Eliminado!', 'El tipo de documento se ha eliminado correctamente.');
            Log::warning("Tipo de documento eliminado: NIS {$nis}");
        } catch (\Exception $e) {
            Alert::error('Error', 'No se pudo eliminar el tipo de documento.');
            Log::error("Error eliminando tipo de documento: " . $e->getMessage());
        }

        return redirect()->route('tiposdocumento.index');
    }
}
