<?php

namespace App\Domains\Organizations\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierStaff extends Model
{
    protected $table = 'supplier_staff';

    protected $fillable = [
        'supplier_id',
        'portal_user_id',
        'role',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Domains\Auth\Models\User::class, 'portal_user_id');
    }
}
