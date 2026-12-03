<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiHint extends Model
{
    protected $table = 'transaksi_hint';

    protected $fillable = [
        'kode_transaksi', 'pengguna_id', 'paket_hint_id', 'nama_paket', 'nominal_rupiah',
        'jumlah_hint', 'status', 'expires_at', 'bukti_path', 'alasan_penolakan', 'waktu_persetujuan', 'disetujui_oleh',
    ];

    protected function casts(): array
    {
        return [
            'nominal_rupiah' => 'integer',
            'jumlah_hint' => 'integer',
            'waktu_persetujuan' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public static function kedaluwarsakanMenungguBukti(?int $penggunaId = null): int
    {
        return self::query()
            ->where('status', 'menunggu_bukti')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->when($penggunaId, fn ($query) => $query->where('pengguna_id', $penggunaId))
            ->update(['status' => 'kedaluwarsa', 'updated_at' => now()]);
    }

    public function pengguna(): BelongsTo { return $this->belongsTo(Pengguna::class, 'pengguna_id'); }
    public function paketHint(): BelongsTo { return $this->belongsTo(PaketHint::class, 'paket_hint_id'); }
    public function adminPenyetuju(): BelongsTo { return $this->belongsTo(Pengguna::class, 'disetujui_oleh'); }
}
