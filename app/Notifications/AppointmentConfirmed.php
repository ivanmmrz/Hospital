<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentConfirmed extends Notification implements ShouldQueue
{
    use Queueable;

    protected Appointment $appointment;

    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }
    public function via($notifiable): array
    {
        return ['mail'];
    }
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Cita Médica Confirmada')
            ->greeting('Hola ' . $notifiable->name)
            ->line('Tu cita médica ha sido agendada correctamente.')
            ->line('📅 Fecha: ' . $this->appointment->date)
            ->line('⏰ Hora: ' . $this->appointment->hour)
            ->line('👨‍⚕️ Doctor: ' . $this->appointment->doctor->name)
            ->line('📍 Sala: ' . $this->appointment->room->room_number)
            ->action(
                'Ver mis citas',
                url('/appointments/calendar')
            )
            ->line('Gracias por confiar en nuestro hospital.');
    }
}