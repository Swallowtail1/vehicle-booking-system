<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppLog;
use App\Models\BookingApproval;
use App\Models\Driver;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = VehicleBooking::with(['vehicle', 'driver', 'creator', 'approvals.approver'])
            ->latest()
            ->paginate(10);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $vehicles = Vehicle::where('status', 'tersedia')->orderBy('name')->get();
        $drivers = Driver::where('status', 'tersedia')->orderBy('name')->get();
        $approvers = User::where('role', 'approver')->orderBy('name')->get();

        return view('admin.bookings.create', compact('vehicles', 'drivers', 'approvers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'requested_by' => 'required|string|max:100',
            'usage_date_start' => 'required|date',
            'usage_date_end' => 'required|date|after_or_equal:usage_date_start',
            'destination' => 'required|string|max:150',
            'purpose' => 'required|string',
            'fuel_used' => 'nullable|numeric|min:0',
            'approver_level_1' => 'required|exists:users,id',
            'approver_level_2' => 'required|exists:users,id|different:approver_level_1',
        ]);

        $vehicleConflict = VehicleBooking::where('vehicle_id', $validated['vehicle_id'])
            ->whereIn('status', ['pending_level_1', 'pending_level_2', 'approved'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('usage_date_start', [
                    $validated['usage_date_start'],
                    $validated['usage_date_end']
                ])
                    ->orWhereBetween('usage_date_end', [
                        $validated['usage_date_start'],
                        $validated['usage_date_end']
                    ])
                    ->orWhere(function ($query) use ($validated) {
                        $query->where('usage_date_start', '<=', $validated['usage_date_start'])
                            ->where('usage_date_end', '>=', $validated['usage_date_end']);
                    });
            })
            ->exists();

        if ($vehicleConflict) {
            return back()
                ->withInput()
                ->with('error', 'Kendaraan sudah digunakan pada rentang waktu tersebut.');
        }

        $driverConflict = VehicleBooking::where('driver_id', $validated['driver_id'])
            ->whereIn('status', ['pending_level_1', 'pending_level_2', 'approved'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('usage_date_start', [
                    $validated['usage_date_start'],
                    $validated['usage_date_end']
                ])
                    ->orWhereBetween('usage_date_end', [
                        $validated['usage_date_start'],
                        $validated['usage_date_end']
                    ])
                    ->orWhere(function ($query) use ($validated) {
                        $query->where('usage_date_start', '<=', $validated['usage_date_start'])
                            ->where('usage_date_end', '>=', $validated['usage_date_end']);
                    });
            })
            ->exists();

        if ($driverConflict) {
            return back()
                ->withInput()
                ->with('error', 'Driver sudah memiliki jadwal pada rentang waktu tersebut.');
        }

        DB::transaction(function () use ($validated) {
            $booking = VehicleBooking::create([
                'booking_code' => $this->generateBookingCode(),
                'vehicle_id' => $validated['vehicle_id'],
                'driver_id' => $validated['driver_id'],
                'requested_by' => $validated['requested_by'],
                'usage_date_start' => $validated['usage_date_start'],
                'usage_date_end' => $validated['usage_date_end'],
                'destination' => $validated['destination'],
                'purpose' => $validated['purpose'],
                'fuel_used' => $validated['fuel_used'] ?? 0,
                'status' => 'pending_level_1',
                'current_approval_level' => 1,
                'created_by' => auth()->id(),
            ]);

            BookingApproval::create([
                'booking_id' => $booking->id,
                'approver_id' => $validated['approver_level_1'],
                'approval_level' => 1,
                'status' => 'pending',
            ]);

            BookingApproval::create([
                'booking_id' => $booking->id,
                'approver_id' => $validated['approver_level_2'],
                'approval_level' => 2,
                'status' => 'pending',
            ]);

            AppLog::create([
                'user_id' => auth()->id(),
                'action' => 'create_booking',
                'description' => 'Membuat pemesanan kendaraan dengan kode ' . $booking->booking_code,
            ]);
        });

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Pemesanan kendaraan berhasil dibuat dan menunggu approval level 1.');
    }

    public function show(VehicleBooking $booking)
    {
        $booking->load(['vehicle', 'driver', 'creator', 'approvals.approver']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function edit(VehicleBooking $booking)
    {
        if (!in_array($booking->status, ['pending_level_1', 'pending_level_2'])) {
            return redirect()
                ->route('admin.bookings.index')
                ->with('error', 'Booking yang sudah final tidak dapat diedit.');
        }

        $vehicles = Vehicle::orderBy('name')->get();
        $drivers = Driver::orderBy('name')->get();
        $approvers = User::where('role', 'approver')->orderBy('name')->get();

        $booking->load('approvals');

        return view('admin.bookings.edit', compact('booking', 'vehicles', 'drivers', 'approvers'));
    }

    public function update(Request $request, VehicleBooking $booking)
    {
        if (!in_array($booking->status, ['pending_level_1', 'pending_level_2'])) {
            return redirect()
                ->route('admin.bookings.index')
                ->with('error', 'Booking yang sudah final tidak dapat diedit.');
        }

        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'requested_by' => 'required|string|max:100',
            'usage_date_start' => 'required|date',
            'usage_date_end' => 'required|date|after_or_equal:usage_date_start',
            'destination' => 'required|string|max:150',
            'purpose' => 'required|string',
            'fuel_used' => 'nullable|numeric|min:0'
        ]);

        $booking->update($validated);

        AppLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_booking',
            'description' => 'Mengubah data pemesanan kendaraan ' . $booking->booking_code,
        ]);

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Data pemesanan berhasil diperbarui.');
    }

    public function destroy(VehicleBooking $booking)
    {
        $bookingCode = $booking->booking_code;

        $booking->delete();

        AppLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete_booking',
            'description' => 'Menghapus pemesanan kendaraan ' . $bookingCode,
        ]);

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Data pemesanan berhasil dihapus.');
    }

    private function generateBookingCode()
    {
        $lastBooking = VehicleBooking::latest('id')->first();
        $nextNumber = $lastBooking ? $lastBooking->id + 1 : 1;

        return 'BOOK-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function complete(VehicleBooking $booking)
    {
        if ($booking->status !== 'approved') {
            return redirect()
                ->route('admin.bookings.index')
                ->with('error', 'Hanya booking yang sudah approved yang dapat diselesaikan.');
        }

        DB::transaction(function () use ($booking) {
            $booking->update([
                'status' => 'completed',
            ]);

            $booking->vehicle->update([
                'status' => 'tersedia',
            ]);

            $booking->driver->update([
                'status' => 'tersedia',
            ]);

            AppLog::create([
                'user_id' => auth()->id(),
                'action' => 'complete_booking',
                'description' => 'Penggunaan kendaraan untuk booking ' . $booking->booking_code . ' telah selesai.',
            ]);
        });

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Penggunaan kendaraan telah selesai. Kendaraan dan driver kembali tersedia.');
    }
}