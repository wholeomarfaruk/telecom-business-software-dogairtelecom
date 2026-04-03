<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class Categories extends Component
{
    use WithPagination;

    public $search = '';
    public $categories = [];

    // Create/Edit modal
    public $showModal = false;
    public $editingCategory = null;
    public $name = '';
    public $slug = '';
    public $balance = 0.00;
    public $description = '';
    public $isActive = true;
    public $isBalancable = false;
    public $logo = null;

    protected $rules = [
        'search' => 'string|max:255',
        'name' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:categories,slug',
        'balance' => 'required|numeric|min:0',
        'description' => 'nullable|string',
        'isActive' => 'boolean',
        'isBalancable' => 'boolean',
    ];
    protected $listeners = ['mediaSelected'];
    public function mount()
    {
        $this->loadCategories();
    }
    public function mediaSelected($field, $id)
    {
        // dd($field);
        if (is_array($id)) {
            $this->$field = array_unique(array_merge($this->$field ?? [], $id));
        } else {
            $this->$field = $id;
        }
        // $this->{$field} = array_merge($this->{$field} ?? [], (array)$id);

    }
    public function removeMedia($field, $id = null)
    {

        if ($id && is_array($this->$field)) {
            // remove specific file from multiple selection

            if (isset($this->{$field}[$id])) {
                unset($this->{$field}[$id]);
            } else {
                $this->{$field} = array_filter(
                    $this->{$field},
                    fn($item) => ($item['id'] ?? null) != $id
                );
            }
        } else {
            // single file
            $this->$field = null;
        }
    }
    public function loadCategories()
    {
        $query = Category::withCount(['services', 'serviceTypes'])
            ->when(!empty($this->search), function ($q) {
                $q->where(function ($subQ) {
                    $subQ->where('name', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('slug', 'LIKE', '%' . $this->search . '%');
                });
            })
            ->orderBy('created_at', 'desc');

        $this->categories = $query->get();
    }

    public function updatedSearch()
    {
        $this->resetPage();
        $this->loadCategories();
    }

    public function createCategory()
    {
        $this->resetModal();
        $this->showModal = true;
    }

    public function editCategory($categoryId)
    {
        $this->editingCategory = Category::find($categoryId);
        if ($this->editingCategory) {
            $this->name = $this->editingCategory->name;
            $this->slug = $this->editingCategory->slug;
            $this->balance = $this->editingCategory->balance;
            $this->description = $this->editingCategory->description;
            $this->isActive = $this->editingCategory->is_active;
            $this->isBalancable = $this->editingCategory->is_balancable;
            $this->showModal = true;
        }
    }

    public function saveCategory()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . ($this->editingCategory ? $this->editingCategory->id : 'NULL') . ',id',
            'balance' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'isActive' => 'boolean',
            'isBalancable' => 'boolean',
        ]);

        $data = [
            'name' => $this->name,
            'slug' => $this->slug,
            'balance' => $this->balance,
            'description' => $this->description,
            'is_active' => $this->isActive,
            'is_balancable' => $this->isBalancable,
            'logo' => $this->logo,
        ];

        if ($this->editingCategory) {
            $this->editingCategory->update($data);
            $message = 'Category updated successfully';
        } else {
            Category::create($data);
            $message = 'Category created successfully';
        }

        $this->loadCategories();
        $this->closeModal();

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => $message,
        ]);
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->editingCategory = null;
        $this->resetModal();
    }

    private function resetModal()
    {
        $this->name = '';
        $this->slug = '';
        $this->balance = 0.00;
        $this->description = '';
        $this->isActive = true;
        $this->isBalancable = false;
    }

    public function toggleActive($categoryId)
    {
        $category = Category::find($categoryId);
        if ($category) {
            $category->update(['is_active' => !$category->is_active]);
            $this->loadCategories();

            $this->dispatch('toast', [
                'type' => 'success',
                'message' => 'Category ' . ($category->is_active ? 'activated' : 'deactivated') . ' successfully',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.admin.categories.categories')->layout('layouts.admin.admin');
    }
}
