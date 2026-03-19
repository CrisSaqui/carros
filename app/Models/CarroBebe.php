<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarroBebe extends Model
{
    use HasFactory;

    protected $table = 'carros_bebe';

    protected $fillable = [
        'Marca',
        'Modelo',
        'Color',
        'Tipo',
        'sku',
        'Precio',
    ];
}
