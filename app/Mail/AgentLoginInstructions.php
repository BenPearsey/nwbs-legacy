<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class AgentLoginInstructions extends Mailable
{
    public $details;

    public function __construct($details)
    {
        $this->details = $details;
    }

    public function build()
    {
        return $this->subject('Your Agent Account Login Instructions')
                    ->view('emails.agent-login')
                    ->with('details', $this->details);
    }
}
