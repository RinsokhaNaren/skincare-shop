<?php

namespace App\Mail;

use App\Models\Order;
use App\Services\InvoicePdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderPlaced extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Order $order;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order)
    {
        // When using ShouldQueue, only the Order ID is stored in the database.
        // SerializesModels will re-fetch the fresh model when the mail is processed.
        $this->order = $order;
    }

    /**
     * Build the message.
     */
    public function build(InvoicePdfService $pdfService)
    {
        // Generate the PDF using the injected service
        $pdf = $pdfService->make($this->order);

        return $this->subject("Order Confirmation #{$this->order->id}")
            ->markdown('emails.orders.placed')
            ->attachData(
                $pdf->output(),
                "invoice-{$this->order->id}.pdf",
                ['mime' => 'application/pdf']
            );
    }
}