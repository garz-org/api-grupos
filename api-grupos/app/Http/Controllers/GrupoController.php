<?php

namespace App\Http\Controllers;

use App\Models\Grupo;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;

class GrupoController extends Controller
{
    public function grupoNoEncontrado($id){
        $info = [
            'mensaje' => 'Grupo no Encontrado',
            'status' => 404
        ];
        return $info;   
    }

    public function modificarBD($grupo){
        $info = [
            'mensaje' => $grupo,
            'status' => 201
        ];
        return $info;
    }

    public function errorModificarBD($e){
        $info = [
            'mensaje' => 'Error al intentar modificar la BD',
            'excepción' => $e,
            'status' => 500
        ];
        return $info;
    }

    public function listar()
    {
        $grupos = Grupo::all();

        return response()->json($grupos, 200);
    }

    public function buscar($id)
    {
        $grupo = Grupo::find($id);
        if (!$grupo) {
            $info = $this->grupoNoEncontrado($id);
            return response()->json($info, 404);
        }

        $info = [
            'grupo' => $grupo,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function alta(Request $request)
    {
        try {
            $grupo = Grupo::create([
            'nombre' => $request->nombre,
            'biografia' => $request->biografia,
            'foto' => $request->foto,
            ]);
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }
        
        $info = $this->modificarBD($grupo);
        return response()->json($info, 201);
    }

    public function modificar(Request $request, $id)
    {
        $grupo = Grupo::find($id);
        if (!$grupo) {
            $info = $this->grupoNoEncontrado($id);
            return response()->json($info, 404);
        }

        try {
            $grupo->nombre = $request->nombre;
            $grupo->biografia = $request->biografia;
            $grupo->foto = $request->foto;
            $grupo->save();
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }

        $info = $this->modificarBD($grupo);
        return response()->json($info, 201);
    }

    public function semiModificar(Request $request, $id)
    {
        $grupo = Grupo::find($id);
        if (!$grupo) {
            $info = $this->grupoNoEncontrado($id);
            return response()->json($info, 404);
        }

        if ($request->has('nombre')) 
            $grupo->nombre = $request->nombre;

        if ($request->has('biografia')) 
            $grupo->biografia = $request->biografia;

        if ($request->has('foto')) 
            $grupo->foto = $request->foto;

        $grupo->save();

        $info = $this->modificarBD($grupo);
        return response()->json($info, 201);
    }

    public function baja(Request $request, $id)
    {
        $grupo = Grupo::find($id);
        if (!$grupo) {
            $info = $this->grupoNoEncontrado($id);
            return response()->json($info, 404);
        }
        
        $grupo->delete();
        $info = [
            'mensaje' => 'Grupo eliminado',
            'status' => 201
        ];
        return response()->json($info, 201);
    }
}
