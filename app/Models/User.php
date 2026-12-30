<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\Pemberitahuan;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Notification;

#[Fillable(['name', 'email', 'password', 'role', 'phone', 'address', 'nim', 'prodi'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'must_change_password' => 'boolean',
        ];
    }

    /**
     * Satu anggota punya banyak peminjaman.
     */
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    /**
     * Upcoming title yang ingin diingatkan.
     */
    public function upcomingTitles()
    {
        return $this->belongsToMany(UpcomingTitle::class);
    }

    /**
     * Kirim pemberitahuan ke semua admin yang aktif.
     */
    public static function kabariAdmin(Pemberitahuan $pemberitahuan): void
    {
        Notification::send(
            self::where('role', 'admin')->where('is_active', true)->get(),
            $pemberitahuan,
        );
    }

    /**
     * Cek apakah user adalah admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
