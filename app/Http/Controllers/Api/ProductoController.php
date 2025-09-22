<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends BaseController
{
    public function index(){
        try {
            $productos = Producto::all();
            $data = [];
            for($i=0; $i<count($productos); $i++){
                $data[] = [
                    'nombre' => $productos[$i]->nombre,
                    'presentacion' => $productos[$i]->presentacion,
                    'descripcion' => $productos[$i]->descripcion,
                    'imagen' => 'http://localhost/mi-aplicacion/public/imagenes/producto/'. $productos[$i]->imagen,
                    'precioPublico' => $productos[$i]->precioPublico,
                    'cantidadDisponible' => $productos[$i]->cantidadDisponible,
                    'marca' => $productos[$i]->marca->nombre
                ];

            }
            return $this->sendResponse($data, 'Esta es la lista de productos registrados');
        }catch (Exception $error){
            return $this->sendError($error->getMessage(), 'Error de proceso', 502);
        }catch (QueryException $e){
            return $this->sendError($e->getMessage(), 'Error de base de datos', 501);
        }
    }
}
