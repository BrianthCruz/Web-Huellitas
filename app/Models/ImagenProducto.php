<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ImagenProducto extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'imagenproducto';
    protected $fillable = ['producto_id', 'urlImagen'];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
}
