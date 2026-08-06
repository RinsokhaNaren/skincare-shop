<?php

namespace App\Http\Controllers\Admin;

use App\Models\Warehouse;

class WarehouseController extends SimpleResourceController
{
    protected string $model = Warehouse::class;
    protected string $route = 'warehouses';
    protected string $title = 'Warehouse';
    protected array $fields = [
        'name' => ['label' => 'Name', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
        'location' => ['label' => 'Location', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255']],
    ];
}
