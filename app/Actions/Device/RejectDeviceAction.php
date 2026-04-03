<?php

namespace App\Actions\Device;

use App\Models\Device;
use Illuminate\Support\Facades\Log;

class RejectDeviceAction
{
    /**
     * Reject a pending device registration
     */
    public function execute(Device $device, ?\App\Models\User $admin = null): bool
    {
        try {
            if ($device->isActive() || $device->isRejected()) {
                throw new \Exception('Cannot reject device in current status');
            }

            $device->reject();

            Log::channel('audit')->info('Device rejected', [
                'device_id' => $device->id,
                'device_uid' => $device->device_uid,
                'device_name' => $device->device_name,
                'admin_id' => $admin?->id,
                'admin_email' => $admin?->email,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Device rejection failed', [
                'device_id' => $device->id,
                'error' => $e->getMessage(),
                'admin_id' => $admin?->id,
            ]);

            throw $e;
        }
    }
}
