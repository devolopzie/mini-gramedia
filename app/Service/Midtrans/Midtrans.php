<?php

namespace App\Service\Midtrans;

use Midtrans\Config;

class Midtrans
{
    protected ?string $serverKey;
    protected ?string $clientKey;
    protected bool $isProduction;
    protected bool $isSanitized;
    protected bool $is3ds;

    public function __construct()
    {
        $this->serverKey = config('midtrans.server_key');
        $this->clientKey = config('midtrans.client_key');
        $this->isProduction = (bool) config('midtrans.is_production', false);
        $this->isSanitized = (bool) config('midtrans.is_sanitized', true);
        $this->is3ds = (bool) config('midtrans.is_3ds', true);

        $this->_configureMidtrans();
    }

    public function _configureMidtrans(): void
    {
        Config::$serverKey = $this->serverKey;
        Config::$isProduction = $this->isProduction;
        Config::$isSanitized = $this->isSanitized;
        Config::$is3ds = $this->is3ds;
    }
}
