<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LibroController extends Controller
{
    public function index(): JsonResponse
    {
        $libros = Libro::all();

        return response()->json($libros, 200);
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'genero' => 'required|string|max:255',
            'anio_publicacion' => 'required|integer|min:0|max:2100',
            'imagen_url' => 'nullable|url'
        ]);

        $libro = Libro::create($datos);

        return response()->json($libro, 201);
    }

    public function show($id): JsonResponse
    {
        $libro = Libro::findOrFail($id);

        return response()->json($libro, 200);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $libro = Libro::findOrFail($id);

        $datos = $request->validate([
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'genero' => 'required|string|max:255',
            'anio_publicacion' => 'required|integer|min:0|max:2100',
            'imagen_url' => 'nullable|url'
        ]);

        $libro->update($datos);

        return response()->json($libro, 200);
    }

    public function destroy($id): JsonResponse
    {
        $libro = Libro::findOrFail($id);

        $libro->delete();

        return response()->json([
            'message' => 'Libro eliminado correctamente'
        ], 200);
    }
}