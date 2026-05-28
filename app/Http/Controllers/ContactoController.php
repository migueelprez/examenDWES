<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactoController extends Controller
{
    /**
     * GET /api/contactos
     * Listar todos los contactos.
     */
    public function index(): JsonResponse
    {
        return response()->json(Contacto::all(), 200);
    }

    /**
     * POST /api/contactos
     * Crear un contacto.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nombre'    => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
        ]);

        $contacto = Contacto::create($data);

        return response()->json($contacto, 201);
    }

    /**
     * GET /api/contactos/{contacto}
     * Mostrar un contacto concreto.
     */
    public function show(Contacto $contacto): JsonResponse
    {
        return response()->json($contacto, 200);
    }

    /**
     * PUT/PATCH /api/contactos/{contacto}
     * Modificar un contacto.
     */
    public function update(Request $request, Contacto $contacto): JsonResponse
    {
        $data = $request->validate([
            'nombre'    => 'sometimes|required|string|max:255',
            'apellidos' => 'sometimes|required|string|max:255',
        ]);

        $contacto->update($data);

        return response()->json($contacto, 200);
    }

    /**
     * DELETE /api/contactos/{contacto}
     * Borrar un contacto.
     */
    public function destroy(Contacto $contacto): JsonResponse
    {
        $contacto->delete();

        return response()->json(null, 204);
    }

    /**
     * GET /contactos
     * Vista web con el listado de contactos en orden alfabetico
     * descendente segun los apellidos.
     */
    public function vista()
    {
        $contactos = Contacto::orderBy('apellidos', 'desc')->get();

        return view('contactos.index', compact('contactos'));
    }
}
