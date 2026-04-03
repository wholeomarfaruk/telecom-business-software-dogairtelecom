<?php

namespace App\Livewire\Admin\Customers;

use App\Livewire\Traits\WithMediaPicker;
use App\Models\Customer;
use App\Models\CustomerData;
use App\Models\File;
use App\Models\ServiceType;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class Customers extends Component
{
    use WithPagination;
    use WithMediaPicker;

    // Search & filter
    public $search = '';
    public $statusFilter = '';

    // Modals
    public $showCustomerModal = false;
    public $showDetailModal = false;
    public $showDataModal = false;

    // Customer form
    public $editingCustomerId = null;
    public $newCustomerName = '';
    public $newCustomerEmail = '';
    public $newCustomerPhone = '';
    public $newCustomerCountryCode = '+88';
    public $newCustomerAddress = '';
    public $newCustomerImage = null;
    public $newCustomerBalance = 0;
    public $newCustomerNote = '';
    public $newCustomerStatus = 'active';
    public $newCustomerJsonData = '';

    // Details
    public $selectedCustomer = null;
    public $customerDataItems;

    // Customer data form
    public $editingDataItemId = null;
    public $dataServiceTypeId = '';
    public $dataName = '';
    public $dataValue = '';
    public $dataImage = null;
    public $dataDocument = null;
    public $dataNote = '';
    public $dataJsonData = '';

    public $serviceTypes = [];

    public function mount(): void
    {
        $this->serviceTypes = ServiceType::query()
            ->orderByDesc('is_active')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $this->customerDataItems = collect();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $customers = Customer::query()
            ->withCount('customerData')
            ->when(! empty($this->search), fn ($query) => $query->search($this->search))
            ->when(! empty($this->statusFilter), fn ($query) => $query->where('status', $this->statusFilter))
            ->latest()
            ->paginate(10);

        return view('livewire.admin.customers.customers', [
            'customers' => $customers,
        ])->layout('layouts.admin.admin');
    }

    /**
     * Customer create / edit
     */
    public function openCreateModal(): void
    {
        if (! $this->authorizeAction('customer.create')) {
            return;
        }

        $this->editingCustomerId = null;
        $this->resetCustomerForm();
        $this->showCustomerModal = true;
    }

    public function openEditModal(int $customerId): void
    {
        if (! $this->authorizeAction('customer.edit')) {
            return;
        }

        $customer = Customer::find($customerId);

        if (! $customer) {
            $this->toast('error', 'Customer not found');

            return;
        }

        $this->editingCustomerId = $customer->id;
        $this->newCustomerName = $customer->name ?? '';
        $this->newCustomerEmail = $customer->email ?? '';
        $this->newCustomerPhone = $customer->phone ?? '';
        $this->newCustomerCountryCode = $customer->country_code ?? '+88';
        $this->newCustomerAddress = $customer->address ?? '';
        $this->newCustomerImage = $customer->image;
        $this->newCustomerBalance = $customer->balance ?? 0;
        $this->newCustomerNote = $customer->note ?? '';
        $this->newCustomerStatus = $customer->status ?? 'active';
        $this->newCustomerJsonData = $customer->json_data
            ? json_encode($customer->json_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            : '';

        $this->showCustomerModal = true;
    }

    public function closeCustomerModal(): void
    {
        $this->showCustomerModal = false;
        $this->editingCustomerId = null;
        $this->resetCustomerForm();
    }

    public function saveCustomer(): void
    {
        $isEditing = (bool) $this->editingCustomerId;
        $permission = $isEditing ? 'customer.edit' : 'customer.create';

        if (! $this->authorizeAction($permission)) {
            return;
        }

        $this->validateCustomerForm();

        $jsonData = $this->decodeJsonField($this->newCustomerJsonData, 'newCustomerJsonData');

        if ($this->getErrorBag()->has('newCustomerJsonData')) {
            return;
        }

        try {
            DB::beginTransaction();

            $payload = [
                'name' => $this->newCustomerName,
                'email' => $this->newCustomerEmail ?: null,
                'phone' => $this->newCustomerPhone,
                'country_code' => $this->newCustomerCountryCode,
                'address' => $this->newCustomerAddress ?: null,
                'image' => $this->newCustomerImage ?: null,
                'balance' => $this->newCustomerBalance ?? 0,
                'note' => $this->newCustomerNote ?: null,
                'status' => $this->newCustomerStatus,
                'json_data' => $jsonData,
            ];

            if ($isEditing) {
                $customer = Customer::find($this->editingCustomerId);

                if (! $customer) {
                    throw new \RuntimeException('Customer not found');
                }

                $customer->update($payload);
                $message = 'Customer updated successfully';

                if ($this->selectedCustomer?->id === $customer->id) {
                    $this->refreshSelectedCustomer();
                }
            } else {
                Customer::create($payload);
                $message = 'Customer created successfully';
            }

            DB::commit();

            $this->toast('success', $message);
            $this->closeCustomerModal();
            $this->resetPage();
        } catch (\Throwable $exception) {
            DB::rollBack();
            $this->toast('error', 'Error saving customer: '.$exception->getMessage());
        }
    }

    public function deleteCustomer(int $customerId): void
    {
        if (! $this->authorizeAction('customer.delete')) {
            return;
        }

        try {
            DB::beginTransaction();

            $customer = Customer::find($customerId);

            if (! $customer) {
                DB::rollBack();
                $this->toast('error', 'Customer not found');

                return;
            }

            $customer->delete();
            DB::commit();

            if ($this->selectedCustomer?->id === $customerId) {
                $this->closeDetailModal();
            }

            $this->toast('success', 'Customer deleted successfully');
            $this->resetPage();
        } catch (\Throwable $exception) {
            DB::rollBack();
            $this->toast('error', 'Error deleting customer: '.$exception->getMessage());
        }
    }

    /**
     * Customer details
     */
    public function viewCustomer(int $customerId): void
    {
        if (! $this->authorizeAction('customer.view')) {
            return;
        }

        $customer = Customer::with(['customerData.serviceType'])->find($customerId);

        if (! $customer) {
            $this->toast('error', 'Customer not found');

            return;
        }

        $this->selectedCustomer = $customer;
        $this->customerDataItems = $customer->customerData;
        $this->showDetailModal = true;
    }

    public function closeDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->selectedCustomer = null;
        $this->customerDataItems = collect();
    }

    /**
     * Customer data
     */
    public function openAddDataModal(): void
    {
        if (! $this->authorizeAction('customer_data.create', 'customer.create')) {
            return;
        }

        if (! $this->selectedCustomer) {
            return;
        }

        $this->editingDataItemId = null;
        $this->resetDataForm();
        $this->showDataModal = true;
    }

    public function openEditDataModal(int $dataId): void
    {
        if (! $this->authorizeAction('customer_data.edit', 'customer.edit')) {
            return;
        }

        if (! $this->selectedCustomer) {
            return;
        }

        $data = CustomerData::query()
            ->where('customer_id', $this->selectedCustomer->id)
            ->whereKey($dataId)
            ->first();

        if (! $data) {
            $this->toast('error', 'Customer data not found');

            return;
        }

        $this->editingDataItemId = $data->id;
        $this->dataServiceTypeId = $data->service_type_id ? (string) $data->service_type_id : '';
        $this->dataName = $data->name ?? '';
        $this->dataValue = $data->value ?? '';
        $this->dataImage = $data->image;
        $this->dataDocument = $data->document;
        $this->dataNote = $data->note ?? '';
        $this->dataJsonData = $data->json_data
            ? json_encode($data->json_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            : '';

        $this->showDataModal = true;
    }

    public function closeDataModal(): void
    {
        $this->showDataModal = false;
        $this->editingDataItemId = null;
        $this->resetDataForm();
    }

    public function saveCustomerData(): void
    {
        $isEditing = (bool) $this->editingDataItemId;
        $permission = $isEditing ? 'customer_data.edit' : 'customer_data.create';
        $fallback = $isEditing ? 'customer.edit' : 'customer.create';

        if (! $this->authorizeAction($permission, $fallback)) {
            return;
        }

        if (! $this->selectedCustomer) {
            $this->toast('error', 'Please select a customer first');

            return;
        }

        $this->validateCustomerDataForm();

        $jsonData = $this->decodeJsonField($this->dataJsonData, 'dataJsonData');

        if ($this->getErrorBag()->has('dataJsonData')) {
            return;
        }

        try {
            DB::beginTransaction();

            $payload = [
                'service_type_id' => $this->dataServiceTypeId ?: null,
                'name' => $this->dataName,
                'value' => $this->dataValue ?: null,
                'image' => $this->dataImage ?: null,
                'document' => $this->dataDocument ?: null,
                'note' => $this->dataNote ?: null,
                'json_data' => $jsonData,
            ];

            if ($isEditing) {
                $data = CustomerData::query()
                    ->where('customer_id', $this->selectedCustomer->id)
                    ->whereKey($this->editingDataItemId)
                    ->first();

                if (! $data) {
                    throw new \RuntimeException('Customer data not found');
                }

                $data->update($payload);
                $message = 'Customer data updated successfully';
            } else {
                $payload['customer_id'] = $this->selectedCustomer->id;
                CustomerData::create($payload);
                $message = 'Customer data added successfully';
            }

            DB::commit();

            $this->refreshSelectedCustomer();
            $this->toast('success', $message);
            $this->closeDataModal();
        } catch (\Throwable $exception) {
            DB::rollBack();
            $this->toast('error', 'Error saving customer data: '.$exception->getMessage());
        }
    }

    public function deleteCustomerData(int $dataId): void
    {
        if (! $this->authorizeAction('customer_data.delete', 'customer.delete')) {
            return;
        }

        if (! $this->selectedCustomer) {
            return;
        }

        try {
            DB::beginTransaction();

            $data = CustomerData::query()
                ->where('customer_id', $this->selectedCustomer->id)
                ->whereKey($dataId)
                ->first();

            if (! $data) {
                DB::rollBack();
                $this->toast('error', 'Customer data not found');

                return;
            }

            $data->delete();
            DB::commit();

            $this->refreshSelectedCustomer();
            $this->toast('success', 'Customer data deleted successfully');
        } catch (\Throwable $exception) {
            DB::rollBack();
            $this->toast('error', 'Error deleting customer data: '.$exception->getMessage());
        }
    }

    /**
     * Helpers
     */
    private function validateCustomerForm(): void
    {
        $this->validate([
            'newCustomerName' => ['required', 'string', 'max:255'],
            'newCustomerEmail' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('customers', 'email')->ignore($this->editingCustomerId),
            ],
            'newCustomerPhone' => ['required', 'string', 'max:20'],
            'newCustomerCountryCode' => ['required', 'string', 'max:10'],
            'newCustomerAddress' => ['nullable', 'string', 'max:500'],
            'newCustomerImage' => [
                'nullable',
                function ($attribute, $value, $fail) {
                    $this->validateImageMedia($attribute, $value, $fail);
                },
            ],
            'newCustomerBalance' => ['nullable', 'numeric', 'min:0'],
            'newCustomerNote' => ['nullable', 'string', 'max:1000'],
            'newCustomerStatus' => ['required', Rule::in(['active', 'blocked'])],
            'newCustomerJsonData' => ['nullable', 'string'],
        ]);
    }

    private function validateCustomerDataForm(): void
    {
        $this->validate([
            'dataServiceTypeId' => ['nullable', 'exists:service_types,id'],
            'dataName' => ['required', 'string', 'max:255'],
            'dataValue' => ['nullable', 'string'],
            'dataImage' => [
                'nullable',
                function ($attribute, $value, $fail) {
                    $this->validateImageMedia($attribute, $value, $fail);
                },
            ],
            'dataDocument' => [
                'nullable',
                function ($attribute, $value, $fail) {
                    $this->validateDocumentMedia($attribute, $value, $fail);
                },
            ],
            'dataNote' => ['nullable', 'string', 'max:1000'],
            'dataJsonData' => ['nullable', 'string'],
        ]);
    }

    private function validateImageMedia(string $attribute, mixed $value, \Closure $fail): void
    {
        if (blank($value)) {
            return;
        }

        if (is_numeric($value)) {
            $file = File::find((int) $value);

            if (! $file || $file->type !== 'image') {
                $fail('The selected file must be an image.');
            }

            return;
        }

        if (is_string($value)) {
            $path = parse_url($value, PHP_URL_PATH) ?: $value;
            $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg', 'ico', 'tiff'];

            if ($extension !== '' && ! in_array($extension, $imageExtensions, true)) {
                $fail('The selected file must be an image.');
            }

            return;
        }

        $fail('The selected file must be an image.');
    }

    private function validateDocumentMedia(string $attribute, mixed $value, \Closure $fail): void
    {
        if (blank($value)) {
            return;
        }

        if (is_numeric($value) && ! File::whereKey((int) $value)->exists()) {
            $fail('The selected document is invalid.');
        }
    }

    private function decodeJsonField(?string $jsonValue, string $field): ?array
    {
        if (blank($jsonValue)) {
            return null;
        }

        $decoded = json_decode($jsonValue, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->addError($field, 'The JSON field contains invalid JSON.');

            return null;
        }

        if (! is_array($decoded)) {
            $this->addError($field, 'The JSON field must contain an object or array.');

            return null;
        }

        return $decoded;
    }

    private function refreshSelectedCustomer(): void
    {
        if (! $this->selectedCustomer) {
            return;
        }

        $this->selectedCustomer = Customer::with(['customerData.serviceType'])
            ->find($this->selectedCustomer->id);

        $this->customerDataItems = $this->selectedCustomer?->customerData ?? collect();
    }

    private function resetCustomerForm(): void
    {
        $this->newCustomerName = '';
        $this->newCustomerEmail = '';
        $this->newCustomerPhone = '';
        $this->newCustomerCountryCode = '+88';
        $this->newCustomerAddress = '';
        $this->newCustomerImage = null;
        $this->newCustomerBalance = 0;
        $this->newCustomerNote = '';
        $this->newCustomerStatus = 'active';
        $this->newCustomerJsonData = '';
    }

    private function resetDataForm(): void
    {
        $this->dataServiceTypeId = '';
        $this->dataName = '';
        $this->dataValue = '';
        $this->dataImage = null;
        $this->dataDocument = null;
        $this->dataNote = '';
        $this->dataJsonData = '';
    }

    private function authorizeAction(string $permission, ?string $fallbackPermission = null): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        $allowed = $user->can($permission)
            || ($fallbackPermission && $user->can($fallbackPermission))
            || (method_exists($user, 'hasRole') && $user->hasRole('superadmin'));

        if (! $allowed) {
            $this->toast('error', 'You are not authorized to perform this action.');
        }

        return $allowed;
    }

    private function toast(string $type, string $message): void
    {
        $this->dispatch('toast', [
            'type' => $type,
            'message' => $message,
        ]);
    }
}
