<?php

namespace App\Http\Controllers;

use App\Models\Convocatoria;
use Inertia\Inertia;
use Illuminate\Http\Request;

class ConvocatoriaController extends Controller
{
    public function index()
    {
        // Traemos todas las convocatorias de la base de datos
        $convocatorias = Convocatoria::orderBy('conv_cod', 'desc')->get();

        // Enviamos los datos al componente de React (que crearemos en el siguiente paso)
        return Inertia::render('Convocatorias/Index', [
            'convocatorias' => $convocatorias
        ]);
    }

    // 1. Muestra la vista del formulario
    public function create()
    {
        return Inertia::render('Convocatorias/Create');
    }

    // 2. Recibe los datos y los guarda en PostgreSQL
    public function store(Request $request)
    {
        // Validamos que los datos ingresados sean correctos
        $validated = $request->validate([
            'conv_nom' => 'required|string|max:255',
            'conv_gestion' => 'required|string|max:20',
            'conv_fechaPublicacion' => 'nullable|string|max:50',
            'conv_fechaIniRecepcion' => 'required|date',
            'conv_fechaFinRecepcion' => 'required|date|after_or_equal:conv_fechaIniRecepcion',
            'conv_estado' => 'nullable|string|max:30',
        ]);

        // Si no se define estado, por defecto será "Borrador"
        if (empty($validated['conv_estado'])) {
            $validated['conv_estado'] = 'Borrador';
        }

        // Guardamos en la base de datos
        Convocatoria::create($validated);

        // Redirigimos a la tabla principal
        return redirect()->route('convocatorias.index');
    }
}