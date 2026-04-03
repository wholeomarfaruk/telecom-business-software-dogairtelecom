<?php

namespace App\Actions\Device;

use App\Models\Device;
use Illuminate\Support\Facades\Log;

class BlockDeviceAction
{
    /**
     * Block an approved device
     */
    public function execute(Device $device, ?\App\Models\User $admin = null): bool
    {
        try {
            $device->block();

            Log::channel('audit')->info('Device blocked', [
                'device_id' => $device->id,
                'device_uid' => $device->device_uid,
                'device_name' => $device->device_name,
                'previous_status' => $device->status,
                'admin_id' => $admin?->id,
                'admin_email' => $admin?->email,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Device block failed', [
                'device_id' => $device->id,
                'error' => $e->getMessage(),
                'admin_id' => $admin?->id,
            ]);

            throw $e;
        }
    }
}
