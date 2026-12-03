<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenggunaanHint extends Model
{
    protected $table = 'penggunaan_hint';

    protected $fillable = ['pengguna_id', 'sesi_kuis_id', 'soal_kuis_id', 'sumber_kredit', 'digunakan_pada'];

    protected function casts(): array
    {
        return ['digunakan_pada' => 'datetime'];
    }

    public function pengguna(): BelongsTo { return $this->belongsTo(Pengguna::class, 'pengguna_id'); }
    public function sesiKuis(): BelongsTo { return $this->belongsTo(SesiKuis::class, 'sesi_kuis_id'); }
    public function soalKuis(): BelongsTo { return $this->belongsTo(SoalKuis::class, 'soal_kuis_id'); }
}
