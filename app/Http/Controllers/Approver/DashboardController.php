<?php

namespace App\Http\Controllers\Approver;

use App\Http\Controllers\Controller;
use App\Models\BookingApproval;

class DashboardController extends Controller
{
    public function index()
    {
        $pendingApprovals = BookingApproval::where('approver_id', auth()->id())
            ->where('status', 'pending')
            ->count();

        $approvedCount = BookingApproval::where('approver_id', auth()->id())
            ->where('status', 'approved')
            ->count();

        $rejectedCount = BookingApproval::where('approver_id', auth()->id())
            ->where('status', 'rejected')
            ->count();

        return view('approver.dashboard', compact(
            'pendingApprovals',
            'approvedCount',
            'rejectedCount'
        ));
    }
}