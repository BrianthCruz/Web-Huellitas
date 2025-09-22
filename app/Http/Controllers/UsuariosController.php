<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use DB;
use Session;

class UsuariosController extends Controller
{
    public function index(Request $request){
        $search="";
        $limit=5;
        if($request->has('search')){
            $search = $request->input('search');
            if(trim($search) != ''){
                $data = User::where('name','like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->get();
            }   else{
                $data = User::all();
            }
        } else{
            $data = User::all();
        }
        $currentPage = paginator::resolveCurrentPage() - 1;
        $perPage = $limit;
        $currentPageSearchResult = $data->slice($currentPage * $perPage, $perPage)->all();
        $data = new LengthAwarePaginator($currentPageSearchResult, count($data),$perPage);
        return view('admin.pages.usuarios.index', ['data'=> $data, 'search'=> $search, 'page'=> $currentPage]);
    }
    public function show($id){
        $data= User::findOrFail($id);
        return view('admin.pages.usuarios.show', ['data'=>$data]);
    }
    public function create(){
        $roles = Role::all();

        $data = array();
        foreach($roles as $row){
            $data += [$row->name => $row->name];
        }

        return view('admin.pages.usuarios.create', ['roles'=>$data]);
    }
    public function store(Request $request){
        try{
            DB::beginTransaction();
            $validated = $request->validate([
                'nombre' => ['required', 'string', 'max:40'],
                'pApellido' => ['required', 'string', 'max:30'],
                'sApellido' => ['required', 'string', 'max:30'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'string', 'min:8'],
            ]);

            $dataperson=[
                'estatus_id' => 1,
                'nombre' => $request['nombre'],
                'primerApellido' => $request['pApellido'],
                'segundoApellido' => $request['sApellido'],
                'email' => $request['email'],
                'tipo_persona' => $request['rol'],
            ];
            $persona = new Persona($dataperson);
            $persona->save();
            $aux = $persona['id'];

            User::create([
                'persona_id' => $aux,
                'name' => $validated['nombre'].' '. $validated['pApellido'].' '. $validated['sApellido'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ])->assignRole($request['rol']);

            DB::commit();
            Session::flash('status', "Se ha agregado correctamente el registro");
            Session::flash('status_type', 'success');
            return redirect(route('user.index'));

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
    public function edit($id){
        $roles = Role::all();

        $data = array();
        foreach($roles as $row){
            $data += [$row->name => $row->name];
        }
        $user= User::findOrFail($id);
        return view('admin.pages.usuarios.update', ['user'=>$user, 'roles'=>$data]);
    }
    public function update(Request $request, $id){
        try{
            DB::beginTransaction();
            $valida = User::where('email', '=', $request['email'])->first();
            $pasa = false;
            if ($valida != null){
                if ($valida->id == $id){
                    $pasa = true;
                }
                else {
                    Session::flash('status', "El correo ya se encuentra registrado");
                    Session::flash('status_type', 'warning');
                    return back();
                }
            }
            if($pasa){
                $validated = $request->validate([
                    'nombre' => ['required', 'string', 'max:40'],
                    'pApellido' => ['required', 'string', 'max:30'],
                    'sApellido' => ['required', 'string', 'max:30'],
                ]);
                $data = [
                    'name'=>$validated['nombre'].' '.$validated['pApellido'].' '.$validated['sApellido'],
                ];
                $dataperson = [
                  'nombre'=>$validated['nombre'],
                    'primerApellido'=>$validated['pApellido'],
                    'segundoApellido'=>$validated['sApellido']
                ];
            }

            else{
                $validated = $request->validate([
                    'nombre' => ['required', 'string', 'max:40'],
                    'pApellido' => ['required', 'string', 'max:30'],
                    'sApellido' => ['required', 'string', 'max:30'],
                    'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                ]);
                $data = [
                    'name'=>$validated['nombre'].' '.$validated['pApellido'].' '.$validated['sApellido'],
                    'email'=>$validated['email'],
                ];
                $dataperson = [
                    'nombre'=>$validated['nombre'],
                    'primerApellido'=>$validated['pApellido'],
                    'segundoApellido'=>$validated['sApellido'],
                    'email'=>$validated['email'],
                ];
            }

            //dd($validated);
            $user = User::findOrFail($id);
            $persona = Persona::findOrFail($user->persona_id);
            $user->update($data);
            $persona->update($dataperson);

            DB::commit();
            Session::flash('status', "Se ha modificado correctamente el registro");
            Session::flash('status_type', 'success');
            return redirect(route('user.index'));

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

    }
    public function destroy($id){

    }
}
