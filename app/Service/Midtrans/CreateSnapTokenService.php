<?php

namespace App\Service\Midtrans;

use App\Models\Checkout;
use Illuminate\Support\Str;
use Midtrans\Snap;

class CreateSnapTokenService extends Midtrans
{
    public function __construct(protected Checkout $checkout)
    {
        parent::__construct();
    }

    public function getSnapToken(): string
    {
        $this->checkout->loadMissing(['checkoutBooks.book', 'user']);

        $params = [
            'transaction_details' => [
                'order_id' => $this->checkout->order_code,
                'gross_amount' => (int) $this->checkout->total_price,
            ],
            'item_details' => $this->checkout->checkoutBooks->map(fn ($row) => [
                'id' => (string) $row->book_id,
                'price' => (int) $row->price,
                'quantity' => (int) ($row->total_book ?: 1),
                'name' => Str::limit($row->book?->title ?? 'Buku', 50, ''),
            ])->values()->all(),
            'customer_details' => [
                'first_name' => $this->checkout->user?->name ?? 'Customer',
                'email' => $this->checkout->user?->email ?? '',
            ],
        ];

        return Snap::getSnapToken($params);
    }
}
