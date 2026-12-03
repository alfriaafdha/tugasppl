<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenggunaAdminController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'peran' => ['nullable', 'in:siswa,guru,admin'],
        ]);
        $pengguna = Pengguna::with('kreditHint')
            ->when($data['peran'] ?? null, fn ($q, $peran) => $q->where('peran', $peran))
            ->when($data['cari'] ?? null, fn ($q, $cari) => $q->where(fn ($cariQuery) => $cariQuery
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('email', 'like', "%{$cari}%")))
            ->orderBy('nama')
            ->paginate(20)
            ->withQueryString();

        return view('admin.monetisasi.pengguna', compact('pengguna'));
    }
}
