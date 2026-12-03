<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaketHint extends Model
{
    protected $table = 'paket_hint';

    protected $fillable = ['nama', 'harga_rupiah', 'jumlah_hint', 'aktif', 'urutan'];

    protected function casts(): array
    {
        return ['harga_rupiah' => 'integer', 'jumlah_hint' => 'integer', 'aktif' => 'boolean', 'urutan' => 'integer'];
    }

    public function scopeAktif(Builder $query): Builder { return $query->where('aktif', true); }
    public function transaksi(): HasMany { return $this->hasMany(TransaksiHint::class, 'paket_hint_id'); }
}
