<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setting extends Model
{
    protected $fillable = [
        'branch_id',
        'business_name',
        'phone',
        'address',
        'opening_hour',
        'closing_hour',
        'receipt_header',
        'receipt_footer',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
