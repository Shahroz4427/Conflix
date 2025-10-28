<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ConflictLetterMail extends Mailable
{
    use Queueable, SerializesModels;

    public $template;
    public $filePath;
    public $recipientName;

    public function __construct($template, $filePath, $recipientName)
    {
        $this->template = $template;
        $this->filePath = $filePath;
        $this->recipientName = $recipientName;
    }

    public function build()
    {
        if (!$this->template || !$this->template->upload_template) {
            throw new \Exception("Template or template file name is missing.");
        }

        return $this->subject('Conflict Letter')
            ->attach($this->filePath, [
                'as' => $this->template->upload_template,
                'mime' => 'application/pdf',
            ])
            ->view('emails.conflict.letter')
            ->with([
                'recipientName' => $this->recipientName,
            ]);
    }
}
