<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TemporaryPasswordNotification extends Notification
{
    use Queueable;
    private string $password;
    private string $email;
    private string $name;
    /**
     * Create a new notification instance.
     */
    public function __construct(string $name, string $email, string $password)
    {
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Bienvenido a la Plataforma')
            ->greeting('Hola ' . $this->name . ',')
            ->line('Se ha creado tu cuenta en nuestra plataforma.')
            ->line('Estos son tus datos de acceso:')
            ->line('📧 **Correo Electrónico:** ' . $this->email)
            ->line('🔑 **Contraseña Temporal:** ' . $this->password)
            ->line('⚠️ **Importante:** Por razones de seguridad, cambia tu contraseña lo antes posible.')
            ->action('Iniciar Sesión', url('/login'))
            ->line('Si no solicitaste esta cuenta, por favor ignora este mensaje.')
            ->line('¡Gracias por formar parte de nuestra comunidad!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
