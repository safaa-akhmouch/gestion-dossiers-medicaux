<?php

namespace App\Mail;

use App\Models\RendezVous;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ManageRdvMail extends Mailable
{
    use Queueable, SerializesModels;

    public $rdv;
    public $manageLink;

    /**
     * Create a new message instance.
     */
    public function __construct(RendezVous $rdv, string $manageLink)
    {
        $this->rdv = $rdv;
        $this->manageLink = $manageLink;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Votre rendez-vous - lien de gestion')
                    ->view('emails.manage_rdv')
                    ->with([
                        'rdv' => $this->rdv,
                        'manageLink' => $this->manageLink,
                    ]);
    }
}
