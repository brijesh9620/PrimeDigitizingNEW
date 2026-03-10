<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendEmail extends Mailable {

    use Queueable,
        SerializesModels;

    public $data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(array $data) {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build() {
        $send = $this->view('emails.queue-email-template');
//        $send = $send->attach('C:\wamp64\www\MelcoDigitizerDev\public\files\attachments\attach-brxsv0_Aczoquill-Square-72-Web.jpg');
        if ($this->data['from'] != '') {
            $send = $send->from($this->data['from'], (isset($this->data['from_name']) ? $this->data['from_name'] : ''));
        }
        $send = $send->with(['strTemplate' => $this->data['strTemplate']])->subject($this->data['subject']);
        return $send;
    }

}
