<?php

use App\Http\Controllers\Admin\FileUploadController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', \App\Livewire\Admin\Dashboard\Dashboard::class)->name('dashboard');

Route::get('/users', \App\Livewire\Admin\Users\Users::class)->name('users');
Route::get('/customers', \App\Livewire\Admin\Customers\Customers::class)->name('customers');
Route::get('/devices', \App\Livewire\Admin\Devices\Devices::class)->name('devices');

Route::get('/permissions/roles', \App\Livewire\Admin\Permissions\RoleList::class)->name('roles.list');
Route::get('/permissions/role/create', \App\Livewire\Admin\Permissions\RoleCreate::class)->name('roles.create');
Route::get('/permissions/role/edit/{id}', \App\Livewire\Admin\Permissions\RoleEdit::class)->name('roles.edit');

Route::get('/categories', \App\Livewire\Admin\Categories\Categories::class)->name('categories');
Route::get('/service-types', \App\Livewire\Admin\ServiceTypes\ServiceTypes::class)->name('service-types');
Route::get('/services', \App\Livewire\Admin\Services\Services::class)->name('services');
Route::get('/transactions', \App\Livewire\Admin\Transactions\Transactions::class)->name('transactions');
Route::get('/sim-cards', \App\Livewire\Admin\SimCards\SimCards::class)->name('sim-cards');
Route::get('/sim-cards/{id}', \App\Livewire\Admin\SimCards\SimCardDetails::class)->name('sim-cards.details');
Route::get('/sms', \App\Livewire\Admin\Sms\Sms::class)->name('sms');

Route::get('/uploads', \App\Livewire\Admin\File\Uploads::class)->name('uploads');
Route::post('/upload', [FileUploadController::class, 'storeAdmin'])->name('upload');
Route::delete('/upload/revert', [FileUploadController::class, 'revertAdmin'])->name('upload.revert');


//pos
 Route::get('/pos', \App\Livewire\Admin\Pos\Pos::class)->name('pos');