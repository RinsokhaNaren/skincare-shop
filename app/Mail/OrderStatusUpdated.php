<?php

namespace App\Mail;

use App\Models\Order;
use App\Services\InvoicePdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdated extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Order $order;
    public string $oldStatus;
    public string $newStatus;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order, string $oldStatus, string $newStatus)
    {
        $this->order = $order;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }

    /**
     * Build the message.
     */
    public function build(InvoicePdfService $pdfService)
    {
        // Generate the PDF using the service
        $pdf = $pdfService->make($this->order);

        return $this->subject("Order #{$this->order->id} status updated: " . strtoupper($this->newStatus))
            ->markdown('emails.orders.status_updated')
            ->attachData(
                $pdf->output(),
                "invoice-{$this->order->id}.pdf",
                ['mime' => 'application/pdf']
            );
    }
}