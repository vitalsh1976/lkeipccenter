<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\News;

class NewsPublished extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;


    public $news;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(News $news)
    {
        $this->news = $news;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // return $this->view('view.name');
        $email = $this->from('noreply@eipc-center.ru', 'lk.eipc.center')
        ->view('emails.news-published');
        // if(count($this->news->files) > 0 ){
        //     foreach($this->news->files as $file){
        //         $email->attachFromStorage('public/' . $file->path);
        //     }
        // }
        return $email;
    }
}
