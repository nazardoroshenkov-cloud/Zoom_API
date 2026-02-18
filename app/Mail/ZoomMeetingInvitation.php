<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class ZoomMeetingInvitation extends Mailable
{
    public $meeting;

    public function __construct($meeting)
    {
        $this->meeting = $meeting;
    }

    public function build()
    {
        return $this->subject('Your Zoom Meeting Invitation')
                    ->view('emails.zoom_invitation');
    }
}
