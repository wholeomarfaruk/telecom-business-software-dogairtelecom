<?php

namespace App\Livewire\Admin\Sms;

use App\Models\Device;
use App\Models\Service;
use App\Models\SimCard;
use App\Models\Sms as SmsModel;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Sms extends Component
{
    use WithPagination;

    #[Url]
    public $search = '';
    public $smsTypeFilter = '';
    public $statusFilter = '';
    public $deviceFilter = '';
    public $simFilter = '';
    public $serviceFilter = '';
    public $dateFrom = '';
    public $dateTo = '';

    public $showDetailsModal = false;
    public $selectedSms = null;

    protected $listeners = ['refreshSms' => '$refresh'];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSmsTypeFilter()
    {
        $this->resetPage();
    }

    public function updatedStatusFilter()
    {
        $this->resetPage();
    }

    public function updatedDeviceFilter()
    {
        $this->resetPage();
    }

    public function updatedSimFilter()
    {
        $this->resetPage();
    }

    public function updatedServiceFilter()
    {
        $this->resetPage();
    }

    public function updatedDateFrom()
    {
        $this->resetPage();
    }

    public function updatedDateTo()
    {
        $this->resetPage();
    }

    public function openDetailsModal($smsId)
    {
        $this->selectedSms = SmsModel::with('device', 'simCard', 'service')->find($smsId);
        $this->showDetailsModal = true;
    }

    public function closeDetailsModal()
    {
        $this->showDetailsModal = false;
        $this->selectedSms = null;
    }

    public function markAsRead($smsId)
    {
        $sms = SmsModel::find($smsId);
        $sms->update(['is_read' => true]);
        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'SMS marked as read.'
        ]);
    }

    public function markAsMatched($smsId)
    {
        $sms = SmsModel::find($smsId);
        $sms->update(['is_matched' => true]);
        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'SMS marked as matched.'
        ]);
    }

    public function markAsIgnored($smsId)
    {
        $sms = SmsModel::find($smsId);
        $sms->update(['message_status' => 'ignored']);
        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'SMS marked as ignored.'
        ]);
    }

    public function render()
    {
        $devices = Device::all();
        $simCards = SimCard::all();
        $services = Service::all();

        $smsRecords = SmsModel::with('device', 'simCard', 'service')
            ->when($this->search, function ($query) {
                $query->where('sms_uid', 'like', '%' . $this->search . '%')
                      ->orWhere('transaction_id', 'like', '%' . $this->search . '%')
                      ->orWhere('from_number', 'like', '%' . $this->search . '%')
                      ->orWhere('receiver_number', 'like', '%' . $this->search . '%')
                      ->orWhere('msg', 'like', '%' . $this->search . '%');
            })
            ->when($this->smsTypeFilter, function ($query) {
                $query->where('sms_type', $this->smsTypeFilter);
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('message_status', $this->statusFilter);
            })
            ->when($this->deviceFilter, function ($query) {
                $query->where('device_id', $this->deviceFilter);
            })
            ->when($this->simFilter, function ($query) {
                $query->where('sim_card_id', $this->simFilter);
            })
            ->when($this->serviceFilter, function ($query) {
                $query->where('service_id', $this->serviceFilter);
            })
            ->when($this->dateFrom, function ($query) {
                $query->where('created_at', '>=', $this->dateFrom);
            })
            ->when($this->dateTo, function ($query) {
                $query->where('created_at', '<=', $this->dateTo . ' 23:59:59');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('livewire.admin.sms.sms', [
            'smsRecords' => $smsRecords,
            'devices' => $devices,
            'simCards' => $simCards,
            'services' => $services,
        ])->layout('layouts.admin.admin');
    }
}
