<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

abstract class SimpleResourceController extends Controller
{
    protected string $model;
    protected string $route;
    protected string $title;
    protected array $fields = [];

    public function index()
    {
        $items = $this->model::latest()->paginate(12)->withQueryString();

        return view('admin.master-data.index', [
            'items' => $items,
            'route' => $this->route,
            'title' => $this->title,
            'fields' => $this->fields,
        ]);
    }

    public function create()
    {
        return view('admin.master-data.form', [
            'item' => null,
            'route' => $this->route,
            'title' => $this->title,
            'fields' => $this->fields,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $this->model::create($data);

        return redirect()->route("admin.{$this->route}.index")->with('success', "{$this->title} created.");
    }

    public function edit(int $id)
    {
        return view('admin.master-data.form', [
            'item' => $this->find($id),
            'route' => $this->route,
            'title' => $this->title,
            'fields' => $this->fields,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $item = $this->find($id);
        $item->update($request->validate($this->rules($item)));

        return redirect()->route("admin.{$this->route}.index")->with('success', "{$this->title} updated.");
    }

    public function destroy(int $id)
    {
        $this->find($id)->delete();

        return back()->with('success', "{$this->title} deleted.");
    }

    protected function find(int $id): Model
    {
        return $this->model::findOrFail($id);
    }

    protected function rules(?Model $item = null): array
    {
        $rules = [];

        foreach ($this->fields as $name => $field) {
            $rules[$name] = $field['rules'];
        }

        return $rules;
    }
}
