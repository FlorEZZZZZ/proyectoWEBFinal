<?php

namespace App\Http\Controllers;

use App\Models\Eps;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;

class EpsController extends Controller
{
    public function index()
    {
        $eps = Eps::orderBy('NIS')->paginate(10);

        return view('eps.index', compact('eps'));
    }

    public function create()
    {
        return view('eps.create');
    }

    public function store(Request $request)
    {
        Log::info('Datos recibidos STORE EPS', $request->all());

        $data = $request->validate([
            'NumDoc'       => 'required|integer|unique:tbl_eps,NumDoc',
            'Denominacion' => 'required|string|max:100',
            'Observaciones' => 'nullable|string|max:200',
        ]);

        $nuevo = Eps::create($data);

        Log::info('EPS creada correctamente', ['NIS' => $nuevo->NIS]);

        Alert::success('¡Creado!', 'La EPS se ha registrado correctamente.');

        return redirect()->route('eps.index');
    }

    public function show(Eps $ep)
    {
        return view('eps.show', compact('ep'));
    }

    public function edit(Eps $ep)
    {
        return view('eps.edit', compact('ep'));
    }

    public function update(Request $request, Eps $ep)
    {
        Log::info('Datos recibidos UPDATE EPS', $request->all());

        $data = $request->validate([
            'NumDoc'       => 'required|integer|unique:tbl_eps,NumDoc,' . $ep->NIS . ',NIS',
            'Denominacion' => 'required|string|max:100',
            'Observaciones' => 'nullable|string|max:200',
        ]);

        $ep->update($data);

        Alert::info('¡Actualizado!', 'La EPS se ha modificado correctamente.');

        return redirect()->route('eps.index');
    }

    public function destroy(Eps $ep)
    {
        $tieneAprendices   = $ep->aprendices()->count();
        $tieneInstructores = $ep->instructores()->count();

        if ($tieneAprendices > 0 || $tieneInstructores > 0) {
            Alert::error('¡Error!', 'No se puede eliminar la EPS porque tiene aprendices o instructores asociados.');
            return redirect()->route('eps.index');
        }

        $ep->delete();

        Alert::warning('¡Eliminado!', 'La EPS se ha eliminado correctamente.');

        return redirect()->route('eps.index');
    }
}
