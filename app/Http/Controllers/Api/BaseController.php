<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BaseController extends Controller
{
    public function sendResponse($resultado, $mensaje){

        $response = [
            'success' => true,
            'data' => $resultado,
            'messages' => $mensaje,
        ];
        return response()->json($response, 200);
    }
    public function sendError($error, $errorMensaje = [], $code = 404){
        $response = [
            'success'=> false,
            'message' => $error,
        ];
        if(!empty($errorMensaje)){
            $response['data'] = $errorMensaje;
        }
        return response()->json($response, $code);
    }
}
