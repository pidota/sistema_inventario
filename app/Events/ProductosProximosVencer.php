<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class ProductosProximosVencer
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $productos;
    public $estadisticas;

    /**
     * Create a new event instance.
     */
    public function __construct(Collection $productos, array $estadisticas)
    {
        $this->productos = $productos;
        $this->estadisticas = $estadisticas;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('productos-proximos-vencer'),
        ];
    }
}
