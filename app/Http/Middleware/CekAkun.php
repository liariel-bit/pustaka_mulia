<?php

namespace App\Http\Middleware;

use App\Services\AntreanBuku;
use App\Services\PengambilanBuku;
use App\Services\PengingatJatuhTempo;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CekAkun
{
    public function __construct(
        private PengingatJatuhTempo $pengingat,
        private AntreanBuku $antrean,
        private PengambilanBuku $pengambilan,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        if ($user->is_active === false) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun ini dinonaktifkan. Hubungi petugas perpustakaan.']);
        }

        // password sementara dari admin harus diganti dulu
        if ($user->must_change_password && ! $request->routeIs('profile.edit', 'password.update', 'logout')) {
            return redirect()->route('profile.edit')
                ->with('error', 'Ganti dulu password sementaramu di bagian Ubah password.');
        }

        // cukup sekali per hari untuk tiap anggota
        if (! $user->isAdmin() && Cache::add("pengingat-{$user->id}-".today()->toDateString(), true, now()->addDay())) {
            $this->pengingat->untuk($user);
        }

        // buku yang tidak diambil dan giliran antrean yang lewat batas dilepas
        if (Cache::add('cek-antrean', true, now()->addMinutes(10))) {
            $this->pengambilan->prosesKedaluwarsa();
            $this->antrean->prosesKedaluwarsa();
        }

        return $next($request);
    }
}
