<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookQueue;
use App\Models\BookRequest;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Review;
use App\Models\UpcomingTitle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PerpustakaanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $budi;

    private User $sari;

    /** @var array<int, Book> */
    private array $buku = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        Storage::fake('public');

        if (DB::getDriverName() === 'sqlite') {
            DB::connection()->getPdo()->sqliteCreateFunction('DATE_FORMAT', fn ($d, $f) => substr($d, 0, 7), 2);
        }

        $this->travelTo('2026-12-10 10:00:00');
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->budi = User::factory()->create(['role' => 'anggota', 'name' => 'Budi']);
        $this->sari = User::factory()->create(['role' => 'anggota', 'name' => 'Sari']);
        $kategori = Category::create(['name' => 'Fiksi']);
        foreach (range(1, 6) as $i) {
            $this->buku[$i] = Book::create(['category_id' => $kategori->id, 'title' => "Buku {$i}", 'author' => 'Penulis', 'stock' => 1]);
        }
    }

    private function ajukan(User $user, int $i)
    {
        return $this->actingAs($user)->post(route('loans.store', $this->buku[$i]), [
            'nim' => '123', 'prodi' => 'Informatika', 'phone' => '0812', 'ktm_photo' => UploadedFile::fake()->image('ktm.jpg'),
        ]);
    }

    private function pinjam(User $user, int $i): Loan
    {
        $this->ajukan($user, $i);
        $loan = Loan::latest('id')->first();
        $this->actingAs($this->admin)->patch(route('admin.loans.approve-loan', $loan))->assertSessionHas('success');
        $this->patch(route('admin.loans.pickup', $loan))->assertSessionHas('success');

        return $loan->fresh();
    }

    private function terima(Loan $loan)
    {
        return $this->actingAs($this->admin)->patch(route('admin.loans.approve-return', $loan));
    }

    public function test_denda_dihitung_sampai_buku_diterima_lalu_bisa_dilunasi(): void
    {
        $loan = $this->pinjam($this->budi, 1);
        $this->travel(10)->days();
        $this->actingAs($this->budi)->patch(route('loans.return', $loan));
        $this->travel(30)->days();
        $this->terima($loan)->assertSessionHas('success');

        $this->assertSame(33000, $loan->fresh()->fine);
        $this->assertSame(1, $this->buku[1]->fresh()->stock);

        $this->ajukan($this->budi, 2)->assertSessionHas('error');
        $this->actingAs($this->budi)->patch(route('admin.loans.pay-fine', $loan))->assertForbidden();
        $this->actingAs($this->admin)->patch(route('admin.loans.pay-fine', $loan))->assertSessionHas('success');
        $this->patch(route('admin.loans.pay-fine', $loan))->assertSessionHas('error');
        $this->ajukan($this->budi, 2)->assertSessionHas('success');
    }

    public function test_batas_pinjam_tiga_buku_dan_yang_telat_ditolak(): void
    {
        foreach ([1, 2, 3] as $i) {
            $this->ajukan($this->budi, $i)->assertSessionHas('success');
        }
        $this->ajukan($this->budi, 4)->assertSessionHas('error');
        $this->assertCount(3, Storage::disk('local')->allFiles('ktm'));

        $this->pinjam($this->sari, 5);
        $this->travel(8)->days();
        $this->ajukan($this->sari, 6)->assertSessionHas('error');
        $this->assertSame(4, Loan::count());
    }

    public function test_admin_bisa_menerima_buku_tanpa_pengajuan_dan_tidak_bisa_meminjam(): void
    {
        $loan = $this->pinjam($this->budi, 1);
        $this->terima($loan)->assertSessionHas('success');
        $this->terima($loan)->assertSessionHas('error');
        $this->assertSame(1, $this->buku[1]->fresh()->stock);
        $this->assertSame(0, $loan->fresh()->fine);

        $this->ajukan($this->admin, 2)->assertSessionHas('error');
        $lama = Loan::create(['user_id' => $this->admin->id, 'book_id' => $this->buku[2]->id, 'loan_date' => now(), 'due_date' => now(), 'status' => 'diajukan']);
        $this->actingAs($this->admin)->patch(route('admin.loans.approve-loan', $lama))->assertSessionHas('error');
        $this->assertSame('diajukan', $lama->fresh()->status);
    }

    public function test_batal_dan_tolak_dengan_alasan(): void
    {
        $this->ajukan($this->budi, 1);
        $loan = Loan::first();
        $this->actingAs($this->sari)->patch(route('loans.cancel', $loan))->assertForbidden();
        $this->actingAs($this->budi)->patch(route('loans.cancel', $loan))->assertSessionHas('success');
        $this->assertSame('dibatalkan', $loan->fresh()->status);
        $this->actingAs($this->admin)->patch(route('admin.loans.approve-loan', $loan))->assertSessionHas('error');

        $this->ajukan($this->budi, 1);
        $loan = Loan::latest('id')->first();
        $this->actingAs($this->admin)->patch(route('admin.loans.reject-loan', $loan))->assertSessionHasErrors(['reject_reason' => 'Alasan penolakan wajib diisi.']);
        $this->patch(route('admin.loans.reject-loan', $loan), ['reject_reason' => 'KTM buram'])->assertSessionHas('success');
        $this->actingAs($this->budi)->get(route('dashboard'))->assertSee('KTM buram');
        $this->get(route('notifications.index'))->assertSee('Peminjaman ditolak');
    }

    public function test_perpanjangan(): void
    {
        $loan = $this->pinjam($this->budi, 1);
        $this->actingAs($this->sari)->patch(route('loans.extend', $loan))->assertForbidden();
        $this->actingAs($this->budi)->patch(route('loans.extend', $loan))->assertSessionHas('success');
        $this->assertSame('2026-12-24', $loan->fresh()->due_date->toDateString());
        $this->patch(route('loans.extend', $loan))->assertSessionHas('error');

        $kedua = $this->pinjam($this->budi, 2);
        $this->actingAs($this->sari)->post(route('queues.store', $this->buku[2]))->assertSessionHas('success');
        $this->actingAs($this->budi)->patch(route('loans.extend', $kedua))->assertSessionHas('error');

        $ketiga = $this->pinjam($this->budi, 3);
        $this->travel(8)->days();
        $this->actingAs($this->budi)->patch(route('loans.extend', $ketiga))->assertSessionHas('error');
    }

    public function test_antrean_menahan_buku_untuk_yang_terdepan_lalu_diteruskan(): void
    {
        $tono = User::factory()->create(['role' => 'anggota']);
        $loan = $this->pinjam($this->budi, 1);
        $this->actingAs($this->sari)->post(route('queues.store', $this->buku[2]))->assertSessionHas('error');
        $this->post(route('queues.store', $this->buku[1]))->assertSessionHas('success');
        $this->actingAs($tono)->post(route('queues.store', $this->buku[1]))->assertSessionHas('success');

        $this->terima($loan);
        $this->assertSame('Giliranmu tiba', $this->sari->notifications()->first()->data['judul']);
        $this->assertCount(0, $tono->notifications);
        $this->ajukan($tono, 1)->assertSessionHas('error');
        $this->ajukan($this->budi, 1)->assertSessionHas('error');

        // Sari tidak mengajukan, giliran pindah ke Tono
        $this->travel(3)->days();
        $this->actingAs($this->budi)->get('/');
        $this->assertDatabaseMissing('book_queues', ['user_id' => $this->sari->id]);
        $this->assertCount(1, $tono->notifications()->get());
        $this->ajukan($tono, 1)->assertSessionHas('success');
        $this->assertSame(0, BookQueue::count());
    }

    public function test_antrean_bergerak_saat_stok_ditambah_atau_pengajuan_ditolak(): void
    {
        $this->pinjam($this->budi, 1);
        $this->actingAs($this->sari)->post(route('queues.store', $this->buku[1]));
        $b = $this->buku[1]->fresh();
        $this->actingAs($this->admin)->put(route('admin.books.update', $b), ['title' => $b->title, 'author' => $b->author, 'category_id' => $b->category_id, 'stock' => 1])->assertSessionHas('success');
        $this->assertNotNull(BookQueue::first()->notified_at);
    }

    public function test_pengingat_jatuh_tempo_hanya_sekali(): void
    {
        $this->pinjam($this->budi, 1);
        $judul = fn () => $this->budi->notifications()->get()->pluck('data.judul')->countBy();

        $this->travel(5)->days();
        $this->actingAs($this->budi)->get('/');
        $this->assertSame(1, $judul()['Segera jatuh tempo']);
        $this->travel(1)->days();
        $this->get('/');
        $this->assertSame(1, $judul()['Segera jatuh tempo']);
        $this->travel(2)->days();
        $this->get('/');
        $this->assertSame(1, $judul()['Buku terlambat']);

        $n = $this->budi->unreadNotifications()->first();
        $this->actingAs($this->sari)->get(route('notifications.open', $n->id))->assertNotFound();
        $this->actingAs($this->budi)->get(route('notifications.open', $n->id))->assertRedirect(route('dashboard'));
        $this->patch(route('notifications.read-all'));
        $this->assertSame(0, $this->budi->unreadNotifications()->count());
    }

    public function test_admin_mengelola_anggota(): void
    {
        $this->actingAs($this->admin)->get(route('admin.members.show', $this->budi))->assertOk();
        $this->get(route('admin.members.show', $this->admin))->assertNotFound();
        $this->get(route('admin.members.edit', $this->budi))->assertOk();
        $this->put(route('admin.members.update', $this->budi), ['name' => 'Budi Baru', 'email' => 'budi@baru.test', 'phone' => '08', 'address' => 'Makassar', 'role' => 'admin']);
        $this->assertSame(['Budi Baru', 'anggota'], [$this->budi->fresh()->name, $this->budi->fresh()->role]);

        $this->patch(route('admin.members.toggle', $this->budi));
        $this->actingAs($this->budi->fresh())->get(route('dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->followingRedirects()->post('/login', ['email' => 'budi@baru.test', 'password' => 'password'])->assertSee('dinonaktifkan');
        $this->assertGuest();

        $this->actingAs($this->admin)->patch(route('admin.members.toggle', $this->budi));
        $this->assertTrue($this->budi->fresh()->is_active);
        $this->actingAs($this->sari)->get(route('admin.members.show', $this->budi))->assertForbidden();
    }

    public function test_profil_dan_hapus_akun(): void
    {
        $this->actingAs($this->budi)->patch(route('profile.update'), ['name' => 'Budi', 'email' => $this->budi->email, 'phone' => '0813', 'address' => 'Jl. Mawar']);
        $this->assertSame(['0813', 'Jl. Mawar'], [$this->budi->fresh()->phone, $this->budi->fresh()->address]);
        $this->get(route('profile.edit'))->assertSee('Informasi profil')->assertDontSee('Update Password');

        $loan = $this->pinjam($this->budi, 1);
        $this->actingAs($this->budi)->delete(route('profile.destroy'), ['password' => 'password'])->assertSessionHas('error');
        $this->terima($loan);
        $this->actingAs($this->budi)->delete(route('profile.destroy'), ['password' => 'password'])->assertRedirect('/');
        $this->assertNull($this->budi->fresh());
        $this->assertCount(0, Storage::disk('local')->allFiles('ktm'));
    }

    public function test_laporan_bulanan(): void
    {
        $loan = $this->pinjam($this->budi, 1);
        $this->travel(9)->days();
        $this->terima($loan);
        $this->ajukan($this->sari, 2);

        $r = $this->actingAs($this->admin)->get(route('admin.reports.index', ['bulan' => '2026-12']))->assertOk()->assertSee('Desember 2026');
        $this->assertSame([1, 1, 2000, 0], [$r->viewData('loans')->count(), $r->viewData('returned'), $r->viewData('fineTotal'), $r->viewData('finePaid')]);
        $this->patch(route('admin.loans.pay-fine', $loan));
        $this->assertSame(2000, $this->get(route('admin.reports.index', ['bulan' => '2026-12']))->viewData('finePaid'));
        $this->assertCount(0, $this->get(route('admin.reports.index', ['bulan' => '2026-11']))->viewData('loans'));
        $this->get(route('admin.reports.index', ['bulan' => 'abc']))->assertRedirect();
        $this->actingAs($this->budi)->get(route('admin.reports.index'))->assertForbidden();
    }

    public function test_grafik_akhir_bulan_rating_dan_request(): void
    {
        $this->travelTo('2026-12-31 10:00:00');
        $chart = $this->actingAs($this->admin)->get(route('admin.dashboard'))->viewData('chart');
        $this->assertSame(['Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'], $chart->pluck('label')->all());

        Review::create(['user_id' => $this->budi->id, 'book_id' => $this->buku[1]->id, 'rating' => 5]);
        Review::create(['user_id' => $this->sari->id, 'book_id' => $this->buku[1]->id, 'rating' => 4]);
        $this->get(route('catalog.index'))->assertSee('4,5 (2)');

        $request = BookRequest::create(['user_id' => $this->budi->id, 'title' => 'Bulan', 'status' => 'menunggu']);
        $this->patch(route('admin.requests.update', $request), ['status' => 'disetujui']);
        $this->patch(route('admin.requests.update', $request), ['status' => 'ditolak'])->assertSessionHas('error');
        $this->assertSame('disetujui', $request->fresh()->status);
    }

    public function test_batas_waktu_mengambil_buku(): void
    {
        $this->ajukan($this->budi, 1);
        $loan = Loan::first();
        $this->actingAs($this->admin)->patch(route('admin.loans.pickup', $loan))->assertSessionHas('error');
        $this->patch(route('admin.loans.approve-loan', $loan));
        $this->assertSame(['siap_diambil', 0], [$loan->fresh()->status, $this->buku[1]->fresh()->stock]);
        $this->get(route('admin.loans.index'))->assertSee('Sudah diambil');
        $this->actingAs($this->budi)->get(route('dashboard'))->assertSee('Ambil paling lambat');
        $this->get(route('catalog.show', $this->buku[1]))->assertSee('Siap diambil sampai');
        $this->delete(route('profile.destroy'), ['password' => 'password'])->assertSessionHas('error');

        // anggota membatalkan: stok kembali dan KTM dihapus
        $this->patch(route('loans.cancel', $loan))->assertSessionHas('success');
        $this->assertSame(['dibatalkan', 1, null], [$loan->fresh()->status, $this->buku[1]->fresh()->stock, $loan->fresh()->ktm_photo]);

        // tidak diambil sampai lewat batas: giliran pindah ke antrean
        $this->ajukan($this->budi, 1);
        $kedua = Loan::latest('id')->first();
        $this->actingAs($this->admin)->patch(route('admin.loans.approve-loan', $kedua));
        $this->actingAs($this->sari)->post(route('queues.store', $this->buku[1]))->assertSessionHas('success');
        $this->travel(2)->days();
        $this->artisan('perpus:rawat')->assertSuccessful();
        $this->assertSame('siap_diambil', $kedua->fresh()->status);
        $this->travel(1)->days();
        $this->artisan('perpus:rawat');
        $this->artisan('perpus:rawat');
        $this->assertSame(['dibatalkan', 1], [$kedua->fresh()->status, $this->buku[1]->fresh()->stock]);
        $this->assertSame(1, $this->sari->notifications()->count());
    }

    public function test_buku_hilang_rusak_dan_batas_denda(): void
    {
        $loan = $this->pinjam($this->budi, 1);
        $this->travel(100)->days();
        $this->actingAs($this->budi)->patch(route('admin.loans.damage', $loan))->assertForbidden();
        $this->actingAs($this->admin)->patch(route('admin.loans.damage', $loan), ['kondisi' => 'hilang'])->assertSessionHasErrors('replacement_fee');
        $this->patch(route('admin.loans.damage', $loan), ['kondisi' => 'hilang', 'replacement_fee' => 85000, 'masih_layak' => 1])->assertSessionHas('success');
        $loan->refresh();
        $this->assertSame(['hilang', 135000, 85000, 0], [$loan->status, $loan->fine, $loan->replacement_fee, $this->buku[1]->fresh()->stock]);
        $this->patch(route('admin.loans.damage', $loan), ['kondisi' => 'rusak', 'replacement_fee' => 1])->assertSessionHas('error');
        $this->terima($loan)->assertSessionHas('error');
        $this->assertNotNull($loan->ktm_photo);
        $this->get(route('admin.loans.index'))->assertSee('termasuk ganti buku');
        $this->patch(route('admin.loans.pay-fine', $loan));
        $this->assertNull($loan->fresh()->ktm_photo);

        $kedua = $this->pinjam($this->budi, 2);
        $this->patch(route('admin.loans.damage', $kedua), ['kondisi' => 'rusak', 'replacement_fee' => 10000, 'masih_layak' => 1]);
        $this->assertSame(1, $this->buku[2]->fresh()->stock);

        $this->get(route('admin.reports.index', ['bulan' => '2027-03']))->assertOk()->assertSee('Hilang / rusak');
        $this->get(route('admin.reports.excel', ['bulan' => '2027-03']))->assertOk()->assertDownload('laporan-2027-03.xlsx');
        $this->actingAs($this->budi)->get(route('admin.reports.excel'))->assertForbidden();
    }

    public function test_ktm_dihapus_setelah_selesai(): void
    {
        $loan = $this->pinjam($this->budi, 1);
        $this->assertCount(1, Storage::disk('local')->allFiles('ktm'));
        $this->actingAs($this->admin)->get(route('admin.loans.ktm', $loan))->assertOk();
        $this->terima($loan);
        $this->assertCount(0, Storage::disk('local')->allFiles('ktm'));
        $this->get(route('admin.loans.index'))->assertOk()->assertSee('123')->assertDontSee('Lihat KTM');

        $this->ajukan($this->budi, 2);
        $this->actingAs($this->admin)->patch(route('admin.loans.reject-loan', Loan::latest('id')->first()), ['reject_reason' => 'x']);
        $this->assertCount(0, Storage::disk('local')->allFiles('ktm'));
    }

    public function test_reset_password_oleh_admin(): void
    {
        $this->actingAs($this->sari)->patch(route('admin.members.reset-password', $this->budi))->assertForbidden();
        $this->actingAs($this->admin)->patch(route('admin.members.reset-password', $this->admin))->assertNotFound();
        $this->patch(route('admin.members.reset-password', $this->budi));
        $sementara = session('password_sementara');
        $this->get(route('admin.members.show', $this->budi))->assertSee($sementara);
        $this->get(route('admin.members.show', $this->budi))->assertDontSee($sementara);
        $this->post('/logout');

        $this->post('/login', ['email' => $this->budi->email, 'password' => 'password']);
        $this->assertGuest();
        $this->post('/login', ['email' => $this->budi->email, 'password' => $sementara]);
        $this->assertAuthenticated();
        $this->get(route('dashboard'))->assertRedirect(route('profile.edit'));
        $this->get(route('profile.edit'))->assertOk();
        $this->put(route('password.update'), ['current_password' => $sementara, 'password' => $sementara, 'password_confirmation' => $sementara])->assertSessionHasErrorsIn('updatePassword', 'password');
        $this->put(route('password.update'), ['current_password' => $sementara, 'password' => 'sandi-baru-1', 'password_confirmation' => 'sandi-baru-1']);
        $this->get(route('dashboard'))->assertOk();
    }

    public function test_hapus_ulasan(): void
    {
        $a = Review::create(['user_id' => $this->budi->id, 'book_id' => $this->buku[1]->id, 'rating' => 1, 'comment' => 'spam']);
        $this->actingAs($this->sari)->delete(route('reviews.destroy', $a))->assertForbidden();
        $this->get(route('catalog.show', $this->buku[1]))->assertDontSee('Hapus ulasan');
        $this->actingAs($this->admin)->get(route('catalog.show', $this->buku[1]))->assertSee('Hapus ulasan');
        $this->delete(route('reviews.destroy', $a))->assertSessionHas('success');
        $this->assertSame(0, Review::count());
    }

    public function test_nim_tersimpan_dan_admin_diberi_tahu(): void
    {
        $this->ajukan($this->budi, 1);
        $this->assertSame(['123', 'Informatika'], [$this->budi->fresh()->nim, $this->budi->fresh()->prodi]);
        $this->actingAs($this->budi->fresh())->get(route('loans.create', $this->buku[2]))->assertSee('value="123"', false);
        $this->post(route('requests.store'), ['title' => 'Bulan']);
        $this->assertSame(['Pengajuan peminjaman baru', 'Request buku baru'], $this->admin->notifications()->get()->pluck('data.judul')->sort()->values()->all());
        $this->actingAs($this->admin)->get(route('admin.members.index', ['q' => '123']))->assertSee('Budi')->assertDontSee('Sari');
    }

    public function test_kesiapan_online(): void
    {
        $this->get('/katalog?q[]=a&sort[]=b')->assertOk();
        $this->actingAs($this->admin)->get('/admin/loans?q[]=a&status[]=b')->assertOk();

        $this->get(route('admin.dashboard'))->assertDontSee('Password akun contoh');
        User::factory()->create(['email' => 'admin@perpus.test', 'role' => 'admin']);
        $this->get(route('admin.dashboard'))->assertSee('Password akun contoh');

        $jumlah = User::count();
        $this->app['env'] = 'production';
        $this->artisan('db:seed', ['--force' => true]);
        $this->app['env'] = 'testing';
        $this->assertSame($jumlah, User::count());

        $this->artisan('admin:buat')
            ->expectsQuestion('Email admin', 'kepala@pustaka.id')
            ->expectsQuestion('Nama admin', 'Kepala')
            ->expectsQuestion('Password (minimal 10 karakter, tidak terlihat saat diketik)', 'rahasia-sekali')
            ->expectsQuestion('Ulangi password', 'rahasia-sekali')
            ->assertSuccessful();
        $this->assertTrue(User::where('email', 'kepala@pustaka.id')->first()->isAdmin());
    }

    public function test_upcoming_titles(): void
    {
        $kategori = Category::first();
        $isi = ['title' => 'Buku Baru', 'author' => 'Penulis', 'category_id' => $kategori->id, 'expected_date' => '2027-01-12'];

        $this->actingAs($this->budi)->post(route('admin.upcoming.store'), $isi)->assertForbidden();
        $this->actingAs($this->admin)->get(route('admin.upcoming.create'))->assertOk();
        $this->post(route('admin.upcoming.store'), $isi + ['cover' => UploadedFile::fake()->image('a.jpg')])->assertSessionHas('success');
        $item = UpcomingTitle::first();
        $this->get(route('admin.upcoming.edit', $item))->assertOk()->assertSee('2027-01-12');
        $this->put(route('admin.upcoming.update', $item), ['expected_date' => ''] + $isi)->assertSessionHas('success');
        $this->assertSame('Tanggal menyusul', $item->fresh()->perkiraan());
        $this->assertNotNull($item->fresh()->cover);
        $this->put(route('admin.upcoming.update', $item), $isi);

        // tamu bisa melihat, tapi harus masuk untuk minta diingatkan
        auth()->logout();
        $this->get('/')->assertSee('Upcoming Titles')->assertSee('Perkiraan 12 Jan 2027');
        $this->get(route('upcoming.index'))->assertSee('Masuk untuk diingatkan');
        $this->post(route('upcoming.remind', $item))->assertRedirect(route('login'));

        $this->actingAs($this->sari)->post(route('upcoming.remind', $item));
        $this->post(route('upcoming.remind', $item));
        $this->actingAs($this->budi)->post(route('upcoming.remind', $item))->assertSessionHas('success');
        $this->get(route('upcoming.index'))->assertSee('Matikan pengingat')->assertSee('1 anggota menunggu');

        // kategori yang masih dipakai tidak bisa dihapus
        Book::query()->delete();
        $this->actingAs($this->admin)->delete(route('admin.categories.destroy', $kategori))->assertSessionHas('error');

        $this->get(route('admin.upcoming.index'))->assertOk();
        $this->post(route('admin.upcoming.publish', $item), ['stock' => 0])->assertSessionHasErrors('stock');
        $sampul = $item->fresh()->cover;
        $this->post(route('admin.upcoming.publish', $item), ['stock' => 2])->assertSessionHas('success');
        $book = Book::where('title', 'Buku Baru')->sole();
        $this->assertSame([2, $sampul], [$book->stock, $book->cover]);
        Storage::disk('public')->assertExists($sampul);
        $this->assertSame(0, UpcomingTitle::count());
        $this->assertSame(1, $this->budi->notifications()->count());
        $this->assertSame(0, $this->sari->notifications()->count());
        $this->post(route('admin.upcoming.publish', $item->id), ['stock' => 2])->assertNotFound();
        $this->get(route('upcoming.index'))->assertSee('Belum ada buku yang akan datang');
    }

    public function test_semua_halaman_terbuka(): void
    {
        $loan = $this->pinjam($this->budi, 1);
        $this->ajukan($this->budi, 2);
        $this->actingAs($this->sari)->post(route('queues.store', $this->buku[1]));

        foreach (['', 'siap', 'hilang-rusak', 'pengajuan', 'pengembalian', 'dipinjam', 'terlambat', 'dikembalikan', 'denda', 'ditolak', 'dibatalkan'] as $status) {
            $this->actingAs($this->admin)->get(route('admin.loans.index', ['status' => $status, 'q' => '123']))->assertOk();
        }
        foreach (['admin.dashboard', 'admin.members.index', 'admin.requests.index', 'admin.books.index', 'admin.reports.index', 'home', 'catalog.index'] as $r) {
            $this->get(route($r))->assertOk();
        }
        foreach ([$this->admin, $this->budi, $this->sari] as $user) {
            foreach ([1, 2, 3] as $i) {
                $this->actingAs($user)->get(route('catalog.show', $this->buku[$i]))->assertOk();
            }
            $this->get(route('notifications.index'))->assertOk();
            $this->get(route('profile.edit'))->assertOk();
        }
        foreach ([$this->budi, $this->sari] as $user) {
            $this->actingAs($user)->get(route('dashboard'))->assertOk();
        }
    }
}
