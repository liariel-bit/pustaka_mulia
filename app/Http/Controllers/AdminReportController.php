<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Services\EksporLaporan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use ZipArchive;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.report', $this->data($request));
    }

    public function excel(Request $request, EksporLaporan $ekspor)
    {
        if (! class_exists(ZipArchive::class)) {
            return back()->with('error', 'Ekstensi PHP zip belum aktif di server, jadi ekspor Excel belum bisa dipakai.');
        }

        $data = $this->data($request);
        $tanggal = fn ($nilai) => $nilai?->format('d/m/Y') ?? '-';
        $status = ['dipinjam' => 'Dipinjam', 'dikembalikan' => 'Dikembalikan', 'hilang' => 'Hilang', 'rusak' => 'Rusak'];

        $peminjaman = [['No', 'Anggota', 'NIM', 'Program studi', 'Buku', 'Tanggal pinjam', 'Jatuh tempo', 'Tanggal selesai', 'Status']];
        foreach ($data['loans'] as $i => $loan) {
            $peminjaman[] = [
                $i + 1, $loan->user->name, $loan->nim, $loan->prodi, $loan->book->title,
                $tanggal($loan->loan_date), $tanggal($loan->due_date), $tanggal($loan->return_date), $status[$loan->status],
            ];
        }

        $denda = [['No', 'Anggota', 'Buku', 'Tanggal selesai', 'Denda telat (Rp)', 'Biaya ganti (Rp)', 'Total (Rp)', 'Tanggal lunas']];
        foreach ($data['fines'] as $i => $loan) {
            $denda[] = [
                $i + 1, $loan->user->name, $loan->book->title, $tanggal($loan->return_date),
                $loan->fine - $loan->replacement_fee, $loan->replacement_fee, $loan->fine,
                $loan->fine_paid_at ? $tanggal($loan->fine_paid_at) : 'Belum lunas',
            ];
        }

        return response()->download(
            $ekspor->xlsx(['Peminjaman' => $peminjaman, 'Denda' => $denda]),
            'laporan-'.$data['awal']->format('Y-m').'.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        )->deleteFileAfterSend();
    }

    private function data(Request $request): array
    {
        $request->validate(['bulan' => ['nullable', 'date_format:Y-m']]);

        $awal = $request->bulan
            ? Carbon::createFromFormat('!Y-m', $request->bulan)
            : now()->startOfMonth();
        $rentang = [$awal->copy()->startOfMonth(), $awal->copy()->endOfMonth()];

        // peminjaman yang dimulai bulan ini
        $loans = Loan::with(['user', 'book'])->disetujui()
            ->whereBetween('loan_date', $rentang)
            ->orderBy('loan_date')->orderBy('id')->get();

        // denda dari buku yang diterima bulan ini
        $fines = Loan::with(['user', 'book'])
            ->where('fine', '>', 0)
            ->whereBetween('return_date', $rentang)
            ->orderBy('return_date')->orderBy('id')->get();

        return [
            'awal' => $awal,
            'loans' => $loans,
            'fines' => $fines,
            'returned' => Loan::where('status', 'dikembalikan')->whereBetween('return_date', $rentang)->count(),
            'lostOrDamaged' => Loan::whereIn('status', ['hilang', 'rusak'])->whereBetween('return_date', $rentang)->count(),
            'fineTotal' => $fines->sum('fine'),
            'finePaid' => (int) Loan::whereBetween('fine_paid_at', $rentang)->sum('fine'),
        ];
    }
}
