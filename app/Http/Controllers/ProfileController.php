<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\BookQueue;
use App\Services\AntreanBuku;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill(collect($request->validated())->except('avatar')->all());

        $fotoLama = $user->avatar;

        if ($request->hasFile('avatar')) {
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        } elseif ($request->boolean('remove_avatar')) {
            $user->avatar = null;
        }

        if ($fotoLama && $fotoLama !== $user->avatar) {
            Storage::disk('public')->delete($fotoLama);
        }

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // kalau akun dihapus saat masih meminjam, catatan pinjamannya ikut hilang dan stok tidak kembali
        if ($user->loans()->whereIn('status', ['siap_diambil', 'dipinjam'])->exists()) {
            return Redirect::route('profile.edit')
                ->with('error', 'Kembalikan atau batalkan dulu semua peminjamanmu sebelum menghapus akun.');
        }

        if ($user->loans()->dendaBelumLunas()->exists()) {
            return Redirect::route('profile.edit')
                ->with('error', 'Lunasi dulu dendamu sebelum menghapus akun.');
        }

        // catatan pinjaman ikut terhapus, jadi foto KTM dan antreannya juga dibereskan
        $fotoKtm = $user->loans()->whereNotNull('ktm_photo')->pluck('ktm_photo')->all();
        $bukuTerkait = $user->loans()->where('status', 'diajukan')->pluck('book_id')
            ->merge(BookQueue::where('user_id', $user->id)->pluck('book_id'))->unique();

        Auth::logout();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        Storage::disk('local')->delete($fotoKtm);
        $bukuTerkait->each(fn ($id) => app(AntreanBuku::class)->proses($id));

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
