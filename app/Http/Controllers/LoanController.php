<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookQueue;
use App\Models\Loan;
use App\Models\User;
use App\Notifications\Pemberitahuan;
use App\Services\AntreanBuku;
use App\Services\AturanPinjam;
use App\Services\PengambilanBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LoanController extends Controller
{
    public function __construct(private AturanPinjam $aturan, private AntreanBuku $antrean) {}

    public function create(Book $book)
    {
        if ($pesan = $this->aturan->alasanDitolak(auth()->user(), $book)) {
            return redirect()->route('catalog.show', $book)->with('error', $pesan);
        }

        return view('loans.create', ['book' => $book, 'user' => auth()->user()]);
    }

    public function store(Request $request, Book $book)
    {
        if ($pesan = $this->aturan->alasanDitolak($request->user(), $book)) {
            return redirect()->route('catalog.show', $book)->with('error', $pesan);
        }

        $data = $request->validate([
            'nim'       => ['required', 'string', 'max:20'],
            'prodi'     => ['required', 'string', 'max:100'],
            'phone'     => ['required', 'string', 'max:20'],
            'ktm_photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'required'        => ':attribute wajib diisi.',
            'max.string'      => ':attribute maksimal :max karakter.',
            'ktm_photo.image' => 'Foto KTM harus berupa gambar.',
            'ktm_photo.mimes' => 'Foto KTM harus berformat JPG atau PNG.',
            'ktm_photo.max'   => 'Ukuran foto KTM maksimal 2 MB.',
            'ktm_photo.uploaded' => 'Foto KTM gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
        ], [
            'nim' => 'NIM', 'prodi' => 'Program studi', 'phone' => 'Nomor HP', 'ktm_photo' => 'Foto KTM',
        ]);

        // disimpan di storage privat supaya tidak bisa dibuka lewat URL publik
        $data['ktm_photo'] = $request->file('ktm_photo')->store('ktm', 'local');

        // akun dan buku dikunci supaya klik ganda tidak menembus batas pinjam
        $pesan = DB::transaction(function () use ($data, $book) {
            $user = User::lockForUpdate()->findOrFail(auth()->id());
            $book = Book::lockForUpdate()->findOrFail($book->id);

            if ($pesan = $this->aturan->alasanDitolak($user, $book)) {
                return $pesan;
            }

            // tanggal pinjam dan jatuh tempo akan diatur ulang saat admin menyetujui
            Loan::create($data + [
                'user_id'   => $user->id,
                'book_id'   => $book->id,
                'loan_date' => now(),
                'due_date'  => now()->addDays(config('perpustakaan.masa_pinjam')),
                'status'    => 'diajukan',
            ]);

            // disimpan ke profil supaya tidak perlu diketik ulang
            $user->update(collect($data)->only(['nim', 'prodi', 'phone'])->all());

            BookQueue::where('user_id', $user->id)->where('book_id', $book->id)->delete();

            return null;
        });

        if ($pesan) {
            Storage::disk('local')->delete($data['ktm_photo']);

            return redirect()->route('catalog.show', $book)->with('error', $pesan);
        }

        User::kabariAdmin(new Pemberitahuan(
            'Pengajuan peminjaman baru',
            $request->user()->name." ingin meminjam {$book->title}.",
            route('admin.loans.index', ['status' => 'pengajuan'], false),
        ));

        return redirect()->route('catalog.show', $book)
            ->with('success', 'Pengajuan peminjaman terkirim. Tunggu persetujuan admin.');
    }

    public function batalkan(Loan $loan, PengambilanBuku $pengambilan)
    {
        $this->pastikanMilikSendiri($loan);

        // sudah disetujui tapi belum diambil
        if ($pengambilan->lepas($loan)) {
            return back()->with('success', 'Peminjaman dibatalkan.');
        }

        // syarat status di query mencegah tabrakan dengan persetujuan admin
        $berhasil = Loan::whereKey($loan->id)->where('status', 'diajukan')->update(['status' => 'dibatalkan']);

        if (! $berhasil) {
            return back()->with('error', 'Pengajuan ini sudah diproses admin.');
        }

        $loan->refresh()->bereskanKtm();
        $this->antrean->proses($loan->book_id);

        return back()->with('success', 'Pengajuan peminjaman dibatalkan.');
    }

    public function perpanjang(Loan $loan)
    {
        $this->pastikanMilikSendiri($loan);

        $pesan = DB::transaction(function () use ($loan) {
            $loan = Loan::lockForUpdate()->findOrFail($loan->id);

            if ($pesan = $loan->alasanTidakBisaPerpanjang()) {
                return $pesan;
            }

            $loan->update([
                'due_date' => $loan->due_date->copy()->addDays(config('perpustakaan.lama_perpanjang')),
                'extended_count' => $loan->extended_count + 1,
            ]);

            return null;
        });

        return $pesan
            ? back()->with('error', $pesan)
            : back()->with('success', 'Masa pinjam diperpanjang sampai '.$loan->fresh()->due_date->translatedFormat('d M Y').'.');
    }

    public function kembalikan(Loan $loan)
    {
        $this->pastikanMilikSendiri($loan);

        if ($loan->status !== 'dipinjam') {
            return back()->with('error', 'Buku ini tidak sedang kamu pinjam.');
        }

        if ($loan->return_requested_at) {
            return back()->with('error', 'Pengembalian sedang menunggu konfirmasi admin.');
        }

        $loan->update(['return_requested_at' => now()]);

        User::kabariAdmin(new Pemberitahuan(
            'Pengajuan pengembalian',
            auth()->user()->name." akan mengembalikan {$loan->book->title}.",
            route('admin.loans.index', ['status' => 'pengembalian'], false),
        ));

        return back()->with('success', 'Pengembalian diajukan. Segera serahkan bukunya, denda dihitung sampai buku diterima petugas.');
    }

    private function pastikanMilikSendiri(Loan $loan): void
    {
        abort_unless($loan->user_id == auth()->id(), 403);
    }
}
