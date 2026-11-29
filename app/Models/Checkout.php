<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'order_code',
    'payment_method',
    'total_books',
    'total_book_price',
    'total_price',
    'status',
    'paid_date',
    'snap_token',
])]
class Checkout extends Model
{
    protected function casts(): array
    {
        return [
            'paid_date' => 'datetime',
        ];
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function checkoutBooks(): HasMany {
        return $this->hasMany(CheckoutBook::class);
    }
}
