<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Auth\Notifications\ResetPassword;

class CustomResetPasswordNotification extends ResetPassword
{
    /**
     * Crée une nouvelle instance de notification.
     *
     * @param string $token
     */
    public function __construct($token)
    {
        parent::__construct($token);
    }

    /**
     * Définir le mail envoyé à l'utilisateur.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject('Réinitialisation de votre mot de passe')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Vous recevez cet email parce que nous avons reçu une demande de réinitialisation de votre mot de passe.')
            ->action('Réinitialiser le mot de passe', $url)
            ->line('Si vous n’avez pas demandé cette réinitialisation, aucune action n’est nécessaire.')
            ->salutation('Cordialement, L’équipe de votre application');
    }
}
