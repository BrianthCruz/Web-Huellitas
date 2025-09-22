<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use App\Models\Persona;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use DB;
use Session;

class MarcaController extends Controller
{
    public function index(Request $request){
        $search = "";
        $limit = 5;
        if ($request->has('search')){
            $search = $request->input('search');
            if (trim($search) != ''){
                $data = Marca::where('nombre', 'like',"%$search%")
                    ->orwhere('descripcion', 'like',"%$search%")->get();
            } else {
                $data = Marca::all();
            }
        } else {
            $data = Marca::all();
        }
        $currentPage = Paginator::resolveCurrentPage() - 1;
        $perPage = $limit;
        $currentPageSearchResult = $data->slice($currentPage * $perPage, $perPage)->all();
        $data = new LengthAwarePaginator($currentPageSearchResult, count($data),$perPage);
        return view('admin.pages.marca.index', ['data'=> $data, 'search' => $search,'page' => $currentPage]);
    }
    public function create(){
        return view('admin.pages.marca.create');
    }
    public function store(Request $request){
        try{
            DB::beginTransaction();
            $data = [
                'nombre' => $request['nombre'],
                'descripcion' => $request['descripcion']
            ];
            $marca = new Marca($data);
            $marca->save();

            DB::commit();
            Session::flash('status', "Se ha agregado correctamente el registro");
            Session::flash('status_type', 'success');
            return redirect(route('marca.index'));

        }catch(\Illuminate\Database\QueryException $ex){
            DB::rollBack();
            Session::flash('status', $ex->getMessage());
            Session::flash('status_type', 'error-Query');
            return back();
        }catch(\Exception $e)
        {
            DB::rollBack();
            Session::flash('status', $e->getMessage());
            Session::flash('status_type', 'error');
            return back();
        }
    }
    public function show($id){
        $data= Marca::findOrFail($id);
        return view('admin.pages.marca.show', ['data'=>$data]);
    }
    public function edit($id){
        $data= Marca::findOrFail($id);
        return view('admin.pages.marca.edit', ['marca'=>$data]);
    }
    public function update(Request $request, $id){
        try{
            DB::beginTransaction();
            $data = [
                'nombre' => $request['nombre'],
                'descripcion' => $request['descripcion']
            ];
            $marca = Marca::findOrFail($id);
            $marca -> update($data);

            DB::commit();
            Session::flash('status', "Se ha modificado correctamente el registro");
            Session::flash('status_type', 'success');
            return redirect(route('marca.index'));

        }catch(\Illuminate\Database\QueryException $ex){
            DB::rollBack();
            Session::flash('status', $ex->getMessage());
            Session::flash('status_type', 'error-Query');
            return back();
        }catch(\Exception $e)
        {
            DB::rollBack();
            Session::flash('status', $e->getMessage());
            Session::flash('status_type', 'error');
            return back();
        }
    }
    public function delete($id){
        $data= Marca::findOrFail($id);
        return view('admin.pages.marca.delete', ['data'=>$data]);
    }
    public function destroy($id){
        try {
            DB::beginTransaction();
            $items = Producto::where('marca_id', '=', $id)->count();
            if($items != 0){
                Session::flash('status','No se puede eliminar ya que existen productos relacionados');
                Session::flash('status_type', 'error');
                return back();
            }
            else{
                $marca = Marca::findOrFail($id);
                $marca->delete();
            }

            DB::commit();
            Session::flash('status', "Se ha eliminado correctamente el registro");
            Session::flash('status_type', 'success');
            return redirect(route('marca.index'));

        }catch(\Illuminate\Database\QueryException $ex){
            DB::rollBack();
            Session::flash('status', $ex->getMessage());
            Session::flash('status_type', 'error-Query');
            return back();
        }catch(\Exception $e)
        {
            DB::rollBack();
            Session::flash('status', $e->getMessage());
            Session::flash('status_type', 'error');
            return back();
        }
    }
}
