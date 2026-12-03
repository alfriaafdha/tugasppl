<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KreditHint extends Model
{
    protected $table = 'kredit_hint';

    protected $fillable = ['pengguna_id', 'gratis_sisa', 'berbayar_sisa'];

    protected function casts(): array
    {
        return ['gratis_sisa' => 'integer', 'berbayar_sisa' => 'integer'];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }
}
