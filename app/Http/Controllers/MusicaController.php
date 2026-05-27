<?php

namespace App\Http\Controllers;

use App\Models\Musica;
use Illuminate\Http\Request;

class MusicaController extends Controller
{
    // 1. Listar todos los registros (GET)
    public function getmusicas()
    {
        $musicas = Musica::all();
        return response()->json($musicas, 200);
    }

    // 2. Crear registros (POST)
    public function postmusica(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'duracion' => 'required|string|max:50',
            'genero' => 'required|string|max:100',
            'artista' => 'required|string|max:255',
        ]);

        $musica = Musica::create($validated);

        return response()->json([
            'message' => 'Música creada con éxito',
            'data' => $musica
        ], 201); 
    }

    // 3. Consultar un registro específico (GET)
    public function getmusica($id)
    {
        $musica = Musica::find($id);

        if (!$musica) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        return response()->json($musica, 200);
    }

    // 4. Actualizar registros (PUT)
    public function putmusica(Request $request, $id)
    {
        $musica = Musica::find($id);

        if (!$musica) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        $validated = $request->validate([
            'nombre' => 'sometimes|string|max:255',
            'duracion' => 'sometimes|string|max:50',
            'genero' => 'sometimes|string|max:100',
            'artista' => 'sometimes|string|max:255',
        ]);

      
    $musica->update($validated);

        return response()->json([
            'message' => 'Registro actualizado con éxito',
            'data' => $musica
        ], 200);
    }
    
    public function update(Request $request, $id)
    {
        return $this->putmusica($request, $id);
    }


   /// 5. Eliminar registros (DELETE)
    public function delete($id)
    {
        $musica = Musica::find($id);

        if (!$musica) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        $musica->delete();

        return response()->json(['message' => 'Registro eliminado correctamente'], 200);
    }
    // Plan B: Si Laravel sigue buscando destroy, este lo redirige a tu método delete
    public function destroy($id)
    {
        return $this->delete($id);
    }
}