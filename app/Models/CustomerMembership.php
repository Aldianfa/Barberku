<?php

namespace App\Models;

use App\Enums\MembershipStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerMembership extends Model
{
    protected $fillable = [
        'customer_id',
        'membership_package_id',
        'purchase_date',
        'expired_date',
        'remaining_visit',
        'status',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'expired_date' => 'date',
        'remaining_visit' => 'integer',
        'status' => MembershipStatus::class,
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function membershipPackage(): BelongsTo
    {
        return $this->belongsTo(MembershipPackage::class);
    }
}
