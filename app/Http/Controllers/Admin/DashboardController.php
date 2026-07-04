<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VehicleBooking;
use App\Models\Vehicle;
use App\Models\Driver;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBookings = VehicleBooking::count();
        $totalVehicles = Vehicle::count();
        $totalDrivers = Driver::count();
        $totalCompleted = VehicleBooking::where('status', 'completed')->count();

        $totalPending = VehicleBooking::whereIn('status', [
            'pending_level_1',
            'pending_level_2',
        ])->count();

        $totalApproved = VehicleBooking::where('status', 'approved')->count();
        $totalRejected = VehicleBooking::where('status', 'rejected')->count();

        $monthlyBookings = VehicleBooking::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('created_at', now()->year)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy(DB::raw('MONTH(created_at)'))
            ->get();

        $monthlyLabels = [];
        $monthlyData = [];

        $monthNames = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        foreach ($monthlyBookings as $item) {
            $monthlyLabels[] = $monthNames[$item->month];
            $monthlyData[] = $item->total;
        }

        if (empty($monthlyLabels)) {
            $monthlyLabels = ['Belum Ada Data'];
            $monthlyData = [0];
        }


        $topVehicles = VehicleBooking::select(
            'vehicle_id',
            DB::raw('COUNT(*) as total')
        )
            ->with('vehicle')
            ->groupBy('vehicle_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $vehicleLabels = [];
        $vehicleData = [];

        if (empty($vehicleLabels)) {
            $vehicleLabels = ['Belum Ada Data'];
            $vehicleData = [0];
        }

        foreach ($topVehicles as $item) {
            $vehicleLabels[] = $item->vehicle->name ?? 'Tidak diketahui';
            $vehicleData[] = $item->total;
        }

        $statusLabels = ['Pending', 'Approved', 'Rejected', 'Completed'];
        $statusData = [
            $totalPending,
            $totalApproved,
            $totalRejected,
            $totalCompleted,
        ];

        $recentBookings = VehicleBooking::with(['vehicle', 'driver'])
            ->latest()
            ->limit(5)
            ->get();

        $monthlyFuelUsage = VehicleBooking::select(
            DB::raw('MONTH(usage_date_start) as month'),
            DB::raw('SUM(fuel_used) as total')
        )
            ->whereYear('usage_date_start', now()->year)
            ->where('status', 'approved')
            ->groupBy(DB::raw('MONTH(usage_date_start)'))
            ->orderBy(DB::raw('MONTH(usage_date_start)'))
            ->get();

        $fuelLabels = [];
        $fuelData = [];

        foreach ($monthlyFuelUsage as $item) {
            $fuelLabels[] = $monthNames[$item->month];
            $fuelData[] = $item->total;
        }

        if (empty($fuelLabels)) {
            $fuelLabels = ['Belum Ada Data'];
            $fuelData = [0];
        }

        return view('admin.dashboard', compact(
            'totalBookings',
            'totalVehicles',
            'totalDrivers',
            'totalPending',
            'totalApproved',
            'totalRejected',
            'totalCompleted',
            'monthlyLabels',
            'monthlyData',
            'vehicleLabels',
            'vehicleData',
            'statusLabels',
            'statusData',
            'recentBookings',
            'fuelLabels',
            'fuelData'
        ));
    }
}