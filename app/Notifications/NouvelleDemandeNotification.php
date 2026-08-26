<?php

namespace App\Notifications;

use App\Models\Demande;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NouvelleDemandeNotification extends Notification
{
    use Queueable;

    public function __construct(public Demande $demande)
    {
        //
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Nouvelle demande de contact reçue')
            ->greeting('Bonjour '.$notifiable->name.',')
            ->line($this->demande->client->name.' souhaite entrer en contact avec vous.');

        if ($this->demande->message) {
            $mail->line('Message : « '.$this->demande->message.' »');
        }

        return $mail
            ->action('Voir la demande', route('dashboard'))
            ->line('Vous pouvez accepter ou refuser cette demande depuis votre tableau de bord.');
    }
}
