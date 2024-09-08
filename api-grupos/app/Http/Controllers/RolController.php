<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;

class RolController extends Controller
{
    public function rolNoEncontrado($id){
        $info = [
            'mensaje' => 'Rol no Encontrado',
            'status' => 404
        ];
        return $info;   
    }

    public function modificarBD($rol){
        $info = [
            'mensaje' => $rol,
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
        $roles = Rol::all();

        return response()->json($roles, 200);
    }

    public function buscar($id)
    {
        $rol = Rol::find($id);
        if (!$rol) {
            $info = $this->rolNoEncontrado($id);
            return response()->json($info, 404);
        }

        $info = [
            'rol' => $rol,
            'status' => 200
        ];
        return response()->json($info, 200);
    }

    public function alta(Request $request)
    {
        try {
            $rol = Rol::create([
            'rol' => $request->rol,
            ]);
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }
        
        $info = $this->modificarBD($rol);
        return response()->json($info, 201);
    }

    public function modificar(Request $request, $id)
    {
        $rol = Rol::find($id);
        if (!$rol) {
            $info = $this->rolNoEncontrado($id);
            return response()->json($info, 404);
        }

        try {
            $rol->rol = $request->rol;
            $rol->save();
        } catch (Exception $e) {
            $info = $this->errorModificarBD($e);
            return response()->json($info, 500);
        }

        $info = $this->modificarBD($rol);
        return response()->json($info, 201);
    }

    public function baja(Request $request, $id)
    {
        $rol = Rol::find($id);
        if (!$rol) {
            $info = $this->rolNoEncontrado($id);
            return response()->json($info, 404);
        }
        
        $rol->delete();
        $info = [
            'mensaje' => 'Rol eliminado',
            'status' => 201
        ];
        return response()->json($info, 201);
    }
}
