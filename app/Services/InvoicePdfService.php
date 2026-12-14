<?php

namespace App\Services;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoicePdfService
{
    public function make(Order $order)
    {
        $order->loadMissing('items', 'user', 'paymentMethod', 'deliveryMethod', 'pickupLocation');

        return Pdf::loadView('pdf.invoice', [
            'order' => $order
        ]);
    }
}
