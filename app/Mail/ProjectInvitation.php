<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProjectInvitation extends Mailable
{
    use Queueable, SerializesModels;

    public string $projectName;
    public string $inviterName;
    public string $inviteLink;

    public function __construct(string $projectName, string $inviterName, string $inviteLink)
    {
        $this->projectName = $projectName;
        $this->inviterName = $inviterName;
        $this->inviteLink  = $inviteLink;
    }

    public function build()
    {
        return $this->subject("Convite para o projeto {$this->projectName}")
            ->view('emails.project_invitation');
    }
}
