<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetalleVenta extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'detalleventa';
    protected $fillable = ['venta_id', 'carrito_id'];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
}
