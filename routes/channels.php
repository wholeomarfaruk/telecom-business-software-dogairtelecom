<?php

use App\Models\Device;
use Illuminate\Support\Facades\Broadcast;

Broadcast::routes([
    'middleware' => [],
]);


Broadcast::channel('device.{deviceId}', function ($device, int $deviceId) {
    return (int) $device->id === (int) $deviceId;
});