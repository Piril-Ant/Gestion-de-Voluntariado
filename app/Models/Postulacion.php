<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
