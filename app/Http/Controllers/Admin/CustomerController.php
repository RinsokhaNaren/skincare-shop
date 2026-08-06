<?php

namespace App\Http\Controllers\Admin;

use App\Models\Customer;

class CustomerController extends SimpleResourceController
{
    protected string $model = Customer::class;
    protected string $route = 'customers';
    protected string $title = 'Customer';
    protected array $fields = [
        'name' => ['label' => 'Name', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
        'phone' => ['label' => 'Phone', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:50']],
        'email' => ['label' => 'Email', 'type' => 'email', 'rules' => ['nullable', 'email', 'max:255']],
        'address' => ['label' => 'Address', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
    ];
}
