<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Persona;
use App\Models\Cliente;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:50'],
            'ape1' => ['required', 'string', 'max:40'],
            'ape2' => ['string', 'max:40'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        $dataperson=[
            'estatus_id' => 1,
            'nombre' => $data['name'],
            'primerApellido' => $data['ape1'],
            'segundoApellido' => $data['ape2'],
            'email' => $data['email'],
            'tipo_persona' => 'Cliente'
        ];
        $persona = new Persona($dataperson);
        $persona->save();
        $aux = $persona['id'];

        $datacliente = [
            'persona_id'=>$aux,
            'nombreUsuario'=>$data['name'].' '.$data['ape1'].' '.$data['ape2'],
        ];
        $cliente = new Cliente($datacliente);
        $cliente->save();

        return User::create([
            'persona_id' => $aux,
            'name' => $data['name'].' '.$data['ape1']. ' ' .$data['ape2'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ])->assignRole('cliente');
    }
}
