<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Device\ApproveDeviceAction;
use App\Actions\Device\BlockDeviceAction;
use App\Actions\Device\RejectDeviceAction;
use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DeviceApprovalController extends Controller
{
    /**
     * Approve device registration
     * POST /api/admin/device/approve/{id}
     */
    public function approve(Request $request, Device $device, ApproveDeviceAction $action): JsonResponse
    {
        try {
            // Check authorization (assuming middleware handles this)
            if (!$request->user() || !$request->user()->can('approve-devices')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized',
                ], 403);
            }

            $action->execute($device, $request->user());

            return response()->json([
                'status' => 'approved',
                'message' => 'Device approved successfully',
                'device' => [
                    'id' => $device->id,
                    'device_name' => $device->device_name,
                    'device_uid' => $device->device_uid,
                    'status' => $device->status,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Reject device registration
     * POST /api/admin/device/reject/{id}
     */
    public function reject(Request $request, Device $device, RejectDeviceAction $action): JsonResponse
    {
        try {
            if (!$request->user() || !$request->user()->can('approve-devices')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized',
                ], 403);
            }

            $action->execute($device, $request->user());

            return response()->json([
                'status' => 'rejected',
                'message' => 'Device rejected',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Block device
     * POST /api/admin/device/block/{id}
     */
    public function block(Request $request, Device $device, BlockDeviceAction $action): JsonResponse
    {
        try {
            if (!$request->user() || !$request->user()->can('approve-devices')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized',
                ], 403);
            }

            $action->execute($device, $request->user());

            return response()->json([
                'status' => 'blocked',
                'message' => 'Device blocked',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
