<?php

namespace App\Http\Controllers;

use App\Models\Aprendice;
use App\Models\Centrodeformacion;
use App\Models\Eps;
use App\Models\Programasdeformacion;
use App\Models\Tiposdocumento;
use App\Models\Sexo;
use App\Mail\NotificacionAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use RealRashid\SweetAlert\Facades\Alert;

class AprendicesController extends Controller
{
    public function index()
    {
        $aprendices = Aprendice::with([
            'centrodeformacion',
            'eps',
            'programasdeformacion',
            'tiposdocumento',
            'sexo',
        ])
        ->orderBy('NIS')
        ->paginate(10);

        return view('Aprendices.index', compact('aprendices'));
    }

    public function create()
    {
        $centros   = Centrodeformacion::all();
        $listaEps  = Eps::all();
        $programas = Programasdeformacion::all();
        $tiposdoc  = Tiposdocumento::all();
        $sexos     = Sexo::all();

        return view('Aprendices.create', compact(
            'centros',
            'listaEps',
            'programas',
            'tiposdoc',
            'sexos'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'NumDoc'                       => 'required|integer|unique:tbl_aprendices,NumDoc',
            'Nombres'                      => 'required|string|max:100',
            'Apellidos'                    => 'required|string|max:100',
            'Direccion'                    => 'required|string|max:200',
            'Telefono'                     => 'required|string|max:50',
            'CorreoInstitucional'          => 'required|email|max:50',
            'CorreoPersonal'               => 'required|email|max:50',
            'FechaNac'                     => 'required|date',
            'tbl_sexos_NIS'                => 'required|integer|exists:tbl_sexos,NIS',
            'tbl_tiposdocumentos_NIS'      => 'required|integer|exists:tbl_tiposdocumentos,NIS',
            'tbl_programasdeformacion_NIS' => 'required|integer|exists:tbl_programasdeformacion,NIS',
            'tbl_centrodeformacion_NIS'    => 'required|integer|exists:tbl_centrodeformacion,NIS',
            'tbl_eps_NIS'                  => 'required|integer|exists:tbl_eps,NIS',
        ]);

        $validated['Sexo'] = $validated['tbl_sexos_NIS'];

        Aprendice::create($validated);

        // Notificación al administrador
        try {
            Mail::to(config('mail.from.address'))
                ->send(new NotificacionAdmin(
                    titulo: 'Nuevo aprendiz registrado',
                    mensaje: 'Se registró el aprendiz ' . $validated['Nombres'] . ' ' . $validated['Apellidos'],
                    modulo: 'Aprendices',
                ));
        } catch (\Exception $e) {
            // Si el correo falla no interrumpe el flujo
        }

        Alert::success('Muy Bien', 'Aprendiz creado exitosamente.');

        return redirect()->route('aprendices.index');
    }

    public function show(Aprendice $aprendice)
    {
        $aprendice->load([
            'centrodeformacion',
            'eps',
            'programasdeformacion',
            'tiposdocumento',
            'sexo',
        ]);

        return view('Aprendices.show', compact('aprendice'));
    }

    public function edit(Aprendice $aprendice)
    {
        $centros   = Centrodeformacion::all();
        $listaEps  = Eps::all();
        $programas = Programasdeformacion::all();
        $tiposdoc  = Tiposdocumento::all();
        $sexos     = Sexo::all();

        return view('Aprendices.edit', compact(
            'aprendice',
            'centros',
            'listaEps',
            'programas',
            'tiposdoc',
            'sexos'
        ));
    }

    public function update(Request $request, Aprendice $aprendice)
    {
        $validated = $request->validate([
            'NumDoc'                       => 'required|integer|unique:tbl_aprendices,NumDoc,' . $aprendice->NIS . ',NIS',
            'Nombres'                      => 'required|string|max:100',
            'Apellidos'                    => 'required|string|max:100',
            'Direccion'                    => 'required|string|max:200',
            'Telefono'                     => 'required|string|max:50',
            'CorreoInstitucional'          => 'required|email|max:50',
            'CorreoPersonal'               => 'required|email|max:50',
            'FechaNac'                     => 'required|date',
            'tbl_sexos_NIS'                => 'required|integer|exists:tbl_sexos,NIS',
            'tbl_tiposdocumentos_NIS'      => 'required|integer|exists:tbl_tiposdocumentos,NIS',
            'tbl_programasdeformacion_NIS' => 'required|integer|exists:tbl_programasdeformacion,NIS',
            'tbl_centrodeformacion_NIS'    => 'required|integer|exists:tbl_centrodeformacion,NIS',
            'tbl_eps_NIS'                  => 'required|integer|exists:tbl_eps,NIS',
        ]);

        $validated['Sexo'] = $validated['tbl_sexos_NIS'];

        $aprendice->update($validated);

        Alert::success('Muy Bien', 'Aprendiz actualizado exitosamente.');

        return redirect()->route('aprendices.index');
    }

    public function destroy(Aprendice $aprendice)
    {
        $aprendice->delete();

        Alert::success('Muy Bien', 'Aprendiz eliminado exitosamente.');

        return redirect()->route('aprendices.index');
    }
}