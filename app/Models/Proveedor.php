<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Proveedor extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'proveedor';
    protected $fillable = ['representante_id', 'direccion_id', 'razonSocial', 'rfc', 'email'];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
}
