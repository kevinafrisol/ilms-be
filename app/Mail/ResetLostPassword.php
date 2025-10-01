<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResetLostPassword extends Mailable
{
    use Queueable, SerializesModels;
    protected $data;
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function build()
    {
        return $this->view('mail.template')->with([
            'content'=>$this->data['content']
        ])->subject('Reset your account password');
    }
}
