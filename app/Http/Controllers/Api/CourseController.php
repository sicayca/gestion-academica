<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // GET /api/courses - Devuelve todos los cursos
    public function index()
    {
        return response()->json(Course::all());
    }

    // POST /api/courses - Crea un curso nuevo
    public function store(Request $request)
    {
        // AÑADIR 'unique:courses,name'
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:courses,name', 
            'description' => 'nullable|string'
        ]);

        $course = Course::create($validated);
        return response()->json($course, 201);
    }

    // GET /api/courses/{id} - Devuelve un curso específico
    public function show($id)
    {
        // findOrFail busca por ID y si no existe devuelve error 404 automático
        return response()->json(Course::findOrFail($id));
    }

    // PUT/PATCH /api/courses/{id} - Actualiza un curso
    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        // En actualizar es un poco distinto:
        // "El nombre debe ser único, PERO ignora el ID de este curso actual"
        // (si no pones esto, al guardar sin cambiar el nombre te dará error)
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:courses,name,' . $id,
            'description' => 'nullable|string'
        ]);

        $course->update($validated);
        return response()->json($course);
    }

    // DELETE /api/courses/{id} - Elimina un curso
    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();

        return response()->json(null, 204);
    }
}