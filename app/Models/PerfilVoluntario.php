<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerfilVoluntario extends Model
{
    protected $fillable = ['user_id', 'habilidades', 'intereses', 'experiencia'];

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function deUsuario(int $userId): ?self
    {
        return static::where('user_id', $userId)->first();
    }

    /** @param array<string, mixed> $datos */
    public static function guardarPara(int $userId, array $datos): self
    {
        return static::updateOrCreate(['user_id' => $userId], $datos);
    }
}
