<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\PaketHint;
use App\Models\PengaturanQris;
use App\Models\TransaksiHint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PembelianHintController extends Controller
{
    public function buatPesanan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'paket_hint_id' => ['required', 'integer', 'exists:paket_hint,id'],
        ]);
        $paket = PaketHint::aktif()->findOrFail($data['paket_hint_id']);

        $transaksi = TransaksiHint::create([
            'kode_transaksi' => 'HINT-' . Str::upper(Str::random(14)),
            'pengguna_id' => Auth::id(),
            'paket_hint_id' => $paket->id,
            'nama_paket' => $paket->nama,
            'nominal_rupiah' => $paket->harga_rupiah,
            'jumlah_hint' => $paket->jumlah_hint,
            'status' => 'menunggu_bukti',
            'expires_at' => now()->addMinutes(5),
        ]);

        return redirect()->route('siswa.hint.pembayaran', $transaksi);
    }

    public function pembayaran(TransaksiHint $transaksi): View
    {
        $this->pastikanMilikSiswa($transaksi);
        TransaksiHint::kedaluwarsakanMenungguBukti(Auth::id());
        $transaksi->refresh();
        $transaksi->load('paketHint');
        $instruksi = (string) PengaturanQris::tunggal()->instruksi;
        $instruksi = preg_replace('/\s*Admin akan memeriksa bukti pembayaran secara manual sebelum kredit Hint ditambahkan\.?/iu', '', $instruksi);
        $instruksi = trim((string) $instruksi) ?: 'Bayar sesuai nominal paket.';

        return view('siswa.hint-pembayaran', [
            'transaksi' => $transaksi,
            'pengaturanQris' => PengaturanQris::tunggal(),
            'instruksiPembayaran' => $instruksi,
        ]);
    }

    public function unggahBukti(Request $request, TransaksiHint $transaksi): RedirectResponse
    {
        $this->pastikanMilikSiswa($transaksi);
        TransaksiHint::kedaluwarsakanMenungguBukti(Auth::id());
        $transaksi->refresh();
        abort_unless($transaksi->status === 'menunggu_bukti', 409, 'Transaksi ini sudah dikirim untuk diverifikasi atau sudah selesai.');

        $data = $request->validate([
            'bukti' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'bukti.required' => 'Pilih gambar bukti pembayaran terlebih dahulu.',
            'bukti.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti.mimes' => 'Format bukti yang diterima: JPG, PNG, atau WEBP.',
            'bukti.max' => 'Ukuran bukti maksimal 5 MB.',
        ]);

        $pengaturanQris = PengaturanQris::tunggal();
        if (! $pengaturanQris->gambar_path || ! Storage::disk('public')->exists($pengaturanQris->gambar_path)) {
            return back()->withErrors(['bukti' => 'Pembayaran belum tersedia karena QRIS belum diatur oleh Admin.']);
        }

        $pathBaru = $data['bukti']->store('bukti-pembayaran-hint', 'local');
        $pathLama = $transaksi->bukti_path;

        $transaksi->update([
            'bukti_path' => $pathBaru,
            'status' => 'pending',
        ]);

        if ($pathLama) {
            Storage::disk('local')->delete($pathLama);
        }

        return redirect()->route('siswa.hint.riwayat')
            ->with('success', 'Bukti pembayaran berhasil dikirim. Silakan tunggu verifikasi Admin.');
    }

    public function riwayat(): View
    {
        TransaksiHint::kedaluwarsakanMenungguBukti(Auth::id());
        $transaksiList = Auth::user()->transaksiHint()->latest()->paginate(15);

        return view('siswa.hint-riwayat', compact('transaksiList'));
    }

    public function gambarQris(): BinaryFileResponse
    {
        $pengaturan = PengaturanQris::tunggal();
        abort_unless($pengaturan->gambar_path && Storage::disk('public')->exists($pengaturan->gambar_path), 404);

        return response()->file(Storage::disk('public')->path($pengaturan->gambar_path), [
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    private function pastikanMilikSiswa(TransaksiHint $transaksi): void
    {
        abort_unless($transaksi->pengguna_id === Auth::id(), 404);
    }
}
