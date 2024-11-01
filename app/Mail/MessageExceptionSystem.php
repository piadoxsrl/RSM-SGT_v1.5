<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MessageExceptionSystem extends Mailable
{
    use Queueable, SerializesModels;
    public $dataexception;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($dataexception)
    {
        //
        $this->dataexception = $dataexception;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $this->subject('Mensaje Exception')->view('dash/mailexception');
        return $this;
    }
}
