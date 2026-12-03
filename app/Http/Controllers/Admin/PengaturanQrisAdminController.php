<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengaturanQris;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PengaturanQrisAdminController extends Controller
{
    public function index(): View
    {
        return view('admin.monetisasi.qris', ['pengaturan' => PengaturanQris::tunggal()]);
    }

    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_pemilik' => ['nullable', 'string', 'max:150'],
            'instruksi' => ['nullable', 'string', 'max:1500'],
            'gambar_qris' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'gambar_qris.image' => 'QRIS harus berupa gambar.',
            'gambar_qris.mimes' => 'Format QRIS yang diterima: JPG, PNG, atau WEBP.',
            'gambar_qris.max' => 'Ukuran QRIS maksimal 5 MB.',
        ]);

        $pengaturan = PengaturanQris::tunggal();
        $pathLama = $pengaturan->gambar_path;
        if ($request->hasFile('gambar_qris')) {
            $data['gambar_path'] = $request->file('gambar_qris')->store('pengaturan/qris', 'public');
        }
        unset($data['gambar_qris']);
        $pengaturan->update($data);

        if ($request->hasFile('gambar_qris') && $pathLama) {
            Storage::disk('public')->delete($pathLama);
        }

        return back()->with('success', 'Pengaturan QRIS berhasil disimpan. QRIS terbaru akan dipakai semua paket.');
    }
}
