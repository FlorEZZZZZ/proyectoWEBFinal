<?php

namespace App\Http\Controllers;

use App\Models\Regionale;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class RegionalesController extends Controller
{
    public function index()
    {
        $regionales = Regionale::orderBy('NIS')->paginate(10);

        return view('Regionales.index', compact('regionales'));
    }

    public function create()
    {
        return view('Regionales.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Codigo'        => 'required|integer',
            'Denominacion'  => 'required|string|max:255',
            'Observaciones' => 'nullable|string',
        ]);

        Regionale::create($validated);

        Alert::success('Muy Bien', 'Regional creada exitosamente.');

        return redirect()->route('regionales.index');
    }

    public function show(Regionale $regionale)
    {
        return view('Regionales.show', compact('regionale'));
    }

    public function edit(Regionale $regionale)
    {
        return view('Regionales.edit', compact('regionale'));
    }

    public function update(Request $request, Regionale $regionale)
    {
        $validated = $request->validate([
            'Codigo'        => 'required|integer',
            'Denominacion'  => 'required|string|max:255',
            'Observaciones' => 'nullable|string',
        ]);

        $regionale->update($validated);

        Alert::success('Muy Bien', 'Regional actualizada exitosamente.');

        return redirect()->route('regionales.index');
    }

    public function destroy(Regionale $regionale)
    {
        $regionale->delete();

        Alert::success('Muy Bien', 'Regional eliminada exitosamente.');

        return redirect()->route('regionales.index');
    }
}
