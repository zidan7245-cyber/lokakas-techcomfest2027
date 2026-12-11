<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'phone',
    'address',
    'city',
    'postal_code',
    'address_verified_at',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_CUSTOMER = 'customer';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'address_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Riwayat transaksi/pesanan milik customer.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER;
    }

    public function hasVerifiedAddress(): bool
    {
        return $this->address_verified_at !== null
            && filled($this->address)
            && filled($this->phone);
    }

    /**
     * Gabungkan alamat, kota, dan kode pos untuk pengiriman.
     */
    public function formattedShippingAddress(): string
    {
        $parts = array_filter([
            $this->address ? trim($this->address) : null,
            $this->city ? trim($this->city) : null,
        ]);

        $joined = implode(', ', $parts);

        if (filled($this->postal_code)) {
            $joined = trim($joined.' '.trim($this->postal_code));
        }

        return $joined;
    }

    /**
     * Rute tujuan setelah login / register berdasarkan role.
     */
    public function homeRoute(): string
    {
        return $this->isAdmin()
            ? route('dashboard', absolute: false)
            : route('catalog.index', absolute: false);
    }
}
