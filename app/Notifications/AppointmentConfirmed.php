<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Twilio\Rest\Client;

class AppointmentConfirmed extends Notification
{
    use Queueable;

    protected $appointment;

    public function __construct($appointment)
    {
        $this->appointment = $appointment;
    }

    // Definimos que esta notificación se envía por un canal personalizado (vía Twilio)
    public function via($notifiable)
    {
        return ['twilio']; 
    }

    public function toTwilio($notifiable)
    {
        $sid = env('TWILIO_SID');
        $token = env('TWILIO_AUTH_TOKEN');
        $from = env('TWILIO_WHATSAPP_FROM');
        
        $twilio = new Client($sid, $token);

        // Formateamos el mensaje
        $message = "Hola {$this->appointment->patient->user->name}, tu cita en Gatocura para el día {$this->appointment->date} a las {$this->appointment->start_time} ha sido confirmada. ¡Te esperamos!";

        return $twilio->messages->create(
            "whatsapp:" . $notifiable->phone, // Asegúrate que el modelo Patient tenga el campo 'phone'
            [
                "from" => $from,
                "body" => $message
            ]
        );
    }
}