<?php

namespace App\Mail;

use App\Models\ApplicationConference;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ConfReqShipped extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $conf_req;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(ApplicationConference $conf_req)
    {
        $this->conf_req = $conf_req;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $email = $this->from('noreply@eipc-center.ru', 'lk.eipc.center')
        ->view('emails.conf-req-create')->attachFromStorage('public/' . $this->conf_req->file_path);
        return $email;
    }
}
