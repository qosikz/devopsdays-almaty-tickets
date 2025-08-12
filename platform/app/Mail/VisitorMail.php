<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VisitorMail extends Mailable
{
    use Queueable, SerializesModels;

    private $data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $data = $this->data;


        return $this->subject('DevOpsDays Almaty \'25')->view("admin.emails.visitor", compact("data"))
          /*->attach("/" . public_path('storage/tickets/' . $data['pdf_path']), 'ticket.pdf', [
                   'mime' => 'application/pdf'
          ]);*/
          ->attach(public_path('storage/tickets/' . $data['pdf_path']), [
                    'as' => 'ticket.pdf',
                    'mime' => 'application/pdf',
                ]);
    }
}
