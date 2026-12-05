<?php

namespace App\Domains\Organizations\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Supplier extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'suppliers';

    protected $fillable = [
        'portal_user_id',
        'supplier_name',
        'name',
        'email',
        'phone',
        'address',
        'city',
        'region',
        'vat_number',
        'cr_number',
        'onboarding_status',
        'status',
        'account_status',
        'verified_at',
        'logo_url',
        'website_url',
        'deleted_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Domains\Auth\Models\User::class, 'portal_user_id');
    }

    public function wallet()
    {
        return $this->hasOne(\App\Domains\Wallet\Models\SupplierWallet::class, 'supplier_id');
    }

    public function orders()
    {
        return $this->hasMany(\App\Domains\Orders\Models\Order::class, 'supplier_id');
    }

    public function products()
    {
        return $this->hasMany(\App\Domains\Catalog\Models\Product::class, 'supplier_id');
    }

    public function warehouseBookings()
    {
        return $this->hasMany(\App\Domains\Warehouse\Models\WarehouseBooking::class, 'supplier_id');
    }

    public function staff()
    {
        return $this->hasMany(SupplierStaff::class, 'supplier_id');
    }

    public function bankAccounts()
    {
        return $this->hasMany(BankAccount::class, 'supplier_id');
    }

    public function documents()
    {
        return $this->hasMany(SupplierDocument::class, 'supplier_id');
    }

    public function isVerified(): bool
    {
        return $this->onboarding_status === 'approved';
    }

    public function canManageProducts(): bool
    {
        return $this->onboarding_status === 'approved';
    }

    public function isSuspended(): bool
    {
        return $this->status === 'Suspended' || $this->deleted_at !== null;
    }
}
