<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Color;
use Illuminate\Http\Request;

class ColorController extends Controller
{
    public function index()
    {
        $colors = Color::withCount('products')->orderBy('name')->paginate(10);
        return view('admin.colors.index', compact('colors'));
    }

    public function create()
    {
        return view('admin.colors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        Color::create($validated);

        return redirect()->route('admin.colors.index')
                        ->with('success', 'Color created successfully.');
    }

    public function edit(Color $color)
    {
        return view('admin.colors.edit', compact('color'));
    }

    public function update(Request $request, Color $color)
    {
        $validated = $request->validate($this->rules($color));

        $color->update($validated);

        return redirect()->route('admin.colors.index')
                        ->with('success', 'Color updated successfully.');
    }

    public function destroy(Color $color)
    {
        // Products using this color keep working; their color is cleared (nullOnDelete).
        $color->delete();

        return redirect()->route('admin.colors.index')
                        ->with('success', 'Color deleted successfully.');
    }

    private function rules(?Color $color = null): array
    {
        return [
            'name' => 'required|max:100|unique:colors,name' . ($color ? ',' . $color->id : ''),
            'hex_code' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'is_active' => 'required|boolean',
        ];
    }
}
