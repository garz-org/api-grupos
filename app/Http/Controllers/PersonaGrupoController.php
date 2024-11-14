<?php

namespace App\Http\Controllers;

use App\Models\PersonaGrupo;
use App\Models\Grupo;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;

class PersonaGrupoController extends Controller
{
    public function personaGrupoNoEncontrada($id)
    {
        $info = [
            'mensaje' => 'PersonaGrupo no encontrada',
            'status' => 404
        ];
        return $info;
    }

    public function modificarBD($personaGrupo)
    {
        $info = [
            'mensaje' => $personaGrupo,
            'status' => 201
        ];
        return $info;
    }

    public function errorModificarBD($e)
    {
        $info = [
            'mensaje' => 'Error al intentar modificar la BD',
            'excepción' => $e,
            'status' => 500
        ];
        return $info;
    }

    public function listar()
    {
        $personaGrupos = PersonaGrupo::all();
        return response()->json($personaGrupos, 200);
    }

    public function buscar($id)
    {
        $personaGrupo = PersonaGrupo::find($id);
        if (!$personaGrupo) {
            $info = $this->personaGrupoNoEncontrada($id);
            return response()->json($info, 404);
        }

        $info = [
            'persona grupo' => $personaGrupo,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function buscarGruposDePersona($persona_id)
    {
        $personaGrupos = PersonaGrupo::where('persona_id', $persona_id)
            ->with('Grupo')
            ->get();

        if (count($personaGrupos) < 1) {
            $info = $this->personaGrupoNoEncontrada($persona_id);
            return response()->json($info, 404);
        }

        $info = [
            'personaGrupo' => $personaGrupos,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function buscarPersonasDeGrupo($personaGrupo_id)
    {
        $personaGrupos = PersonaGrupo::where('grupo_id', $personaGrupo_id)->get();
        if (count($personaGrupos) < 1) {
            $info = $this->personaGrupoNoEncontrada($personaGrupo_id);
            return response()->json($info, 404);
        }

        $info = [
            'personaGrupo' => $personaGrupos,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function alta(Request $request)
    {
        try {
            $personaGrupo = PersonaGrupo::create([
                'persona_id' => $request->persona_id,
                'grupo_id' => $request->grupo_id,
                'rol_id' => $request->rol_id
            ]);
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }

        $info = $this->modificarBD($personaGrupo);
        return response()->json($info, 201);
    }

    public function modificar(Request $request, $id)
    {
        $personaGrupo = PersonaGrupo::find($id);
        if (!$personaGrupo) {
            $info = $this->rolNoEncontrado($id);
            return response()->json($info, 404);
        }

        try {
            $personaGrupo->persona_id = $request->persona_id;
            $personaGrupo->grupo_id = $request->grupo_id;
            $personaGrupo->rol = $request->rol;
            $personaGrupo->save();
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }

        $info = $this->modificarBD($personaGrupo);
        return response()->json($info, 201);
    }

    public function baja(Request $request, $id)
    {
        $personaGrupo = PersonaGrupo::find($id);
        if (!$personaGrupo) {
            $info = $this->personaGrupoNoEncontrada($id);
            return response()->json($info, 404);
        }

        $personaGrupo->delete();
        $info = [
            'mensaje' => 'Persona Grupo eliminada',
            'status' => 201
        ];
        return response()->json($info, 201);
    }
}
