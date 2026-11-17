<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Convocatoria extends Model
{
    protected $fillable = ['actividad', 'ong', 'descripcion', 'fecha', 'ubicacion', 'cupos'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    /** @return HasMany<Postulacion, $this> */
    public function postulaciones(): HasMany
    {
        return $this->hasMany(Postulacion::class);
    }

    /**
     * @return Collection<int, Convocatoria>
     */
    public static function listado(): Collection
    {
        return static::orderBy('fecha')->get();
    }

    /**
     * @param  array<string, mixed>  $datos  Datos ya validados
     */
    public static function crear(array $datos): self
    {
        return static::create($datos);
    }
}
