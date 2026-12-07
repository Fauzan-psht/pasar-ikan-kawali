<?php

namespace App\Console\Commands;

use App\Services\WhatsappOrderReservationService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('orders:expire-whatsapp')]
#[Description('Expire unconfirmed WhatsApp orders and return reserved stock')]
class ExpirePendingWhatsappOrders extends Command
{
    public function handle(WhatsappOrderReservationService $reservationService): int
    {
        $expiredCount = $reservationService->expireReservations();

        $this->info("Expired {$expiredCount} WhatsApp order reservation(s).");

        return self::SUCCESS;
    }
}
