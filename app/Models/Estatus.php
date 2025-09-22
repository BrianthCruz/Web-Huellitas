<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Estatus extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'estatus';
    protected $fillable = ['nombre', 'descripcion'];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
}
