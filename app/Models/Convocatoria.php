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
     * Busca convocatorias por texto, ONG y fecha minima.
     *
     * @param  array<string, string>  $filtros  Claves: buscar, ong, desde
     * @return Collection<int, Convocatoria>
     */
    public static function buscar(array $filtros): Collection
    {
        $consulta = self::query();

        if (! empty($filtros['buscar'])) {
            $consulta->whereAny(['actividad', 'ong', 'ubicacion'], 'like', '%'.$filtros['buscar'].'%');
        }

        if (! empty($filtros['ong'])) {
            $consulta->where('ong', $filtros['ong']);
        }

        if (! empty($filtros['desde'])) {
            $consulta->whereDate('fecha', '>=', $filtros['desde']);
        }

        return $consulta->orderBy('fecha')->get();
    }

    /**
     * @return array<int|string, mixed>
     */
    public static function ongs(): array
    {
        return static::query()->distinct()->orderBy('ong')->pluck('ong')->all();
    }

    /**
     * @param  array<string, mixed>  $datos  Datos ya validados
     */
    public static function crear(array $datos): self
    {
        return static::create($datos);
    }

    /**
     * @param  array<string, mixed>  $datos  Datos ya validados
     */
    public function actualizarDatos(array $datos): void
    {
        $this->update($datos);
    }

    public function tieneAprobadas(): bool
    {
        return $this->postulaciones()->where('estado', 'aprobada')->exists();
    }
}
