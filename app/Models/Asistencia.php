<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asistencia extends Model
{
    protected $fillable = ['postulacion_id', 'presente', 'horas'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['presente' => 'boolean'];
    }

    /** @return BelongsTo<Postulacion, $this> */
    public function postulacion(): BelongsTo
    {
        return $this->belongsTo(Postulacion::class);
    }

    /**
     * @param  int  $postulacionId  Postulacion a la que pertenece
     * @param  bool  $presente  true si asistio
     * @param  int  $horas  Horas de participacion
     */
    public static function registrar(int $postulacionId, bool $presente, int $horas): self
    {
        $asistencia = static::updateOrCreate(
            ['postulacion_id' => $postulacionId],
            ['presente' => $presente, 'horas' => $presente ? $horas : 0]
        );

        if ($presente) {
            Constancia::emitirPara($postulacionId, $horas);
        } else {
            Constancia::retirarDe($postulacionId);
        }

        return $asistencia;
    }
}
