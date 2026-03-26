<?php

namespace App\Http\Controllers;

use App\Mail\BienvenidaUsuario;
use App\Mail\NotificacionNuevoUsuario;
use App\Models\RolePermission;
use App\Models\Rolesadministrativo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    private function allRoutes(): array
    {
        return [
            'aprendices.index'           => 'Aprendices',
            'centros.index'              => 'Centros de Formación',
            'enteconformador.index'      => 'Entes Conformadores',
            'eps.index'                  => 'EPS',
            'Fichas.index'               => 'Fichas de Caracterización',
            'instructores.index'         => 'Instructores',
            'programas.index'            => 'Programas de Formación',
            'regionales.index'           => 'Regionales',
            'tiposdocumento.index'       => 'Tipos de Documento',
            'archivos.index'             => 'Archivos',
            'usuarios.index'             => 'Usuarios',
            'rolesadministrativos.index' => 'Roles Administrativos',
        ];
    }

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        $usuarios = User::with('rol')->paginate(10);
        return view('Usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $roles = Rolesadministrativo::all();
        return view('Usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'NIS'      => 'required|integer|exists:tbl_rolesadministrativos,NIS',
        ]);

        // Guardamos la contraseña en texto plano ANTES de hashearla
        $passwordPlano = $request->password;

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($passwordPlano),
            'NIS'      => $request->NIS,
        ]);

        $rol       = Rolesadministrativo::find($request->NIS);
        $nombreRol = $rol?->Descripcion ?? 'Sin rol';

        try {
            // Correo al nuevo usuario con sus credenciales
            Mail::to($request->email)
                ->send(new BienvenidaUsuario(
                    nombre:   $request->name,
                    email:    $request->email,
                    password: $passwordPlano,
                    rol:      $nombreRol,
                ));

            // Correo al administrador con todos los datos
            Mail::to(config('mail.from.address'))
                ->send(new NotificacionNuevoUsuario(
                    nombre:   $request->name,
                    email:    $request->email,
                    password: $passwordPlano,
                    rol:      $nombreRol,
                ));
        } catch (\Exception $e) {
            // Si el correo falla no interrumpe el flujo
        }

        Alert::success('Muy Bien', 'Usuario creado y credenciales enviadas por correo.');
        return redirect()->route('usuarios.index');
    }

    public function edit($id)
    {
        $usuario = User::findOrFail($id);
        return view('Usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $request->validate([
            'email'    => 'required|email',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $usuario->email = $request->email;

        if ($request->password) {
            $usuario->password = Hash::make($request->password);
        }

        $usuario->save();

        Alert::success('Muy Bien', 'Usuario actualizado.');
        return redirect()->route('usuarios.index');
    }

    // ── Permisos por usuario ──────────────────────────────────────

    public function permisos(User $usuario)
    {
        $routes          = $this->allRoutes();
        $userPermissions = $usuario->permissions->pluck('view')->toArray();
        $rolePermissions = RolePermission::where('role_id', $usuario->NIS)
            ->pluck('view')->toArray();

        return view('Usuarios.permisos', compact(
            'usuario',
            'routes',
            'userPermissions',
            'rolePermissions'
        ));
    }

    public function updatePermissions(Request $request, User $usuario)
    {
        $permissions = $request->input('permissions', []);

        $usuario->permissions()->delete();

        foreach ($permissions as $view) {
            $usuario->permissions()->create(['view' => $view]);
        }

        Alert::success('Muy Bien', 'Permisos del usuario actualizados.');
        return redirect()->route('usuarios.index');
    }

    // ── Permisos por rol ─────────────────────────────────────────

    public function permisosRol(Rolesadministrativo $rol)
    {
        $routes          = $this->allRoutes();
        $rolePermissions = RolePermission::where('role_id', $rol->NIS)
            ->pluck('view')->toArray();

        return view('Usuarios.permisos_rol', compact('rol', 'routes', 'rolePermissions'));
    }

    public function updatePermisosRol(Request $request, Rolesadministrativo $rol)
    {
        $permissions = $request->input('permissions', []);

        RolePermission::where('role_id', $rol->NIS)->delete();

        foreach ($permissions as $view) {
            RolePermission::create([
                'role_id' => $rol->NIS,
                'view'    => $view,
            ]);
        }

        Alert::success('Muy Bien', 'Permisos del rol actualizados.');
        return redirect()->route('rolesadministrativos.index');
    }
}