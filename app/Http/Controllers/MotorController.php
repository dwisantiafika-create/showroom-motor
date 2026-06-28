<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MotorController extends Controller
{
    public function index()
    {
        $motorcycles = Motorcycle::orderBy('brand')->orderBy('model')->get();
        return view('admin.motors.index', compact('motorcycles'));
    }

    public function create()
    {
        return view('admin.motors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand'        => 'required|string|max:100',
            'model'        => 'required|string|max:100',
            'category'     => 'required|string|max:100',
            'price'        => 'required|integer|min:0',
            'engine_cc'    => 'required|integer|min:0',
            'transmission' => 'required|string|max:100',
            'power'        => 'required|string|max:200',
            'description'  => 'nullable|string',
            'image'        => 'nullable|string|max:500',
            'is_featured'  => 'nullable|boolean',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');

        Motorcycle::create($validated);

        return redirect()->route('admin.motors')
            ->with('success', '🏍️ Motor ' . $request->brand . ' ' . $request->model . ' berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $motorcycle = Motorcycle::findOrFail($id);
        return view('admin.motors.edit', compact('motorcycle'));
    }

    public function update(Request $request, $id)
    {
        $motorcycle = Motorcycle::findOrFail($id);

        $validated = $request->validate([
            'brand'        => 'required|string|max:100',
            'model'        => 'required|string|max:100',
            'category'     => 'required|string|max:100',
            'price'        => 'required|integer|min:0',
            'engine_cc'    => 'required|integer|min:0',
            'transmission' => 'required|string|max:100',
            'power'        => 'required|string|max:200',
            'description'  => 'nullable|string',
            'image'        => 'nullable|string|max:500',
            'is_featured'  => 'nullable|boolean',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');

        $motorcycle->update($validated);

        return redirect()->route('admin.motors')
            ->with('success', '✅ Motor ' . $motorcycle->brand . ' ' . $motorcycle->model . ' berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $motorcycle = Motorcycle::findOrFail($id);
        $name = $motorcycle->brand . ' ' . $motorcycle->model;
        $motorcycle->delete();

        return redirect()->route('admin.motors')
            ->with('success', '🗑️ Motor "' . $name . '" berhasil dihapus dari katalog.');
    }
}
