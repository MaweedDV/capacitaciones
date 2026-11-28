<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AvisoCapacitacion extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $titulo,
        private readonly string $mensaje,
        private readonly ?int $capacitacionId = null
    ) {}

    public function via(object $notifiable): array { return ['database']; }

    public function toArray(object $notifiable): array
    {
        return [
            'titulo' => $this->titulo,
            'mensaje' => $this->mensaje,
            'capacitacion_id' => $this->capacitacionId,
        ];
    }
}
