<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerfilOng extends Model
{
    protected $fillable = ['user_id', 'nombre', 'descripcion', 'contacto', 'sitio_web'];

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function deUsuario(int $userId): ?self
    {
        return static::where('user_id', $userId)->first();
    }

    /**
     * @param  array<string, mixed>  $datos  Datos ya validados
     */
    public static function guardarPara(int $userId, array $datos): self
    {
        return static::updateOrCreate(['user_id' => $userId], $datos);
    }
}
