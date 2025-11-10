<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaRBM extends Model
{
    use HasFactory;

    protected $table = 'categorias_rbm';
    protected $fillable = ['nombre', 'descripcion', 'stock', 'precio'];
    public $timestamps = false;
}
