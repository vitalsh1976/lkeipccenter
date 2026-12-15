<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Delivery;

class CreateDelivery extends Mailable
{
    use Queueable, SerializesModels;

    public $delivery;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Delivery $delivery)
    {
        $this->delivery = $delivery;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $email = $this->from('noreply@eipc-center.ru', 'lk.eipc.center')
        ->view('emails.create-delivery');
        return $email;
    }
}
