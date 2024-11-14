<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Grupo extends Model
{
    use HasFactory, softDeletes;
    protected $table = 'grupos';

    protected $fillable = [
        'nombre',
        'biografia',
        'foto',
    ];

    public function PersonaGrupo()
    {
        return $this->hasMany(PersonaGrupo::class);
    }

    public function Rol()
    {
        return $this->hasManyThrough(Rol::class, PersonaGrupo::class);
    }
}
