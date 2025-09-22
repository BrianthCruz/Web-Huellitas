<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use DB;
use Session;

class CategoriaController extends Controller
{
    public function index(Request $request){
        $search = "";
        $limit = 5;
        if ($request->has('search')){
            $search = $request->input('search');
            if (trim($search) != ''){
                $data = Categoria::where('nombre', 'like',"%$search%")
                    ->orwhere('descripcion', 'like',"%$search%")->get();
            } else {
                $data = Categoria::all();
            }
        } else {
            $data = Categoria::all();
        }
        $currentPage = Paginator::resolveCurrentPage() - 1;
        $perPage = $limit;
        $currentPageSearchResult = $data->slice($currentPage * $perPage, $perPage)->all();
        $data = new LengthAwarePaginator($currentPageSearchResult, count($data),$perPage);
        return view('admin.pages.categoria.index', ['data'=> $data, 'search' => $search,'page' => $currentPage]);
    }
    public function create(){
        return view('admin.pages.categoria.create');
    }
    public function store(Request $request){
        try{
            DB::beginTransaction();
            $data = [
                'nombre' => $request['nombre'],
                'descripcion' => $request['descripcion']
            ];
            $categoria = new Categoria($data);
            $categoria->save();

            DB::commit();
            Session::flash('status', "Se ha agregado correctamente el registro");
            Session::flash('status_type', 'success');
            return redirect(route('categoria.index'));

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
        $data= Categoria::findOrFail($id);
        return view('admin.pages.categoria.show', ['data'=>$data]);
    }
    public function edit($id){
        $data= Categoria::findOrFail($id);
        return view('admin.pages.categoria.edit', ['categoria'=>$data]);
    }
    public function update(Request $request, $id){
        try{
            DB::beginTransaction();
            $data = [
                'nombre' => $request['nombre'],
                'descripcion' => $request['descripcion']
            ];
            $categoria = Categoria::findOrFail($id);
            $categoria -> update($data);

            DB::commit();
            Session::flash('status', "Se ha modificado correctamente el registro");
            Session::flash('status_type', 'success');
            return redirect(route('categoria.index'));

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
        $data= Categoria::findOrFail($id);
        return view('admin.pages.categoria.delete', ['data'=>$data]);
    }
    public function destroy($id){
        try {
            DB::beginTransaction();
            $items = Producto::where('categoria_id', '=', $id)->count();
            if($items != 0){
                Session::flash('status','No se puede eliminar ya que existen producto relacionados');
                Session::flash('status_type', 'error');
                return back();
            }
            else{
                $categoria = Categoria::findOrFail($id);
                $categoria->delete();
            }

            DB::commit();
            Session::flash('status', "Se ha eliminado correctamente la categoria");
            Session::flash('status_type', 'success');
            return redirect(route('categoria.index'));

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
