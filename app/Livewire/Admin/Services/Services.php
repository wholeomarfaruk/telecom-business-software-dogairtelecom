<?php

namespace App\Livewire\Admin\Services;

use App\Models\Service;
use App\Models\Category;
use App\Models\ServiceType;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;

class Services extends Component
{
    use WithPagination;

    public $search = '';
    public $categoryFilter;
    public $serviceTypeFilter;
    public $activeFilter;
    public $hiddenFilter;
    public $services = [];
    public $categories = [];
    public $serviceTypes = [];

    // Edit modal
    public $showEditModal = false;
    public $editingService = null;
    public $editName;
    public $editServiceUid;
    public $editCategoryId;
    public $editServiceTypeId;
    public $editUssd;
    public $editFeeType;
    public $editFeeRate;
    public $editFeeEditable = true;
    public $editCommissionType;
    public $editCommissionRate;
    public $editAutoApplyCommission = false;
    public $editCommissionReceiveMode;
    public $editPin;
    public $editIsActive = true;
    public $editIsHidden = false;
    public $editJsonInstruction;
    public $editJsonData;

    // Pin update modal
    public $showPinModal = false;
    public $pinService;
    public $newPin;
    public $confirmPin;

    // JSON view modals
    public $showInstructionModal = false;
    public $showDataModal = false;
    public $jsonContent = '';
    public $categoryserviceTypes = [];
    protected $rules = [
        'search' => 'string|max:255',
        'categoryFilter' => 'nullable|exists:categories,id',
        'activeFilter' => 'nullable|in:active,inactive,all',
        'hiddenFilter' => 'nullable|in:visible,hidden,all',
        'editName' => 'required|string|max:255',
        'editServiceUid' => 'required|string|max:255|unique:services,service_uid',
        'editCategoryId' => 'required|exists:categories,id',
        'editServiceTypeId' => 'required|exists:service_types,id',
        'editUssd' => 'nullable|string|max:255',
        'editFeeType' => 'nullable|string|max:50',
        'editFeeRate' => 'nullable|numeric|min:0',
        'editFeeEditable' => 'boolean',
        'editCommissionType' => 'nullable|string|max:50',
        'editCommissionRate' => 'nullable|numeric|min:0',
        'editAutoApplyCommission' => 'boolean',
        'editCommissionReceiveMode' => 'nullable|string|max:50',
        'editIsActive' => 'boolean',
        'editIsHidden' => 'boolean',
        'editJsonInstruction' => 'nullable|json',
        'editJsonData' => 'nullable|json',
        'newPin' => 'required|string|min:4|max:10',
        'confirmPin' => 'required|same:newPin',
    ];

    public function mount()
    {
        $this->categories = Category::where('is_active', true)->get();
        $this->serviceTypes = ServiceType::where('is_active', true)->get();
        $this->loadServices();
    }

