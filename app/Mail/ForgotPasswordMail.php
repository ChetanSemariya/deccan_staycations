<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ForgotPasswordMail extends Mailable
{
    use Queueable, SerializesModels;
    
    public $otp;
    public $username;
    public $greetMsg;
    public $otpMsg;
    public $RegardsMsg;
    public $TeamMsg;
    public $copyrightMsg;
    public $resetPasswordRequest;
    public $resetPasswordOTPMessage;
    
    /**
     * Create a new message instance.
     */
    public function __construct($otp, $username, $greetMsg, $otpMsg,$RegardsMsg, $TeamMsg, $copyrightMsg, $resetPasswordRequest, $resetPasswordOTPMessage)
    {
        $this->otp = $otp;
        $this->username = $username;
        $this->greetMsg = $greetMsg;
        $this->otpMsg = $otpMsg;
        $this->RegardsMsg = $RegardsMsg;
        $this->TeamMsg = $TeamMsg;
        $this->copyrightMsg = $copyrightMsg;
        $this->resetPasswordRequest = $resetPasswordRequest;
        $this->resetPasswordOTPMessage = $resetPasswordOTPMessage;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Forgot Password Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'templates.forgot_password',
            with : [
                'otp' => $this->otp,
                'username' => $this->username,
                'greetMsg' => $this->greetMsg,
                'otpMsg' => $this->otpMsg,
                'RegardsMsg' => $this->RegardsMsg,
                'TeamMsg' => $this->TeamMsg,
                'copyrightMsg' => $this->copyrightMsg,
                'resetPasswordRequest' => $this->resetPasswordRequest,
                'resetPasswordOTPMessage' => $this->resetPasswordOTPMessage,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
