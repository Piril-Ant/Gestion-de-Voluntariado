<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Constancia extends Model
{
    protected $fillable = ['postulacion_id', 'codigo', 'horas', 'emitida_en'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['emitida_en' => 'date'];
    }

    /** @return BelongsTo<Postulacion, $this> */
    public function postulacion(): BelongsTo
    {
        return $this->belongsTo(Postulacion::class);
    }

    public static function emitirPara(int $postulacionId, int $horas): self
    {
        return static::firstOrCreate(
            ['postulacion_id' => $postulacionId],
            [
                'codigo' => 'CONST-'.str_pad((string) $postulacionId, 5, '0', STR_PAD_LEFT).'-'.now()->format('Y'),
                'horas' => $horas,
                'emitida_en' => now(),
            ]
        );
    }

    public static function retirarDe(int $postulacionId): void
    {
        static::where('postulacion_id', $postulacionId)->delete();
    }

    /** @return Collection<int, static> */
    public static function delUsuario(int $userId): Collection
    {
        return static::with('postulacion.convocatoria')
            ->whereHas('postulacion', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->latest()
            ->get();
    }
}
