<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Representante extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'representante';
    protected $fillable = ['persona_id', 'frecuenciaVisita', 'diasVisita'];
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
}
