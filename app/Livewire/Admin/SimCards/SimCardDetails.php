<?php

namespace App\Livewire\Admin\SimCards;

use App\Models\Category;
use App\Models\Service;
use App\Models\SimCard;
use App\Models\SimService;
use Livewire\Component;

class SimCardDetails extends Component
{
    public $simCard;
    public $categories;
    public $selectedServices = [];
    public $showBulkAssign = false;

    public function mount($id)
    {
        $this->simCard = SimCard::with('simServices.service.category')->findOrFail($id);
        $this->categories = Category::with(['services' => function ($query) {
            $query->where('is_hidden', false)->where('is_active', true);
        }])->get();

        // Initialize selected services 
        foreach ($this->simCard->simServices as $simService) {
            $this->selectedServices[$simService->service_id] = true;
        }
    }

    public function updatedSelectedServices($value, $serviceId)
    {
        if ($value) {
            // Assign service
            SimService::updateOrCreate(
                ['sim_card_id' => $this->simCard->id, 'service_id' => $serviceId],
                ['is_active' => true]
            );
        } else {
            // Remove service
            SimService::where('sim_card_id', $this->simCard->id)
                      ->where('service_id', $serviceId)
                      ->delete();
        }
        $this->dispatch('toast',[
            'type' => 'success',
            'message' => 'Service assignment updated.'
        ]);

    }



    public function toggleServiceStatus($serviceId)
    {
        $simService = SimService::where('sim_card_id', $this->simCard->id)
                                ->where('service_id', $serviceId)
                                ->first();

        if ($simService) {
            $simService->update(['is_active' => !$simService->is_active]);
            $this->dispatch('toast',[
                'type' => 'success',
                'message' => 'Service status updated.'
            ]);
        
        }
    }

    public function bulkAssign()
    {
        $services = Service::whereIn('id', $this->selectedServices)->get();

        foreach ($services as $service) {
            SimService::updateOrCreate(
                ['sim_card_id' => $this->simCard->id, 'service_id' => $service->id],
                ['is_active' => true]
            );
        }

        $this->dispatch('toast',[
            'type' => 'success',
            'message' => 'Services assigned successfully.'
        ]);
     
        $this->showBulkAssign = false;
    }

    public function render()
    {
        $this->simCard->load('simServices.service.category'); // Refresh

        return view('livewire.admin.sim-cards.sim-card-details')->layout('layouts.admin.admin');
    }
}