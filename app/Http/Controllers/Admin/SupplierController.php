<?php

namespace App\Http\Controllers\Admin;

use App\Models\Supplier;

class SupplierController extends SimpleResourceController
{
    protected string $model = Supplier::class;
    protected string $route = 'suppliers';
    protected string $title = 'Supplier';
    protected array $fields = [
        'name' => ['label' => 'Name', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
        'contact' => ['label' => 'Contact Person', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255']],
        'phone' => ['label' => 'Phone', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:50']],
        'email' => ['label' => 'Email', 'type' => 'email', 'rules' => ['nullable', 'email', 'max:255']],
        'address' => ['label' => 'Address', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
    ];
}
