<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\AppLog;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::latest()->paginate(10);

        return view('admin.drivers.index', compact('drivers'));
    }

    public function create()
    {
        return view('admin.drivers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:30',
            'status' => 'required|in:tersedia,bertugas,tidak_aktif',
        ]);

        $driver = Driver::create($validated);

        AppLog::create([
            'user_id' => auth()->id(),
            'action' => 'create_driver',
            'description' => 'Menambahkan driver ' . $driver->name,
        ]);

        return redirect()
            ->route('admin.drivers.index')
            ->with('success', 'Data driver berhasil ditambahkan.');
    }

    public function show(Driver $driver)
    {
        return view('admin.drivers.show', compact('driver'));
    }

    public function edit(Driver $driver)
    {
        return view('admin.drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:30',
            'status' => 'required|in:tersedia,bertugas,tidak_aktif',
        ]);

        $driver->update($validated);

        AppLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_driver',
            'description' => 'Mengubah data driver ' . $driver->name,
        ]);

        return redirect()
            ->route('admin.drivers.index')
            ->with('success', 'Data driver berhasil diperbarui.');
    }

    public function destroy(Driver $driver)
    {
        $driverName = $driver->name;

        $driver->delete();

        AppLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete_driver',
            'description' => 'Menghapus driver ' . $driverName,
        ]);

        return redirect()
            ->route('admin.drivers.index')
            ->with('success', 'Data driver berhasil dihapus.');
    }
}