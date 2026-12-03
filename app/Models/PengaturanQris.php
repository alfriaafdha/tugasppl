<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanQris extends Model
{
    protected $table = 'pengaturan_qris';
    protected $fillable = ['nama_pemilik', 'gambar_path', 'instruksi'];
    public $incrementing = false;
    protected $keyType = 'int';

    public static function tunggal(): self
    {
        return self::firstOrCreate(['id' => 1]);
    }
}
