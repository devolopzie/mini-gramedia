<?php

namespace App\Service\Midtrans;

use App\Models\Checkout;
use Midtrans\Notification;

class CallbackService extends Midtrans
{
    protected Notification $notification;
    protected ?Checkout $checkout;
    protected ?string $signatureSecretKey;

    public function __construct()
    {
        parent::__construct();

        $this->signatureSecretKey = config('midtrans.signature_key') ?: config('midtrans.server_key');
        $this->_handleNotification();
    }

    public function isSignatureKeyVerified(): bool
    {
        $incomingSignature = (string) ($this->notification->signature_key ?? '');
        $localSignature = $this->_createLocalSignatureKey();

        return $incomingSignature !== '' && hash_equals($localSignature, $incomingSignature);
    }

    public function isSuccess(): bool
    {
        $statusCode = (string) ($this->notification->status_code ?? '');
        $transactionStatus = (string) ($this->notification->transaction_status ?? '');
        $fraudStatus = !empty($this->notification->fraud_status)
            ? ($this->notification->fraud_status === 'accept')
            : true;

        return $statusCode === '200'
            && $fraudStatus
            && in_array($transactionStatus, ['capture', 'settlement'], true);
    }

    public function isExpire(): bool
    {
        return ($this->notification->transaction_status ?? '') === 'expire';
    }

    public function isCancelled(): bool
    {
        return in_array($this->notification->transaction_status ?? '', ['cancel', 'deny'], true);
    }

    public function getNotification(): Notification
    {
        return $this->notification;
    }

    public function getCheckout(): ?Checkout
    {
        return $this->checkout;
    }

    public function getPaymentType(): ?string
    {
        return $this->notification->payment_type ?? null;
    }

    protected function _createLocalSignatureKey(): string
    {
        $orderId = (string) ($this->notification->order_id ?? '');
        $statusCode = (string) ($this->notification->status_code ?? '');
        $grossAmount = (string) ($this->notification->gross_amount ?? '');
        $input = $orderId . $statusCode . $grossAmount . $this->signatureSecretKey;

        return (string) openssl_digest($input, 'sha512');
    }

    protected function _handleNotification(): void
    {
        $notification = new Notification();

        $checkout = Checkout::where('order_code', $notification->order_id)->first();

        $this->notification = $notification;
        $this->checkout = $checkout;
    }
}
