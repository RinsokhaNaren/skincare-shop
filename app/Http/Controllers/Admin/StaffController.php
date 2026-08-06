<?php

namespace App\Http\Controllers\Admin;

use App\Models\Staff;

class StaffController extends SimpleResourceController
{
    protected string $model = Staff::class;
    protected string $route = 'staff';
    protected string $title = 'Staff';
    protected array $fields = [
        'name' => ['label' => 'Name', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
        'role' => ['label' => 'Role', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:120']],
        'phone' => ['label' => 'Phone', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:50']],
        'email' => ['label' => 'Email', 'type' => 'email', 'rules' => ['nullable', 'email', 'max:255']],
    ];
}
