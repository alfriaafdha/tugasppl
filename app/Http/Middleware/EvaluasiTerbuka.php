<?php

namespace App\Http\Middleware;

use App\Services\Progres\ProgresService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EvaluasiTerbuka
{
    public function __construct(protected ProgresService $progresService)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if (! $user) {
            return redirect('/')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        if (! $this->progresService->evaluasiTerbuka($user)) {
            $sisa = $this->progresService->jumlahMateriTersisa($user);
            return redirect('/dashboard')->with(
                'error',
                "Evaluasi Akhir Belum Terbuka. Selesaikan {$sisa} materi yang tersisa terlebih dahulu."
            );
        }

        return $next($request);
    }
}
