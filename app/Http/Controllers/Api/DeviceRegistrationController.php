<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class DeviceRegistrationController extends Controller
{
    /**
     * Register a new device - first step before approval
     * POST /api/device/register-request
     */
    public function registerRequest(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'device_name' => 'required|string|max:255',
                'device_uid' => 'required|string|unique:devices,device_uid|max:255',
                'device_model' => 'required|string|max:255',
                'device_brand' => 'required|string|max:255',
                'os_version' => 'required|string|max:255',
                'app_version' => 'required|string|max:255',
            ]);

            // Get client IP
            $ip = $request->getClientIp();

            // Create device with pending status
            $device = Device::create([
                'device_name' => $validated['device_name'],
                'device_uid' => $validated['device_uid'],
                'device_model' => $validated['device_model'],
                'device_brand' => $validated['device_brand'],
                'os_version' => $validated['os_version'],
                'app_version' => $validated['app_version'],
                'status' => Device::STATUS_PENDING,
                'is_online' => true,
                'last_ip' => $ip,
                'last_seen_at' => now(),
            ]);

            return response()->json([
                'status' => 'waiting_for_approval',
                'message' => 'Device registration request received. Waiting for admin approval.',
                'device_id' => $device->id,
            ], 202);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
