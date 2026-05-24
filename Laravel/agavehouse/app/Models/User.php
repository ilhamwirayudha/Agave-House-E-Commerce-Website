<?php

namespace App\Models; // <-- Diperbaiki: 'A' besar

// use App\Models\Wishlist; // Hilangkan komentar jika model Wishlist sudah ada
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasRoles; // <-- Trait HasRoles digabung di sini agar rapi

    // Konfigurasi untuk Primary Key kustom Anda
    protected $primaryKey = 'id_user';
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_user',
        'username',
        'email',
        'password',
        'phone_user',
        'email_verified_at', // Tambahkan ini agar bisa diisi oleh seeder
        // 'role' sudah dihapus karena tidak dipakai lagi
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Gunakan casting password standar Laravel
        ];
    }

    // Relasi ke Wishlist
    // public function wishlists()
    // {
    //     return $this->hasMany(Wishlist::class, 'id_user');
    // }
}
