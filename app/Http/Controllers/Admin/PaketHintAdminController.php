<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaketHint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class PaketHintAdminController extends Controller
{
    public function index(): View
    {
        $paketList = PaketHint::orderBy('urutan')->orderBy('id')->get();
        return view('admin.monetisasi.paket', compact('paketList'));
    }

    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:80', 'unique:paket_hint,nama'],
            'harga_rupiah' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'jumlah_hint' => ['required', 'integer', 'min:1', 'max:10000'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:10000'],
        ]);
        $data['aktif'] = true;
        $data['urutan'] ??= (int) PaketHint::max('urutan') + 1;
        PaketHint::create($data);

        return back()->with('success', 'Paket Hint berhasil ditambahkan.');
    }

    public function perbarui(Request $request, PaketHint $paket): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:80', Rule::unique('paket_hint', 'nama')->ignore($paket->id)],
            'harga_rupiah' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'jumlah_hint' => ['required', 'integer', 'min:1', 'max:10000'],
            'urutan' => ['required', 'integer', 'min:0', 'max:10000'],
        ]);
        $paket->update($data);

        return back()->with('success', 'Perubahan paket berhasil disimpan. Transaksi lama tetap memakai harga dan jumlah semula.');
    }

    public function ubahStatus(PaketHint $paket): RedirectResponse
    {
        $paket->update(['aktif' => ! $paket->aktif]);
        return back()->with('success', $paket->aktif ? 'Paket diaktifkan.' : 'Paket dinonaktifkan.');
    }
}
