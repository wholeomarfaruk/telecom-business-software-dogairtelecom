<?php

namespace App\Actions\Device;

use App\Models\Device;
use Illuminate\Support\Facades\Log;

class ApproveDeviceAction
{
    /**
     * Approve a pending device registration
     */
    public function execute(Device $device, ?\App\Models\User $admin = null): bool
    {
        try {
            if (!$device->isPending()) {
                throw new \Exception('Device is not in pending status');
            }

            $device->approve();

            Log::channel('audit')->info('Device approved', [
                'device_id' => $device->id,
                'device_uid' => $device->device_uid,
                'device_name' => $device->device_name,
                'admin_id' => $admin?->id,
                'admin_email' => $admin?->email,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Device approval failed', [
                'device_id' => $device->id,
                'error' => $e->getMessage(),
                'admin_id' => $admin?->id,
            ]);

            throw $e;
        }
    }
}
