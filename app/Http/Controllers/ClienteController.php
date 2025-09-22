<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Persona;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Hash;

class ClienteController extends Controller
{
    public function index(Request $request){
        $search = "";
        $limit = 5;
        if ($request->has('search')){
            $search = $request->input('search');
            if (trim($search) != ''){
                $data = Persona::where([['nombre', 'like',"%$search%"],['tipo_persona', '=', 'Cliente']])
                    ->orwhere([['primerApellido', 'like',"%$search%"],['tipo_persona', '=', 'Cliente']])
                    ->orwhere([['segundoApellido', 'like',"%$search%"],['tipo_persona', '=', 'Cliente']])
                    ->orwhere([['email', 'like',"%$search%"],['tipo_persona', '=', 'Cliente']]);
            } else {
                $data = Persona::where('tipo_persona','=','Cliente')->get();
            }
        } else {
            $data = Persona::where('tipo_persona','=','Cliente')->get();
        }
        $currentPage = Paginator::resolveCurrentPage() - 1;
        $perPage = $limit;
        $currentPageSearchResult = $data->slice($currentPage * $perPage, $perPage)->all();
        $data = new LengthAwarePaginator($currentPageSearchResult, count($data),$perPage);
        return view('admin.pages.cliente.index', ['data'=> $data, 'search' => $search,'page' => $currentPage]);
    }
    public function show($id){
        $cliente= Persona::findOrFail($id);
        return view('admin.pages.cliente.show',['data'=>$cliente]);
    }
    public function create(){}
    public function store(Request $request){}
    public function edit($id){}
    public function update(Request $request, $id){}
    public function delete($id){}
    public function destroy($id){}
    public function configuracion(){
        $user = \Auth::user();
        return view ('admin.pages.configuracion.configuracion', ['user'=>$user]);
    }
}
