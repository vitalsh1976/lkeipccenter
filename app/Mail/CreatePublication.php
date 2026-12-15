<?php

namespace App\Mail;

use App\Models\ApplicationPublication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CreatePublication extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $publication;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(ApplicationPublication $publication)
    {
        $this->publication = $publication;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $email = $this->from('noreply@eipc-center.ru', 'lk.eipc.center')
            ->view('emails.publ-create');
        if ($this->publication->image_path != "") {
            $email->attachFromStorage($this->publication->image_path);
        }
        if ($this->publication->file_path != "") {
            $email->attachFromStorage($this->publication->file_path);
        }

        return $email;
    }
}
