<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonaGrupo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'persona_grupos';

    protected $fillable = [
        'persona_id',
        'grupo_id',
        'rol_id',
    ];

    public function Grupo()
    {
        return $this->belongsTo(Grupo::class);
    }

    public function Rol()
    {
        return $this->belongsTo(Rol::class);
    }
}
