<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Postulacion extends Model
{
    protected $table = 'postulaciones';

    protected $fillable = ['user_id', 'convocatoria_id', 'estado'];

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Convocatoria, $this> */
    public function convocatoria(): BelongsTo
    {
        return $this->belongsTo(Convocatoria::class);
    }

    /** @return HasOne<Asistencia, $this> */
    public function asistencia(): HasOne
    {
        return $this->hasOne(Asistencia::class);
    }

    /** @return HasOne<Constancia, $this> */
    public function constancia(): HasOne
    {
        return $this->hasOne(Constancia::class);
    }

    /** @return array<int, mixed> */
    public static function idsConvocatoriasDe(int $userId): array
    {
        return static::where('user_id', $userId)->pluck('convocatoria_id')->all();
    }

    public static function registrar(int $userId, int $convocatoriaId): bool
    {
        $postulacion = static::firstOrCreate(
            ['user_id' => $userId, 'convocatoria_id' => $convocatoriaId],
            ['estado' => 'pendiente']
        );

        return $postulacion->wasRecentlyCreated;
    }

    /** @return Collection<int, static> */
    public static function delUsuario(int $userId): Collection
    {
        return static::with(['convocatoria', 'asistencia'])
            ->where('user_id', $userId)
            ->latest()
            ->get();
    }

    /** @return Collection<int, static> */
    public static function todas(): Collection
    {
        return static::with(['user', 'convocatoria'])->latest()->get();
    }

    /** @return Collection<int, static> */
    public static function aprobadas(): Collection
    {
        return static::with(['user', 'convocatoria', 'asistencia'])
            ->where('estado', 'aprobada')
            ->latest()
            ->get();
    }

    public function cambiarEstado(string $estado): void
    {
        $this->update(['estado' => $estado]);
    }
}
