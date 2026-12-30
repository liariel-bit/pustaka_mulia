<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Web ini tidak memakai filter berbentuk array, jadi alamat seperti ?q[]=a diabaikan
// supaya tidak berakhir jadi halaman error.
class RapikanPencarian
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->query->replace(array_filter($request->query->all(), fn ($nilai) => ! is_array($nilai)));

        return $next($request);
    }
}
