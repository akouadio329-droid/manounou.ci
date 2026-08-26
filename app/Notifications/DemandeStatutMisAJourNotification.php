<?php

namespace App\Notifications;

use App\Models\Demande;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DemandeStatutMisAJourNotification extends Notification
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
        $prestataire = $this->demande->prestataire;
        $nomPrestataire = $prestataire->prenoms.' '.$prestataire->nom;

        if ($this->demande->statut === 'ACCEPTEE') {
            return (new MailMessage)
                ->subject('Votre demande de contact a été acceptée')
                ->greeting('Bonne nouvelle '.$notifiable->name.' !')
                ->line($nomPrestataire.' a accepté votre demande de contact.')
                ->line('Téléphone : '.$prestataire->telephone)
                ->action('Voir le profil', route('prestataires.show', $prestataire));
        }

        return (new MailMessage)
            ->subject('Votre demande de contact a été refusée')
            ->greeting('Bonjour '.$notifiable->name.',')
            ->line($nomPrestataire.' a décliné votre demande de contact.')
            ->line("N'hésitez pas à consulter d'autres profils disponibles.")
            ->action('Voir d\'autres profils', route('prestataires.index'));
    }
}
