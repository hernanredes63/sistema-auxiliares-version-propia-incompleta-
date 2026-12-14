<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class UsuarioController extends Controller
{
    public function index()
    {
        // Traemos los usuarios junto con los datos de su persona vinculada
        $usuarios = Usuario::with('persona')->orderBy('user_cod', 'desc')->get();
        return Inertia::render('Usuarios/Index', ['usuarios' => $usuarios]);
    }

    public function create()
    {
        return Inertia::render('Usuarios/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'per_ci' => 'required|integer|unique:persona,per_ci',
            'per_nom' => 'required|string|max:100',
            'per_apell' => 'required|string|max:100',
            'per_email' => 'required|email|unique:persona,per_email',
            'user_nom' => 'required|string|max:50|unique:usuario,user_nom',
            'user_pass' => 'required|string|min:8',
            'user_rol' => 'required|string|max:30',
        ], [
            // Validaciones en español (Requisito 6 de la rúbrica)
            'required' => 'El campo :attribute es obligatorio.',
            'unique' => 'El :attribute ya está registrado en el sistema.',
            'min' => 'La contraseña debe tener al menos :min caracteres.',
        ]);

        DB::beginTransaction();
        try {
            // 1. Guardar Persona
            $persona = Persona::create([
                'per_ci' => $request->per_ci,
                'per_nom' => $request->per_nom,
                'per_apell' => $request->per_apell,
                'per_email' => $request->per_email,
                'per_create' => now(),
            ]);

            // 2. Guardar Usuario
            Usuario::create([
                'per_ci' => $persona->per_ci,
                'user_nom' => $request->user_nom,
                'user_pass' => Hash::make($request->user_pass),
                'user_rol' => $request->user_rol,
            ]);

            DB::commit();
            return redirect()->route('usuarios.index');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al guardar: ' . $e->getMessage()]);
        }
    }



    // 3. Muestra el formulario de edición
    public function edit($id)
    {
        $usuario = Usuario::with('persona')->where('user_cod', $id)->firstOrFail();
        return Inertia::render('Usuarios/Edit', ['usuario' => $usuario]);
    }

    // 4. Actualiza los datos
    public function update(Request $request, $id)
    {
        // 1. Validar los datos de entrada
        $request->validate([
            'per_nom' => 'required|string|max:100',
            'per_apell' => 'required|string|max:100',
            'per_email' => 'nullable|email|max:150',
            'per_dir' => 'nullable|string|max:255',
            'per_fNac' => 'nullable|date',
            'per_prof' => 'nullable|string|max:100',
            'per_tel' => 'nullable|string|max:20',
            'user_nom' => 'required|string|max:50',
            'user_rol' => 'required|string|max:30',
        ]);

        // 2. Iniciar la transacción segura
        DB::beginTransaction();

        try {
            // 3. Buscar al usuario
            $usuario = DB::table('usuario')->where('user_cod', $id)->first();

            if (!$usuario) {
                return redirect()->route('usuarios.index')->with('error', 'Usuario no encontrado.');
            }

            // 4. Actualizar la tabla "persona"
            DB::table('persona')
                ->where('per_ci', $usuario->per_ci)
                ->update([
                    'per_nom' => $request->per_nom,
                    'per_apell' => $request->per_apell,
                    'per_email' => $request->per_email,
                    'per_dir' => $request->per_dir,
                    'per_fNac' => $request->per_fNac,
                    'per_prof' => $request->per_prof,
                    'per_tel' => $request->per_tel,
                    'per_update' => now(), // Actualizamos la marca de tiempo
                ]);

            // 5. Preparar datos de la tabla "usuario" (Contraseña opcional)
            $datosUsuario = [
                'user_nom' => $request->user_nom,
                'user_rol' => $request->user_rol,
            ];

            // Si el administrador escribió una nueva contraseña, la encriptamos y la actualizamos
            if ($request->filled('user_pass')) {
                $datosUsuario['user_pass'] = Hash::make($request->user_pass);
            }

            DB::table('usuario')
                ->where('user_cod', $id)
                ->update($datosUsuario);

            // 6. Si todo salió bien, confirmar los cambios
            DB::commit();

            return redirect()->route('usuarios.show', $id)->with('success', 'Usuario actualizado correctamente.');

        } catch (\Exception $e) {
            // 7. Si hubo error, deshacer todos los cambios en ambas tablas
            DB::rollBack();
            return back()->with('error', 'Ocurrió un error al actualizar los datos.');
        }
    }

    // 5. Borrado Lógico (Dar de baja / Activar)
    public function destroy($id)
    {
        $usuario = Usuario::where('user_cod', $id)->firstOrFail();
        // Invertimos el estado (si está activo lo desactiva, y viceversa)
        $usuario->update(['user_est' => !$usuario->user_est]);
        
        return redirect()->route('usuarios.index');
    }

    public function show($id)
    {
        // Cruzamos la información del usuario con su ficha de persona
        $usuario = DB::table('usuario')
            ->join('persona', 'usuario.per_ci', '=', 'persona.per_ci')
            ->select(
                'usuario.*',
                'persona.*'
            )
            ->where('usuario.user_cod', $id)
            ->first();

        if (!$usuario) {
            abort(404, 'Usuario no encontrado');
        }

        return Inertia::render('Usuarios/Show', [
            'usuario' => $usuario
        ]);
    }
}