<?php

namespace App\Livewire\Admin\SimCards;

use App\Models\Device;
use App\Models\SimCard;
use Livewire\Component;
use Livewire\WithPagination;

class SimCards extends Component
{
    use WithPagination;

    public $search = '';
    public $operatorFilter = '';
    public $statusFilter = '';

    public $showAddModal = false;
    public $showEditModal = false;
    public $editingSim = null;

    public $device_id;
    public $slot_number;
    public $mobile_number;
    public $operator;
    public $is_active = true;

    protected $rules = [
        'device_id' => 'required|exists:devices,id',
        'slot_number' => 'required|in:0,1',
        // 'mobile_number' => 'required|string|unique:sim_cards,mobile_number',
        'operator' => 'required|in:GP,Robi,Airtel,Banglalink,Teletalk',
        'is_active' => 'boolean',
    ];

    protected $listeners = ['refreshSimCards' => '$refresh'];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedOperatorFilter()
    {
        $this->resetPage();
    }

    public function updatedStatusFilter()
    {
        $this->resetPage();
    }

    public function openAddModal()
    {
        $this->resetForm();
        $this->showAddModal = true;
    }

    public function openEditModal($simId)
    {
        $this->editingSim = SimCard::find($simId);
        $this->device_id = $this->editingSim->device_id;
        $this->slot_number = $this->editingSim->slot_number;
        $this->mobile_number = $this->editingSim->mobile_number;
        $this->operator = $this->editingSim->operator;
        $this->is_active = $this->editingSim->is_active;
        $this->rules['mobile_number'] = 'required|string|unique:sim_cards,mobile_number,' . $simId . ',id';
        $this->showEditModal = true;
    }

    public function saveSim()
    {
        $this->validate();

        if ($this->editingSim) {
            
            $this->editingSim->update([
                'device_id' => $this->device_id,
                'slot_number' => $this->slot_number,
                'mobile_number' => $this->mobile_number,
                'operator' => $this->operator,
                'is_active' => $this->is_active,
            ]);
            $this->dispatch('toast',[
                'type' => 'success',
                'message' => 'SIM updated successfully.'
            ]);
           
        } else {
            $same_sim = SimCard::where('device_id', $this->device_id)
                        ->where('slot_number', $this->slot_number)
                        ->first();
                        if ($same_sim) {
                            $this->addError('slot_number', 'This slot is already assigned for the selected device.');
                            return;
                        }
            SimCard::create([
                'device_id' => $this->device_id,
                'slot_number' => $this->slot_number,
                'mobile_number' => $this->mobile_number,
                'operator' => $this->operator,
                'is_active' => $this->is_active,
            ]);
            $this->dispatch('toast',[
                'type' => 'success',
                'message' => 'SIM added successfully.'
            ]);
         
        }

        $this->closeModals();
        $this->resetForm();
    }

    public function toggleStatus($simId)
    {
        $sim = SimCard::find($simId);
        $sim->update(['is_active' => !$sim->is_active]);

        // If SIM is deactivated, deactivate all services
        if (!$sim->is_active) {
            $sim->simServices()->update(['is_active' => false]);
        }
            $this->dispatch('toast',[
                'type' => 'success',
                'message' => 'SIM status updated.'
            ]);
        
            

      
    }

    public function deleteSim($simId)
    {
        SimCard::find($simId)->delete();
            $this->dispatch('toast',[
                    'type' => 'success',
                    'message' => 'SIM deleted successfully.'
                ]);
        
    }

    public function closeModals()
    {
        $this->showAddModal = false;
        $this->showEditModal = false;
        $this->editingSim = null;
    }

    private function resetForm()
    {
        $this->device_id = '';
        $this->slot_number = '';
        $this->mobile_number = '';
        $this->operator = '';
        $this->is_active = true;
        $this->rules['mobile_number'] = 'required|string|unique:sim_cards,mobile_number';
    }

    public function render()
    {
        $devices = Device::where('status', 'active')->get();

        $simCards = SimCard::with('device')
            ->when($this->search, function ($query) {
                $query->where('mobile_number', 'like', '%' . $this->search . '%')
                      ->orWhereHas('device', function ($q) {
                          $q->where('device_name', 'like', '%' . $this->search . '%');
                      });
            })
            ->when($this->operatorFilter, function ($query) {
                $query->where('operator', $this->operatorFilter);
            })
            ->when($this->statusFilter !== '', function ($query) {
                $query->where('is_active', $this->statusFilter === 'active');
            })
            ->paginate(10);

        return view('livewire.admin.sim-cards.sim-cards', [
            'simCards' => $simCards,
            'devices' => $devices,
        ])->layout('layouts.admin.admin');
    }
}