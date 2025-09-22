<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class MensajeController extends Controller
{
    public function index(Request $request){
        $search="";
        $limit=5;
        if($request->has('search')){
            $search = $request->input('search');
            if(trim($search) != ''){
                $data = Mensaje::where('nombre','like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('telefono', 'like', "%$search%")->get();
            }   else{
                $data = Mensaje::all();
            }
        } else{
            $data = Mensaje::all();
        }
        $currentPage = paginator::resolveCurrentPage() - 1;
        $perPage = $limit;
        $currentPageSearchResult = $data->slice($currentPage * $perPage, $perPage)->all();
        $data = new LengthAwarePaginator($currentPageSearchResult, count($data),$perPage);
        return view('admin.pages.mensajes.index', ['data'=> $data, 'search'=> $search, 'page'=> $currentPage]);
    }
    public function show($id){
        $data= Mensaje::findOrFail($id);
        return view('admin.pages.mensajes.show', ['data'=>$data]);
    }
}
