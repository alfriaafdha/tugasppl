<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KreditHint;
use App\Models\TransaksiHint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TransaksiHintAdminController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'status' => ['nullable', 'in:menunggu_bukti,pending,approved,rejected,kedaluwarsa'],
            'cari' => ['nullable', 'string', 'max:100'],
        ]);

        TransaksiHint::kedaluwarsakanMenungguBukti();

        $transaksi = TransaksiHint::with('pengguna')
            ->when($data['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($data['cari'] ?? null, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('kode_transaksi', 'like', "%{$cari}%")
                        ->orWhereHas('pengguna', fn ($pengguna) => $pengguna
                            ->where('nama', 'like', "%{$cari}%")
                            ->orWhere('email', 'like', "%{$cari}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.monetisasi.transaksi.index', compact('transaksi'));
    }

    public function show(TransaksiHint $transaksi): View
    {
        TransaksiHint::kedaluwarsakanMenungguBukti();
        $transaksi->refresh();
        $transaksi->load(['pengguna', 'paketHint', 'adminPenyetuju']);

        return view('admin.monetisasi.transaksi.show', compact('transaksi'));
    }

    public function bukti(TransaksiHint $transaksi): BinaryFileResponse
    {
        abort_unless($transaksi->bukti_path && Storage::disk('local')->exists($transaksi->bukti_path), 404);

        return response()->file(Storage::disk('local')->path($transaksi->bukti_path), [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function setujui(TransaksiHint $transaksi): RedirectResponse
    {
        DB::transaction(function () use ($transaksi): void {
            $terkunci = TransaksiHint::whereKey($transaksi->id)->lockForUpdate()->firstOrFail();
            abort_unless($terkunci->status === 'pending', 409, 'Transaksi sudah diproses atau belum memiliki bukti pembayaran.');
            abort_unless($terkunci->bukti_path && Storage::disk('local')->exists($terkunci->bukti_path), 409, 'Bukti pembayaran tidak ditemukan.');

            // Conditional update mencegah approval ganda, termasuk pada SQLite.
            $berhasilKlaim = TransaksiHint::whereKey($terkunci->id)
                ->where('status', 'pending')
                ->update([
                    'status' => 'approved',
                    'waktu_persetujuan' => now(),
                    'disetujui_oleh' => Auth::id(),
                    'updated_at' => now(),
                ]);
            abort_unless($berhasilKlaim === 1, 409, 'Transaksi ini sudah disetujui Admin lain.');

            $kredit = KreditHint::firstOrCreate(
                ['pengguna_id' => $terkunci->pengguna_id],
                ['gratis_sisa' => 3, 'berbayar_sisa' => 0]
            );
            $kredit = KreditHint::whereKey($kredit->id)->lockForUpdate()->firstOrFail();
            $kredit->berbayar_sisa += $terkunci->jumlah_hint;
            $kredit->save();
        });

        return back()->with('success', "Transaksi {$transaksi->kode_transaksi} disetujui. Kredit Hint sudah ditambahkan.");
    }

    public function tolak(Request $request, TransaksiHint $transaksi): RedirectResponse
    {
        $data = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        DB::transaction(function () use ($transaksi, $data): void {
            $terkunci = TransaksiHint::whereKey($transaksi->id)->lockForUpdate()->firstOrFail();
            abort_unless($terkunci->status === 'pending', 409, 'Hanya transaksi Pending yang dapat ditolak.');

            $tertolak = TransaksiHint::whereKey($terkunci->id)
                ->where('status', 'pending')
                ->update([
                    'status' => 'rejected',
                    'alasan_penolakan' => $data['alasan_penolakan'],
                    'updated_at' => now(),
                ]);
            abort_unless($tertolak === 1, 409, 'Transaksi ini sudah diproses Admin lain.');
        });

        return back()->with('success', "Transaksi {$transaksi->kode_transaksi} ditolak. Kredit tidak ditambahkan.");
    }
}
