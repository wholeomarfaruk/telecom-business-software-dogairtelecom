<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DeviceStatusController extends Controller
{
    /**
     * Check device status and retrieve token/secret if approved
     * GET /api/device/status?device_uid=XXX
     */
    public function check(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'device_uid' => 'required|string',
            ]);

            $deviceUid = $request->input('device_uid');
            $ip = $request->getClientIp();

            // Find device by UID
            $device = Device::where('device_uid', $deviceUid)->first();

            if (!$device) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Device not found',
                ], 404);
            }

            // Update last seen
            $device->updateLastSeen($ip);

            // Build response based on status
            $response = [
                'status' => $device->status,
                'message' => $this->getStatusMessage($device->status),
                'is_online' => $device->is_online,
            ];

            // Only return token and secret if approved
            if ($device->isActive()) {
                $response['token'] = $device->api_token;
                $response['secret_key'] = $device->secret_key;
                $response['device_id'] = $device->id;
                $response['message'] = 'Registration approved. Ready for WebSocket connection.';

                return response()->json($response, 200);
            }

            if ($device->isRejected()) {
                return response()->json($response, 403);
            }

            if ($device->isBlocked()) {
                return response()->json($response, 403);
            }

            // Still pending
            return response()->json($response, 202);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get human-readable status message
     */
    private function getStatusMessage(string $status): string
    {
        return match ($status) {
            Device::STATUS_PENDING => 'Waiting for admin approval',
            Device::STATUS_ACTIVE => 'Registration approved',
            Device::STATUS_REJECTED => 'Registration was rejected',
            Device::STATUS_BLOCKED => 'Device is blocked',
            default => 'Unknown status',
        };
    }

    /**
     * Authenticate device by API token + secret_key
     */
    protected function authenticateDevice(Request $request): ?Device
    {
        $apiToken = $request->bearerToken() ?: $request->input('api_token');
        $secretKey = $request->header('X-Device-Secret') ?: $request->input('secret_key');

        if (!$apiToken || !$secretKey) {
            return null;
        }

        return Device::where('api_token', $apiToken)
            ->where('secret_key', $secretKey)
            ->where('status', Device::STATUS_ACTIVE)
            ->first();
    }

    public function transactionResult(Request $request): JsonResponse
    {
        $request->validate([
            'status' => 'required|string|in:success,failure',
            'trx_id' => 'required|string',
            'message' => 'required|string',
        ]);

        $device = $this->authenticateDevice($request);

        if (!$device) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized device'], 401);
        }

        $device->updateLastSeen($request->getClientIp());
        $device->setOnline();

        // Save transaction data if required (future table/log).
        logger()->info('Device transaction result', [
            'device_id' => $device->id,
            'trx_id' => $request->input('trx_id'),
            'status' => $request->input('status'),
            'message' => $request->input('message'),
        ]);

        return response()->json(['status' => 'success', 'message' => 'Transaction result recorded'], 200);
    }

    public function smsSync(Request $request): JsonResponse
    {
        $request->validate([
            'sender' => 'required|string',
            'message' => 'required|string',
            'time' => 'required|date',
        ]);

        $device = $this->authenticateDevice($request);

        if (!$device) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized device'], 401);
        }

        $device->updateLastSeen($request->getClientIp());
        $device->setOnline();

        logger()->info('Device SMS sync', [
            'device_id' => $device->id,
            'sender' => $request->input('sender'),
            'message' => $request->input('message'),
            'time' => $request->input('time'),
        ]);

        return response()->json(['status' => 'success', 'message' => 'SMS synced'], 200);
    }

    public function updateStatus(Request $request): JsonResponse
    {
        $request->validate([
            'battery' => 'required|numeric|min:0|max:100',
            'network' => 'required|string',
        ]);

        $device = $this->authenticateDevice($request);

        if (!$device) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized device'], 401);
        }

        $device->updateLastSeen($request->getClientIp());
        $device->setOnline();

        logger()->info('Device status update', [
            'device_id' => $device->id,
            'battery' => $request->input('battery'),
            'network' => $request->input('network'),
        ]);

        return response()->json(['status' => 'success', 'message' => 'Status updated'], 200);
    }
}