    public function loadServices()
    {
        $query = Service::with(['category', 'serviceType'])
            ->when(!empty($this->search), function ($q) {
                $q->where(function ($subQ) {
                    $subQ->where('name', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('service_uid', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('ussd', 'LIKE', '%' . $this->search . '%');
                });
            })
            ->when($this->categoryFilter, function ($q) {
                $q->where('category_id', $this->categoryFilter);
            })
            ->when($this->serviceTypeFilter, function ($q) {
                $q->where('service_type_id', $this->serviceTypeFilter);
            })
            ->when($this->activeFilter !== '', function ($q) {
                if ($this->activeFilter === 'active') {
                    $q->where('is_active', true);
                } elseif ($this->activeFilter === 'inactive') {
                    $q->where('is_active', false);
                }
            })
            ->when($this->hiddenFilter !== '', function ($q) {
                if ($this->hiddenFilter === 'visible') {
                    $q->where('is_hidden', false);
                } elseif ($this->hiddenFilter === 'hidden') {
                    $q->where('is_hidden', true);
                }
            })
            ->orderBy('created_at', 'desc');

        $this->services = $query->get();
    }

    public function updatedSearch()
    {
        $this->resetPage();
        $this->loadServices();
    }

    public function updatedCategoryFilter()
    {
        $this->resetPage();
        $this->serviceTypeFilter = '';
        $this->loadServices();
    }

    public function updatedServiceTypeFilter()
    {
        $this->resetPage();
        $this->loadServices();
    }

    public function updatedActiveFilter()
    {
        $this->resetPage();
        $this->loadServices();
    }

    public function updatedHiddenFilter()
    {
        $this->resetPage();
        $this->loadServices();
    }

    public function editService($serviceId)
    {
        $this->editingService = Service::find($serviceId);
        if ($this->editingService) {
            $this->editName = $this->editingService->name;
            $this->editServiceUid = $this->editingService->service_uid;
            $this->editCategoryId = $this->editingService->category_id;
            $this->editServiceTypeId = $this->editingService->service_type_id;
            $this->editUssd = $this->editingService->ussd;
            $this->editFeeType = $this->editingService->fee_type;
            $this->editFeeRate = $this->editingService->fee_rate;
            $this->editFeeEditable = (bool) $this->editingService->fee_editable;
            $this->editCommissionType = $this->editingService->commission_type;
            $this->editCommissionRate = $this->editingService->commission_rate;
            $this->editAutoApplyCommission = (bool) $this->editingService->auto_apply_commission;
            $this->editCommissionReceiveMode = $this->editingService->commission_receive_mode;
            $this->editPin;
            $this->editIsActive = $this->editingService->is_active;
            $this->editIsHidden = $this->editingService->is_hidden;
            $this->editJsonInstruction = $this->editingService->json_instruction ? json_encode($this->editingService->json_instruction, JSON_PRETTY_PRINT) : '';
            $this->editJsonData = $this->editingService->json_data ? json_encode($this->editingService->json_data, JSON_PRETTY_PRINT) : '';
            $this->showEditModal = true;
            $this->categoryserviceTypes = ServiceType::whereHas('categories', function ($query) {
                $query->where('categories.id', $this->editCategoryId);
            })->get();
       
        }
    }

    public function updateService()
    {
        $this->validate([
            'editName' => 'required|string|max:255',
            'editServiceUid' => 'required|string|max:255|unique:services,service_uid,' . $this->editingService->id,
            'editCategoryId' => 'exists:categories,id',
            'editUssd' => 'nullable|string|max:255',
            'editFeeType' => 'nullable|string|max:50',
            'editFeeRate' => 'nullable|numeric|min:0',
            'editFeeEditable' => 'boolean',
            'editCommissionType' => 'nullable|string|max:50',
            'editCommissionRate' => 'nullable|numeric|min:0',
            'editAutoApplyCommission' => 'boolean',
            'editCommissionReceiveMode' => 'nullable|string|max:50',
            'editIsActive' => 'boolean',
            'editIsHidden' => 'boolean',
            'editJsonInstruction' => 'nullable|json',
            'editJsonData' => 'nullable|json',
        ]);

        if ($this->editingService) {
            $serviceType = ServiceType::find($this->editServiceTypeId);
            if ($serviceType && $serviceType->categories->where('id', $this->editCategoryId)->isEmpty()) {
                $this->addError('editServiceTypeId', 'Selected service type does not belong to selected category.');
                return;
            }

            // dd($this->editServiceTypeId);
            $this->editingService->update([
                'name' => $this->editName,
                'service_uid' => $this->editServiceUid,
                'category_id' => empty($this->editCategoryId) ? null : $this->editCategoryId,
                'service_type_id' => empty($this->editServiceTypeId) ? null : $this->editServiceTypeId,
                'ussd' => $this->editUssd,
                'fee_type' => $this->editFeeType ?: null,
                'fee_rate' => $this->editFeeRate !== '' ? $this->editFeeRate : null,
                'fee_editable' => (bool) $this->editFeeEditable,
                'commission_type' => $this->editCommissionType ?: null,
                'commission_rate' => $this->editCommissionRate !== '' ? $this->editCommissionRate : null,
                'auto_apply_commission' => (bool) $this->editAutoApplyCommission,
                'commission_receive_mode' => $this->editCommissionReceiveMode ?: null,
                'is_active' => $this->editIsActive,
                'is_hidden' => $this->editIsHidden,
                'json_instruction' => $this->editJsonInstruction ? json_decode($this->editJsonInstruction, true) : null,
                'json_data' => $this->editJsonData ? json_decode($this->editJsonData, true) : null,
            ]);

            $this->loadServices();
            $this->closeEditModal();

            $this->dispatch('toast', [
                'type' => 'success',
                'message' => 'Service updated successfully',
            ]);
        }
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->editingService = null;
        $this->resetEditFields();
    }

    private function resetEditFields()
    {

        $this->editIsActive = true;
        $this->editIsHidden = false;

        $this->reset([
            'editName',
            'editServiceUid',
            'editCategoryId',
            'editServiceTypeId',
            'editUssd',
            'editFeeType',
            'editFeeRate',
            'editFeeEditable',
            'editCommissionType',
            'editCommissionRate',
            'editAutoApplyCommission',
            'editCommissionReceiveMode',
            'editPin',
            'editJsonInstruction',
            'editJsonData',
        ]);
    }

    public function toggleActive($serviceId)
    {
        $service = Service::find($serviceId);
        if ($service) {
            $service->update(['is_active' => !$service->is_active]);
            $this->loadServices();

            $this->dispatch('toast', [
                'type' => 'success',
                'message' => 'Service ' . ($service->is_active ? 'activated' : 'deactivated') . ' successfully',
            ]);
        }
    }

    public function toggleHidden($serviceId)
    {
        $service = Service::find($serviceId);
        if ($service) {
            $service->update(['is_hidden' => !$service->is_hidden]);
            $this->loadServices();

            $this->dispatch('toast', [
                'type' => 'success',
                'message' => 'Service visibility updated successfully',
            ]);
        }
    }

    public function openPinModal($serviceId)
    {
        $this->pinService = Service::find($serviceId);
        $this->newPin;
        $this->confirmPin;
        $this->showPinModal = true;
    }

    public function updatePin()
    {
        $this->validate([
            'newPin' => 'required|string|min:4|max:10',
            'confirmPin' => 'required|same:newPin',
        ]);

        if ($this->pinService) {
            $this->pinService->update(['pin' => base64_encode($this->newPin)]);
            $this->loadServices();
            $this->closePinModal();

            $this->dispatch('toast', [
                'type' => 'success',
                'message' => 'PIN updated successfully',
            ]);
        }
    }

    public function closePinModal()
    {
        $this->showPinModal = false;
        $this->pinService = null;
        $this->newPin = '';
        $this->confirmPin = '';
    }

    public function viewJsonInstruction($serviceId)
    {
        $service = Service::find($serviceId);
        if ($service && $service->json_instruction) {
            $this->jsonContent = json_encode($service->json_instruction, JSON_PRETTY_PRINT);
            $this->showInstructionModal = true;
        }
    }

    public function viewJsonData($serviceId)
    {
        $service = Service::find($serviceId);
        if ($service && $service->json_data) {
            $this->jsonContent = json_encode($service->json_data, JSON_PRETTY_PRINT);
            $this->showDataModal = true;
        }
    }

    public function closeJsonModal()
    {
        $this->showInstructionModal = false;
        $this->showDataModal = false;
        $this->jsonContent = '';
    }

    public function render()
    {
        return view('livewire.admin.services.services')->layout('layouts.admin.admin');
    }
    public function updatedEditCategoryId()
    {
        if ($this->editCategoryId) {
            $serviceTypes = ServiceType::whereHas('categories', function ($query) {
                $query->where('categories.id', $this->editCategoryId);
            })->get();

            $this->categoryserviceTypes = $serviceTypes;
        } else {
            $this->categoryserviceTypes = [];
        }
    }
}
