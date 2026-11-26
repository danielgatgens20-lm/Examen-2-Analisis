<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guia extends Model
{
    use HasFactory;

    protected $table = 'guias';

    protected $fillable = ['nombre', 'telefono'];

    /*
     * Salida (0..*) --> Guia (0..1) es UNIDIRECCIONAL (la flecha apunta a Guia).
     * Por eso Guia NO expone una relacion salidas(): desde el guia no se navega
     * hacia sus salidas. La llave foranea guia_id vive en la tabla salidas.
     */
}
