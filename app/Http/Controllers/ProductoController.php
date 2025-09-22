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


class ProductoController extends Controller
{
    public function index(Request $request){
        $search = "";
        $limit = 5;
        if ($request->has('search')){
            $search = $request->input('search');
            if (trim($search) != ''){
                $data = Producto::where('nombre', 'like',"%$search%")
                    ->orwhere('presentacion', 'like',"%$search%")->get();
            } else {
                $data = Producto::all();
            }
        } else {
            $data = Producto::all();
        }
        $currentPage = Paginator::resolveCurrentPage() - 1;
        $perPage = $limit;
        $currentPageSearchResult = $data->slice($currentPage * $perPage, $perPage)->all();
        $data = new LengthAwarePaginator($currentPageSearchResult, count($data),$perPage);
        return view('admin.pages.producto.index', ['data'=> $data, 'search' => $search,'page' => $currentPage]);
    }
    public function create(){
        $categoria=Categoria::pluck('nombre','id');
        $marca=Marca::pluck('nombre','id');
        //dd($categoria);
        return view('admin.pages.producto.create',compact('categoria','marca'));
    }
    public function store(Request $request){
        try{

            if($request->file('imagen')!=null){
                DB::beginTransaction();
                $namefile = 'Producto_';
                $ext_file = array('jpg', 'png', 'jpeg');
                $value = $this->loadimage($request,'imagen',$ext_file,1000,1000,2000000,$namefile,'imagenes/producto');
                if ($value === 'tamano' || $value === 'formato' || $value === 'existencia' || $value === 'dimension') {
                    Session::flash('status', 'La imagen del producto no pudo ser guardada, ya que representa un problema de :) '.$value);
                    Session::flash('status_type', 'warning');
                    return back()->withInput();
                }


                $data = [
                    'categoria_id' => $request['categoria'],
                    'marca_id' => $request['marca'],
                    'nombre' => $request['nombre'],
                    'presentacion' => $request['presentacion'],
                    'descripcion' => $request['descripcion'],
                    'precioPublico' => $request['preciopublico'],
                    'precioCompra' => $request['preciocompra'],
                    'precioMayorista' => $request['preciomayoreo'],
                    'cantidadMayorista' => $request['cantidadmayorista'],
                    'cantidadDisponible' => $request['cantidaddisponible'],
                    'cantidadMinima' => $request['cantidadminima'],
                    'cantidadMaxima' => $request['cantidadmaxima'],
                    'codigoBarras' => $request['codigodebarras'],
                    'imagen' => $value,
                ];
                $producto = new Producto($data);
                $producto->save();

                DB::commit();
                Session::flash('status', "Se ha agregado correctamente el registro");
                Session::flash('status_type', 'success');
                return redirect(route('producto.index'));
            } else {
                Session::flash('status', 'La imagen del producto es obligatoria ');
                Session::flash('status_type', 'warning');
                return back()->withInput();
            }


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
        $data= Producto::findOrFail($id);
        return view('admin.pages.producto.show', ['data'=>$data]);
    }
    public function edit($id){
        $categoria=Categoria::pluck('nombre','id');
        $marca=Marca::pluck('nombre','id');
        $data= Producto::findOrFail($id);
        return view('admin.pages.producto.edit', ['producto'=>$data, 'categoria'=>$categoria, 'marca'=>$marca]);
    }
    public function update(Request $request, $id){
        try{
            DB::beginTransaction();
            if($request->file('imagen')!=null){
                $namefile = 'Producto_';
                $ext_file = array('jpg', 'png', 'jpeg');
                $value = $this->loadimage($request,'imagen',$ext_file,1000,1000,2000000,$namefile,'imagenes/producto');
                if ($value === 'tamano' || $value === 'formato' || $value === 'existencia' || $value === 'dimension') {
                    Session::flash('status', 'La imagen del producto no pudo ser guardada, ya que representa un problema de :) '.$value);
                    Session::flash('status_type', 'warning');
                    return back()->withInput();
                }


                $data = [
                    'categoria_id' => $request['categoria'],
                    'marca_id' => $request['marca'],
                    'nombre' => $request['nombre'],
                    'presentacion' => $request['presentacion'],
                    'descripcion' => $request['descripcion'],
                    'precioPublico' => $request['preciopublico'],
                    'precioCompra' => $request['preciocompra'],
                    'precioMayorista' => $request['preciomayoreo'],
                    'cantidadMayorista' => $request['cantidadmayorista'],
                    'cantidadDisponible' => $request['cantidaddisponible'],
                    'cantidadMinima' => $request['cantidadminima'],
                    'cantidadMaxima' => $request['cantidadmaxima'],
                    'codigoBarras' => $request['codigodebarras'],
                    'imagen' => $value,
                ];
                $producto = Producto::findOrFail($id);
                $producto->update($data);

                DB::commit();
                Session::flash('status', "Se ha modificado correctamente el registro");
                Session::flash('status_type', 'success');
                return redirect(route('producto.index'));
            } else {
                $data = [
                    'categoria_id' => $request['categoria'],
                    'marca_id' => $request['marca'],
                    'nombre' => $request['nombre'],
                    'presentacion' => $request['presentacion'],
                    'descripcion' => $request['descripcion'],
                    'precioPublico' => $request['preciopublico'],
                    'precioCompra' => $request['preciocompra'],
                    'precioMayorista' => $request['preciomayoreo'],
                    'cantidadMayorista' => $request['cantidadmayorista'],
                    'cantidadDisponible' => $request['cantidaddisponible'],
                    'cantidadMinima' => $request['cantidadminima'],
                    'cantidadMaxima' => $request['cantidadmaxima'],
                    'codigoBarras' => $request['codigodebarras'],
                ];
                $producto = Producto::findOrFail($id);
                $producto->update($data);

                DB::commit();
                Session::flash('status', "Se ha modificado correctamente el registro");
                Session::flash('status_type', 'success');
                return redirect(route('producto.index'));
            }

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
        $data= Producto::findOrFail($id);
        return view('admin.pages.producto.delete', ['data'=>$data]);
    }
    public function destroy($id){
        try {
            DB::beginTransaction();
            $producto= Producto::findOrFail($id);
            $producto->delete();
            DB::commit();
            Session::flash('status', "Se ha eliminado correctamente el producto");
            Session::flash('status_type', 'success');
            return redirect(route('producto.index'));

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
    function loadimage($request, $nameimg, $mimearray, $min, $max, $maxweight, $nameimage, $urlimage){
        if ($request->file($nameimg) != null) {
            $extension = strtolower($request->file($nameimg)->getClientOriginalExtension());
            if (in_array($extension, $mimearray)){
                $size = getimagesize($request->file($nameimg));
                if ($size[0] <= $min && $size[1] <=$max){
                    $weight = $_FILES[$nameimg]['size'];
                    if ($weight < $maxweight) {
                        //guardamos la imagen
                        $name = $nameimage . date("d") . date("H") . date("i") . date("s") . '.' . $extension;
                        $path = public_path($urlimage);//obtenemos la ruta del archivo
                        $request->file($nameimg)->move($path, $name);
                        $value = $name;
                        return $value;
                    } else {return 'tamano';}
                }else {return 'dimension';}
            } else {return 'formato';}
        }else {return 'existencia';}

    }
}
