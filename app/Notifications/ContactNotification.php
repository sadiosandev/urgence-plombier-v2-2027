<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ContactNotification extends Notification
{
    use Queueable;
    public $infos;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($infos)
    {
        $this->infos = $infos;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('[Message de Contact Urgence Dépannage Plomberie Serrurier Montpellier] - Un message reçu de '. $this->infos->name)
                    ->greeting('Bonjour')
                    ->line('Un message vous a été envoyé via votre site web urgence plomberie. Trouvez ci-dessous le contenu du message.')
                    ->line('Contenu du message de '. $this->infos->name .', son numéro de téléphone : '. $this->infos->phone. ' : ')
                    ->line('-------------------------------------------------')
                    ->line($this->infos->message)
                    ->line('-------------------------------------------------')
                    ->line('Cordialement!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
