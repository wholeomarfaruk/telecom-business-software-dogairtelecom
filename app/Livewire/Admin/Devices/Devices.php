<?php

namespace App\Livewire\Admin\Devices;

use App\Models\Device;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Http;

class Devices extends Component
{
    use WithPagination;

    public $search = '';
    public $devices = [];
    public $selectedDevice = null;
    public $showDetailModal = false;
    public $approvalInProgress = false;
    public $selectedAction = null;

    protected $rules = [
        'search' => 'string|max:255',
    ];

    public function mount()
    {
        $this->loadDevices();
    }

    public function loadDevices()
    {
        if (!empty($this->search)) {
            $this->devices = Device::where('device_name', 'LIKE', '%' . $this->search . '%')
                ->orWhere('device_uid', 'LIKE', '%' . $this->search . '%')
                ->orWhere('last_ip', 'LIKE', '%' . $this->search . '%')
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $this->devices = Device::orderBy('created_at', 'desc')->get();
        }
    }

    public function updatedSearch()
    {
        $this->resetPage();
        $this->loadDevices();
    }

    public function viewDevice($deviceId)
    {
        $this->selectedDevice = Device::find($deviceId);
        $this->showDetailModal = true;
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->selectedDevice = null;
    }

    public function approveDevice($deviceId)
    {
        $this->approvalInProgress = true;
        $this->selectedAction = 'approve';

        $device = Device::find($deviceId);
        if (!$device) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Device not found',
            ]);
            $this->approvalInProgress = false;
            return;
        }

        try {
            $device->approve();
            $this->loadDevices();

            $this->dispatch('toast', [
                'type' => 'success',
                'message' => 'Device approved successfully',
            ]);
            $this->closeDetailModal();
        } catch (\Exception $e) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Error approving device: ' . $e->getMessage(),
            ]);
        }
        $this->approvalInProgress = false;
    }

    public function rejectDevice($deviceId)
    {
        $this->approvalInProgress = true;
        $this->selectedAction = 'reject';

        $device = Device::find($deviceId);
        if (!$device) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Device not found',
            ]);
            $this->approvalInProgress = false;
            return;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . auth()->user()->currentAccessToken()->plainTextToken ?? null,
            ])->post(route('api.admin.device.reject', $device->id));

            if ($response->successful()) {
                $device->reject();
                $this->loadDevices();

                $this->dispatch('toast', [
                    'type' => 'success',
                    'message' => 'Device rejected successfully',
                ]);

                $this->closeDetailModal();
            } else {
                $this->dispatch('toast', [
                    'type' => 'error',
                    'message' => 'Failed to reject device',
                ]);
            }
        } catch (\Exception $e) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Error rejecting device: ' . $e->getMessage(),
            ]);
        }

        $this->approvalInProgress = false;
    }

    public function blockDevice($deviceId)
    {
        $this->approvalInProgress = true;
        $this->selectedAction = 'block';

        $device = Device::find($deviceId);
        if (!$device) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Device not found',
            ]);
            $this->approvalInProgress = false;
            return;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . auth()->user()->currentAccessToken()->plainTextToken ?? null,
            ])->post(route('api.admin.device.block', $device->id));

            if ($response->successful()) {
                $device->block();
                $this->loadDevices();

                $this->dispatch('toast', [
                    'type' => 'success',
                    'message' => 'Device blocked successfully',
                ]);

                $this->closeDetailModal();
            } else {
                $this->dispatch('toast', [
                    'type' => 'error',
                    'message' => 'Failed to block device',
                ]);
            }
        } catch (\Exception $e) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Error blocking device: ' . $e->getMessage(),
            ]);
        }

        $this->approvalInProgress = false;
    }

    public function getStatusBadgeClass($status)
    {
        return match ($status) {
            'pending' => 'bg-warning text-dark',
            'active' => 'bg-success text-white',
            'rejected' => 'bg-danger text-white',
            'blocked' => 'bg-secondary text-white',
            default => 'bg-light text-dark',
        };
    }

    public function getOnlineBadgeClass($isOnline)
    {
        return $isOnline ? 'bg-success' : 'bg-secondary';
    }

    public function sendCommandToDevice($deviceId, $action)
    {
        $device = Device::find($deviceId);

        if (!$device || !$device->isActive() || $device->isBlocked()) {
            $this->dispatch('toast', ['type' => 'error', 'message' => 'Cannot send command: invalid device state']);
            return;
        }

        $command = [
            'action' => $action,
        ];

        event(new \App\Events\SendCommandToDevice($device->id, $command));

        $this->dispatch('toast', ['type' => 'success', 'message' => 'Command sent to device']);
    }

    public function pushTransactionToDevice($deviceId, $service, $number, $amount)
    {
        $device = Device::find($deviceId);

        if (!$device || !$device->isActive() || $device->isBlocked()) {
            $this->dispatch('toast', ['type' => 'error', 'message' => 'Cannot push transaction: invalid device state']);
            return;
        }

        $transaction = [
            'service' => $service,
            'number' => $number,
            'amount' => $amount,
        ];

        event(new \App\Events\SendTransactionToDevice($device->id, $transaction));

        $this->dispatch('toast', ['type' => 'success', 'message' => 'Transaction pushed to device']);
    }

    public function render()
    {
        return view('livewire.admin.devices.devices')->layout('layouts.admin.admin');
    }
}
