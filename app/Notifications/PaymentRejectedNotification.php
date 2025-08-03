<?php

namespace App\Notifications;

use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentRejectedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    protected string $reference;
    protected string $client;
    protected string $project;
    protected string $location;
    protected string $reason;

    public function __construct(string $client, string $reference, string $reason, $project, $location)
    {
        $this->reference = $reference;
        $this->client = $client;
        $this->project = $project;
        $this->location = $location;
        $this->reason = $reason;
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
        $tags = array("{{cliente}}", "{{referencia}}", "{{proyecto}}", "{{ubicacion}}", "{{motivo}}");
        $values = array($this->client, $this->reference, $this->project, $this->location, $this->reason);
        $setting = Setting::where('type', 'email')->where('key', 'mail_rechazo')->first();
        return (new MailMessage)
            ->subject('Pago Rechazado')
            ->view('templates.reject', [
                'template' => $setting['value'],
                'tags' => $tags,
                'values' => $values
            ]);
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
