<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Marca extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'marca';
    protected $fillable = ['nombre', 'descripcion'];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
}
