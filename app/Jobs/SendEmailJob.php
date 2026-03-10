<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Mail\SendEmail as EmailSend;
use Mail;

class SendEmailJob implements ShouldQueue {

    use Dispatchable,
        InteractsWithQueue,
        Queueable,
        SerializesModels;

    public $tries = 5;
    protected $strTemplate, $email, $subject, $from, $from_name;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data) {
        $this->email = $data['email'];
        $this->strTemplate = $data['strTemplate'];
        $this->subject = $data['subject'];
        $this->from = isset($data['from']) && $data['from'] != '' ? $data['from'] : '';
        $this->from_name = isset($data['from_name']) && $data['from_name'] != '' ? $data['from_name'] : '';
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle() {
        // Mail::to($this->email)->send(new EmailSend(['strTemplate' => $this->strTemplate, 'subject' => $this->subject, 'from' => $this->from, 'from_name' => $this->from_name]));
    }

}
