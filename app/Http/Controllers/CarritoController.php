<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use DB;
use Session;

class CarritoController extends Controller
{
    public function index(Request $request){
        $search = "";
        $limit = 8;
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
        return view('admin.pages.carrito.index', ['data'=> $data, 'search' => $search,'page' => $currentPage]);
    }
    public function show($id){
        $data = Producto::findOrFail($id);
        return view('admin.pages.carrito.show',['data'=>$data]);
    }
    public function add (Request $request){
        try {
            DB::beginTransaction();
            $producto = Producto::findOrFail($request['identpro']);
            $user = \Auth::user();
            //dd($user->persona->cliente);

            $data=[
                'cliente_id'=>$user->persona->cliente->id,
                'producto_id'=>$producto->id,
                'cantidad'=>$request['cantidad_compra'],
                'precioUnitario'=>$producto->precioPublico,
                'estatus'=>'Pendiente'
            ];

            $carrito= new Carrito($data);
            $carrito->save();

            $aux = $producto->cantidadDisponible - $request['cantidad_compra'];
            $dataproducto = [
              'cantidadDisponible'=> $aux
            ];
            $producto->update($dataproducto);

            DB::commit();
            Session::flash('status', "Se ha agregado el producto correctamente");
            Session::flash('status_type', 'success');
            return redirect(route('carrito.index'));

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
    public function showdata(Request $request){

        $user = \Auth::user();
        $cliente = $user->persona->cliente->id;


        $search = "";
        $limit = 5;
        if ($request->has('search')){
            $search = $request->input('search');
            if (trim($search) != ''){
                $data = Producto::where('nombre', 'like',"%$search%")
                    ->orwhere('presentacion', 'like',"%$search%")->get();
            } else {
                $data = Carrito::where([['cliente_id', '=', $cliente],['estatus', '=', 'Pendiente']])->get();
            }
        } else {
            $data = Carrito::where([['cliente_id', '=', $cliente],['estatus', '=', 'Pendiente']])->get();
        }
        $currentPage = Paginator::resolveCurrentPage() - 1;
        $perPage = $limit;
        $currentPageSearchResult = $data->slice($currentPage * $perPage, $perPage)->all();
        $data = new LengthAwarePaginator($currentPageSearchResult, count($data),$perPage);
        return view('admin.pages.carrito.carrito', ['data'=> $data, 'search' => $search,'page' => $currentPage]);
        }

    public function buy (Request $request){
        $aux = json_decode($request['arrayId']);

        try {
            DB::beginTransaction();
            for($i=0; $i<count($aux); $i++){
                $item = Carrito::findOrFail($aux[$i]);
                $data = ['estatus'=>'Pagado'];
                $item->update($data);

            }
            DB::commit();
            Session::flash('status', "Su metodo de pago esta siendo ejecutado");
            Session::flash('status_type', 'success');
            return redirect(route('carrito.showdata'));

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
    public function historial (Request $request ){

        $search = "";
        $limit = 5;

        if ($request->has('search')){
            $search = $request->input('search');
            if (trim($search) != ''){
                $data = Carrito::whereIn('estatus', ['pagado', 'cancelado'])
                    ->when(trim($search) != '', function ($query) use ($search) {
                        $query->where('nombre', 'like', "%$search%")
                            ->orWhere('presentacion', 'like', "%$search%");
                    })
                    ->get();
            } else {
                $data = Carrito::where('estatus', 'pagado')->get();
            }
        } else {
            $data = Carrito::where('estatus', 'pagado')->get();
        }

        $currentPage = Paginator::resolveCurrentPage() - 1;
        $perPage = $limit;
        $currentPageSearchResult = $data->slice($currentPage * $perPage, $perPage)->all();
        $data = new LengthAwarePaginator($currentPageSearchResult, count($data), $perPage);

        return view('admin.pages.carrito.historial', ['data'=> $data, 'search' => $search, 'page' => $currentPage]);
    }
}
