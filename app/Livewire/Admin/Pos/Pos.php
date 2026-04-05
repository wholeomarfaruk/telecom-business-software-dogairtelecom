<?php

namespace App\Livewire\Admin\Pos;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class Pos extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $categoryId = null;
    public ?int $serviceTypeId = null;
    public ?int $serviceId = null;

    public ?int $senderCustomerId = null;
    public ?int $receiverCustomerId = null;

    public string $senderPhone = '';
    public string $senderAccountNumber = '';
    public string $senderNotifyPhone = '';

    public string $receiverPhone = '';
    public string $receiverAccountNumber = '';
    public string $receiverNotifyPhone = '';

    public string $amount = '';
    public string $feeAmount = '';
    public string $collectableAmount = '';
    public string $note = '';

    public string $selectedServiceName = '';
    public string $selectedCategoryName = '';
    public string $selectedTypeName = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'categoryId' => ['except' => null],
        'serviceTypeId' => ['except' => null],
        'serviceId' => ['except' => null],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryId(): void
    {
        $this->serviceTypeId = null;
        $this->serviceId = null;
        $this->resetPage();
    }

    public function updatingServiceTypeId(): void
    {
        $this->serviceId = null;
        $this->resetPage();
    }

    public function updatedServiceId($value): void
    {
        if (! $value) {
            $this->selectedServiceName = '';
            return;
        }

        $service = Service::query()
            ->with(['category', 'serviceType'])
            ->find($value);

        if (! $service) {
            return;
        }

        $this->selectedServiceName = $service->name ?? '';
        $this->selectedCategoryName = $service->category?->name ?? '';
        $this->selectedTypeName = $service->serviceType?->name ?? '';

        // Optional default fee load from service config if you have fields
        if (isset($service->fee_rate) && $service->fee_rate !== null && $this->amount !== '') {
            $this->feeAmount = (string) $service->fee_rate;
            $this->recalculateCollectable();
        }
    }

    public function updatedAmount(): void
    {
        $this->recalculateCollectable();
    }

    public function updatedFeeAmount(): void
    {
        $this->recalculateCollectable();
    }

    protected function recalculateCollectable(): void
    {
        $amount = (float) ($this->amount ?: 0);
        $fee = (float) ($this->feeAmount ?: 0);

        $this->collectableAmount = number_format($amount + $fee, 2, '.', '');
    }

    public function submitTransaction(): void
    {
        $validated = $this->validate([
            'categoryId' => ['nullable', 'exists:categories,id'],
            'serviceTypeId' => ['nullable', 'exists:service_types,id'],
            'serviceId' => ['nullable', 'exists:services,id'],

            'senderCustomerId' => ['nullable', 'exists:customers,id'],
            'receiverCustomerId' => ['nullable', 'exists:customers,id'],

            'senderPhone' => ['nullable', 'string', 'max:50'],
            'senderAccountNumber' => ['nullable', 'string', 'max:100'],
            'senderNotifyPhone' => ['nullable', 'string', 'max:50'],

            'receiverPhone' => ['nullable', 'string', 'max:50'],
            'receiverAccountNumber' => ['nullable', 'string', 'max:100'],
            'receiverNotifyPhone' => ['nullable', 'string', 'max:50'],

            'amount' => ['required', 'numeric', 'min:0'],
            'feeAmount' => ['nullable', 'numeric', 'min:0'],
            'collectableAmount' => ['nullable', 'numeric', 'min:0'],
            'note' => ['nullable', 'string'],
        ]);

        $transaction = new Transaction();
        $transaction->transaction_id = 'POS-' . now()->format('ymdHis') . '-' . Str::upper(Str::random(4));

        $transaction->category_id = $validated['categoryId'] ?? null;
        $transaction->type_id = $validated['serviceTypeId'] ?? null;
        $transaction->service_id = $validated['serviceId'] ?? null;

        $transaction->sender_customer_id = $validated['senderCustomerId'] ?? null;
        $transaction->receiver_customer_id = $validated['receiverCustomerId'] ?? null;

        $transaction->sender_phone = $validated['senderPhone'] ?: null;
        $transaction->sender_account_number = $validated['senderAccountNumber'] ?: null;
        $transaction->sender_notify_phone = $validated['senderNotifyPhone'] ?: null;

        $transaction->receiver_phone = $validated['receiverPhone'] ?: null;
        $transaction->receiver_account_number = $validated['receiverAccountNumber'] ?: null;
        $transaction->receiver_notify_phone = $validated['receiverNotifyPhone'] ?: null;

        $transaction->amount = (float) $validated['amount'];
        $transaction->fee_amount = (float) ($validated['feeAmount'] ?? 0);
        $transaction->collectable_amount = (float) ($validated['collectableAmount'] ?? 0);

        $transaction->type = 'transfer';
        $transaction->status = 'pending';
        $transaction->payment_status = 'unpaid';
        $transaction->flow_status = 'requested';
        $transaction->platform = 'pos';
        $transaction->requested_at = now();
        $transaction->comment = $validated['note'] ?? null;
        $transaction->created_by = auth()->id();

        $transaction->save();

        session()->flash('success', 'Transaction created successfully.');

        $this->resetForm();
    }

    public function resetForm(): void
    {
        $this->reset([
            'categoryId',
            'serviceTypeId',
            'serviceId',
            'senderCustomerId',
            'receiverCustomerId',
            'senderPhone',
            'senderAccountNumber',
            'senderNotifyPhone',
            'receiverPhone',
            'receiverAccountNumber',
            'receiverNotifyPhone',
            'amount',
            'feeAmount',
            'collectableAmount',
            'note',
            'selectedServiceName',
            'selectedCategoryName',
            'selectedTypeName',
        ]);
    }

    public function getCategoriesProperty()
    {
        return Category::query()->orderBy('name')->get();
    }

    public function getServiceTypesProperty()
    {
        return ServiceType::query()
            ->when($this->categoryId, fn(Builder $query) => $query->where('categories.category_id', $this->categoryId))
            ->orderBy('name')
            ->get();
    }

    public function getServicesProperty()
    {
        return Service::query()
            ->when(
                $this->categoryId,
                fn(Builder $query) =>
                $query->where('category.id', $this->categoryId)

            )
            ->when($this->serviceTypeId, fn(Builder $query) => $query->where('serviceType.id', $this->serviceTypeId))
            ->orderBy('name')
            ->get();
    }

    public function getCustomersProperty()
    {
        return Customer::query()->orderBy('name')->limit(100)->get();
    }

    public function getStatsProperty(): array
    {
        return [
            'pending' => Transaction::query()->where('status', 'pending')->count(),
            'processing' => Transaction::query()->where('status', 'processing')->count(),
            'success' => Transaction::query()->where('status', 'success')->count(),
            'failed' => Transaction::query()->where('status', 'failed')->count(),
        ];
    }

    public function getQueueProperty()
    {
        return Transaction::query()
            ->with(['service', 'category', 'senderCustomer', 'receiverCustomer'])
            ->when($this->search, function (Builder $query) {
                $query->where(function (Builder $subQuery) {
                    $subQuery
                        ->where('transaction_id', 'like', '%' . $this->search . '%')
                        ->orWhere('sender_phone', 'like', '%' . $this->search . '%')
                        ->orWhere('receiver_phone', 'like', '%' . $this->search . '%')
                        ->orWhere('sender_account_number', 'like', '%' . $this->search . '%')
                        ->orWhere('receiver_account_number', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->categoryId, fn(Builder $query) => $query->where('category_id', $this->categoryId))
            ->when($this->serviceTypeId, fn(Builder $query) => $query->where('type_id', $this->serviceTypeId))
            ->when($this->serviceId, fn(Builder $query) => $query->where('service_id', $this->serviceId))
            ->latest()
            ->paginate(12);
    }

    public function statusBadgeClass(?string $status): string
    {
        return match ($status) {
            'success' => 'bg-green-100 text-green-800',
            'processing' => 'bg-blue-100 text-blue-800',
            'failed' => 'bg-red-100 text-red-800',
            'pending' => 'bg-yellow-100 text-yellow-800',
            default => 'bg-gray-100 text-gray-700',
        };
    }

    public function render()
    {
        return view('livewire.admin.pos.pos', [
            'categories' => $this->categories,
            'serviceTypes' => $this->serviceTypes,
            'services' => $this->services,
            'customers' => $this->customers,
            'stats' => $this->stats,
            'queue' => $this->queue,
        ])->layout('layouts.admin.admin');
    }
}
