<?php

namespace App\Http\Controllers\Admin;

use App\Exports\VehicleBookingExport;
use App\Http\Controllers\Controller;
use App\Models\AppLog;
use App\Models\VehicleBooking;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = VehicleBooking::with(['vehicle', 'driver', 'creator', 'approvals.approver']);

        if ($request->filled('start_date')) {
            $query->whereDate('usage_date_start', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('usage_date_end', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->paginate(10)->withQueryString();

        return view('admin.reports.index', compact('bookings'));
    }

    public function export(Request $request)
    {
        AppLog::create([
            'user_id' => auth()->id(),
            'action' => 'export_report',
            'description' => 'Melakukan export laporan pemesanan kendaraan.',
        ]);

        $fileName = 'laporan-pemesanan-kendaraan-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(
            new VehicleBookingExport(
                $request->start_date,
                $request->end_date,
                $request->status
            ),
            $fileName
        );
    }
}