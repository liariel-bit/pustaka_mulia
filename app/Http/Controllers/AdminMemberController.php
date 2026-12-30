<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminMemberController extends Controller
{
    public function index(Request $request)
    {
        $sort = in_array($request->sort, ['name', 'loans_count', 'created_at']) ? $request->sort : 'name';
        $dir = $request->dir === 'desc' ? 'desc' : 'asc';

        $members = User::where('role', 'anggota')
            ->withCount([
                'loans' => fn ($q) => $q->disetujui(),
                'loans as active_loans_count' => fn ($q) => $q->where('status', 'dipinjam'),
            ])
            ->when($request->q, fn ($query, $q) => $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('nim', 'like', "%{$q}%");
            }))
            ->orderBy($sort, $dir)
            ->paginate(10)
            ->withQueryString();

        return view('admin.members', compact('members'));
    }

    public function show(User $member)
    {
        $this->pastikanAnggota($member);

        return view('admin.members.show', [
            'member' => $member,
            'loans' => $member->loans()->with('book')->latest('id')->paginate(10),
            'active' => $member->loans()->where('status', 'dipinjam')->count(),
            'total' => $member->loans()->disetujui()->count(),
            'unpaid' => (int) $member->loans()->dendaBelumLunas()->sum('fine'),
        ]);
    }

    public function edit(User $member)
    {
        $this->pastikanAnggota($member);

        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, User $member)
    {
        $this->pastikanAnggota($member);

        $member->update($request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($member->id)],
            'nim'     => ['nullable', 'string', 'max:20'],
            'prodi'   => ['nullable', 'string', 'max:100'],
            'phone'   => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
        ]));

        return redirect()->route('admin.members.show', $member)->with('success', 'Data anggota diperbarui.');
    }

    // Password sementara hanya ditampilkan sekali dan wajib diganti saat anggota masuk.
    public function resetPassword(User $member)
    {
        $this->pastikanAnggota($member);

        $sementara = Str::password(12, symbols: false);

        $member->forceFill([
            'password' => $sementara,
            'must_change_password' => true,
            'remember_token' => Str::random(60),
        ])->save();

        // keluarkan akun ini dari semua perangkat
        if (config('session.driver') === 'database') {
            DB::table(config('session.table'))->where('user_id', $member->id)->delete();
        }

        return back()->with('password_sementara', $sementara);
    }

    public function toggle(User $member)
    {
        $this->pastikanAnggota($member);

        $member->forceFill(['is_active' => ! $member->is_active])->save();

        return back()->with('success', $member->is_active ? 'Akun anggota diaktifkan.' : 'Akun anggota dinonaktifkan.');
    }

    // akun admin tidak boleh diubah lewat menu anggota
    private function pastikanAnggota(User $member): void
    {
        abort_if($member->isAdmin(), 404);
    }
}
