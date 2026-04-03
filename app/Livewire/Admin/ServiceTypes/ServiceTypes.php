<?php

namespace App\Livewire\Admin\ServiceTypes;

use App\Models\Category;
use App\Models\ServiceType;
use Livewire\Component;
use Livewire\WithPagination;

class ServiceTypes extends Component
{
    use WithPagination;

    public $search = '';
    public $categoryFilter = '';
    public $serviceTypes = [];
    public $categories = [];

    public $showModal = false;
    public $editingServiceType = null;
    public $categoryId = '';
    public $name = '';
    public $slug = '';
    public $description = '';
    public $isActive = true;
    public $sortOrder = 0;

    protected $rules = [
        'name' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:service_types,slug',
        'description' => 'nullable|string',
        'isActive' => 'boolean',
        'sortOrder' => 'required|integer|min:0',
    ];

    public function mount()
    {
        $this->categories = Category::where('is_active', true)->get();
        $this->loadServiceTypes();
    }

    public function loadServiceTypes()
    {
        $query = ServiceType::with('categories')
            ->withCount('services')
            ->when(!empty($this->search), function ($q) {
                $q->where(function ($subQ) {
                    $subQ->where('name', 'like', '%' . $this->search . '%')
                         ->orWhere('slug', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->categoryFilter, function ($q) {
                $q->whereHas('categories', function ($subQ) {
                    $subQ->where('id', $this->categoryFilter);
                });
            })
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc');

        $this->serviceTypes = $query->get();
    }

    public function updatedSearch()
    {
        $this->resetPage();
        $this->loadServiceTypes();
    }

    public function updatedCategoryFilter()
    {
        $this->resetPage();
        $this->loadServiceTypes();
    }

    public function createServiceType()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function editServiceType($id)
    {
        $this->editingServiceType = ServiceType::find($id);

        if (!$this->editingServiceType) {
            return;
        }

        $this->name = $this->editingServiceType->name;
        $this->slug = $this->editingServiceType->slug;
        $this->description = $this->editingServiceType->description;
        $this->isActive = $this->editingServiceType->is_active;
        $this->sortOrder = $this->editingServiceType->sort_order;
        $this->showModal = true;
    }

    public function saveServiceType()
    {
        $rules = $this->rules;

        if ($this->editingServiceType) {
            $rules['slug'] = 'required|string|max:255|unique:service_types,slug,' . $this->editingServiceType->id;
        }

        $this->validate($rules);

        $payload = [
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'is_active' => $this->isActive,
            'sort_order' => $this->sortOrder,
        ];

        if ($this->editingServiceType) {
            $this->editingServiceType->update($payload);
            $message = 'Service Type updated successfully';
        } else {
            ServiceType::create($payload);
            $message = 'Service Type created successfully';
        }

        $this->loadServiceTypes();
        $this->closeModal();

        $this->dispatch('toast', ['type' => 'success', 'message' => $message]);
    }

    public function toggleActive($id)
    {
        $st = ServiceType::find($id);
        if ($st) {
            $st->update(['is_active' => !$st->is_active]);
            $this->loadServiceTypes();
            $this->dispatch('toast', ['type' => 'success', 'message' => 'Service type ' . ($st->is_active ? 'activated' : 'deactivated') . ' successfully']);
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->editingServiceType = null;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->categoryId = '';
        $this->name = '';
        $this->slug = '';
        $this->description = '';
        $this->isActive = true;
        $this->sortOrder = 0;
    }

    public function render()
    {
        return view('livewire.admin.service-types.service-types')->layout('layouts.admin.admin');
    }
}
