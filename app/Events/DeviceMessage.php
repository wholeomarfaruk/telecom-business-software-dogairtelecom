<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DeviceMessage implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
        use SerializesModels;

    public $deviceId;
    public $payload;

    public function __construct($deviceId, $payload)
    {
            \Log::info('DeviceMessage constructed', [
                'deviceId' => $deviceId,
                'payload' => $payload,
            ]);
        $this->deviceId = $deviceId;
        $this->payload = $payload;
    }

    public function broadcastOn(): array
    {
         \Log::info('DeviceMessage broadcastOn called', [
        'channel' => 'device.' . $this->deviceId,
    ]);
        return [
            new PrivateChannel('device.' . $this->deviceId)
        ];
    }


  public function broadcastAs(): string
    {
        \Log::info('DeviceMessage broadcastAs called');

        return 'device.message';
    }

    public function broadcastWith(): array
    {
        \Log::info('DeviceMessage broadcastWith called');

        return [
            'device_id' => $this->deviceId,
            'payload' => $this->payload,
        ];
    }
}
