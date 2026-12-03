<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi_hint', function (Blueprint $table) {
            $table->timestamp('expires_at')->nullable()->after('status')->index();
        });

        DB::table('transaksi_hint')
            ->where('status', 'menunggu_bukti')
            ->orderBy('id')
            ->chunkById(200, function ($transaksiList): void {
                foreach ($transaksiList as $transaksi) {
                    DB::table('transaksi_hint')->where('id', $transaksi->id)->update([
                        'expires_at' => \Illuminate\Support\Carbon::parse($transaksi->created_at)->addMinutes(5),
                    ]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('transaksi_hint', function (Blueprint $table) {
            $table->dropIndex(['expires_at']);
            $table->dropColumn('expires_at');
        });
    }
};
