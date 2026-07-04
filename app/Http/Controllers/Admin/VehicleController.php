<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\AppLog;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::latest()->paginate(10);

        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('admin.vehicles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:vehicles,code',
            'name' => 'required|string|max:100',
            'plate_number' => 'required|string|max:50|unique:vehicles,plate_number',
            'type' => 'required|in:angkutan_orang,angkutan_barang',
            'ownership' => 'required|in:perusahaan,sewa',
            'region' => 'required|string|max:100',
            'status' => 'required|in:tersedia,digunakan,service',
            'fuel_consumption' => 'nullable|integer|min:0',
            'service_schedule' => 'nullable|date',
        ]);

        $vehicle = Vehicle::create($validated);

        AppLog::create([
            'user_id' => auth()->id(),
            'action' => 'create_vehicle',
            'description' => 'Menambahkan kendaraan ' . $vehicle->code . ' - ' . $vehicle->name,
        ]);

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    public function show(Vehicle $vehicle)
    {
        return view('admin.vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        return view('admin.vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:vehicles,code,' . $vehicle->id,
            'name' => 'required|string|max:100',
            'plate_number' => 'required|string|max:50|unique:vehicles,plate_number,' . $vehicle->id,
            'type' => 'required|in:angkutan_orang,angkutan_barang',
            'ownership' => 'required|in:perusahaan,sewa',
            'region' => 'required|string|max:100',
            'status' => 'required|in:tersedia,digunakan,service',
            'fuel_consumption' => 'nullable|integer|min:0',
            'service_schedule' => 'nullable|date',
        ]);

        $vehicle->update($validated);

        AppLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_vehicle',
            'description' => 'Mengubah data kendaraan ' . $vehicle->code . ' - ' . $vehicle->name,
        ]);

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicleName = $vehicle->code . ' - ' . $vehicle->name;

        $vehicle->delete();

        AppLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete_vehicle',
            'description' => 'Menghapus kendaraan ' . $vehicleName,
        ]);

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Data kendaraan berhasil dihapus.');
    }
}