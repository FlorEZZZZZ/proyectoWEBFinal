<?php

namespace App\Http\Controllers;

use App\Mail\CorreoManual;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use RealRashid\SweetAlert\Facades\Alert;

class CorreoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        return view('correos.index');
    }

    public function send(Request $request)
    {
        $request->validate([
            'destinatario' => 'required|email',
            'asunto'       => 'required|string|max:150',
            'cuerpo'       => 'required|string|max:2000',
        ]);

        try {
            Mail::to($request->destinatario)
                ->send(new CorreoManual(
                    asunto: $request->asunto,
                    cuerpo: $request->cuerpo,
                ));

            Alert::success('Enviado', 'El correo fue enviado correctamente.');
        } catch (\Exception $e) {
            Alert::error('Error', 'No se pudo enviar el correo: ' . $e->getMessage());
        }

        return redirect()->route('correos.index');
    }
}