<?php

namespace App\Mail;

use App\Models\Order;
use App\Services\InvoicePdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminNewOrder extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function build()
    {
        $pdf = app(InvoicePdfService::class)->make($this->order);

        return $this->subject('New Order Received #' . $this->order->id)
            ->markdown('emails.orders.admin_new_order')
            ->attachData(
                $pdf->output(),
                "invoice-{$this->order->id}.pdf",
                ['mime' => 'application/pdf']
            );
    }
}
