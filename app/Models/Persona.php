<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Persona extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'persona';
    protected $fillable = ['estatus_id', 'nombre', 'primerApellido', 'segundoApellido', 'curp',
        'fechaNacimiento', 'genero', 'email', 'telefono', 'movil', 'tipo_persona', 'imagen'];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];

    public function cliente(){
        return $this->hasOne('App\Models\Cliente', 'persona_id', 'id')->withTrashed();
    }
}
