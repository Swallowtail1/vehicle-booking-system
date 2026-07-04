<?php

namespace App\Http\Controllers\Approver;

use App\Http\Controllers\Controller;
use App\Models\AppLog;
use App\Models\BookingApproval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprovalController extends Controller
{
    public function index()
    {
        $approvals = BookingApproval::with(['booking.vehicle', 'booking.driver'])
            ->where('approver_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('approver.approvals.index', compact('approvals'));
    }

    public function show(BookingApproval $approval)
    {
        if ($approval->approver_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke approval ini.');
        }

        $approval->load(['booking.vehicle', 'booking.driver', 'booking.creator', 'booking.approvals.approver']);

        return view('approver.approvals.show', compact('approval'));
    }

    public function approve(Request $request, BookingApproval $approval)
    {
        if ($approval->approver_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke approval ini.');
        }

        if ($approval->status !== 'pending') {
            return redirect()
                ->route('approver.approvals.show', $approval)
                ->with('error', 'Approval ini sudah diproses.');
        }

        $booking = $approval->booking;

        if ($booking->status === 'approved' || $booking->status === 'rejected') {
            return redirect()
                ->route('approver.approvals.show', $approval)
                ->with('error', 'Booking ini sudah selesai diproses.');
        }

        if ($approval->approval_level !== $booking->current_approval_level) {
            return redirect()
                ->route('approver.approvals.show', $approval)
                ->with('error', 'Approval belum bisa dilakukan karena masih menunggu level sebelumnya.');
        }

        DB::transaction(function () use ($approval, $booking) {
            $approval->update([
                'status' => 'approved',
                'approved_at' => now(),
            ]);

            if ($approval->approval_level === 1) {
                $booking->update([
                    'status' => 'pending_level_2',
                    'current_approval_level' => 2,
                ]);

                AppLog::create([
                    'user_id' => auth()->id(),
                    'action' => 'approve_level_1',
                    'description' => auth()->user()->name . ' menyetujui booking ' . $booking->booking_code . ' pada approval level 1.',
                ]);
            }

            if ($approval->approval_level === 2) {
                $booking->update([
                    'status' => 'approved',
                    'current_approval_level' => 2,
                ]);

                $booking->vehicle->update([
                    'status' => 'digunakan',
                ]);

                $booking->driver->update([
                    'status' => 'bertugas',
                ]);

                AppLog::create([
                    'user_id' => auth()->id(),
                    'action' => 'approve_level_2',
                    'description' => auth()->user()->name . ' menyetujui booking ' . $booking->booking_code . ' pada approval level 2. Booking telah disetujui.',
                ]);
            }
        });

        return redirect()
            ->route('approver.approvals.index')
            ->with('success', 'Booking berhasil disetujui.');
    }

    public function reject(Request $request, BookingApproval $approval)
    {
        if ($approval->approver_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke approval ini.');
        }

        $validated = $request->validate([
            'notes' => 'required|string|max:500',
        ]);

        if ($approval->status !== 'pending') {
            return redirect()
                ->route('approver.approvals.show', $approval)
                ->with('error', 'Approval ini sudah diproses.');
        }

        $booking = $approval->booking;

        if ($booking->status === 'approved' || $booking->status === 'rejected') {
            return redirect()
                ->route('approver.approvals.show', $approval)
                ->with('error', 'Booking ini sudah selesai diproses.');
        }

        if ($approval->approval_level !== $booking->current_approval_level) {
            return redirect()
                ->route('approver.approvals.show', $approval)
                ->with('error', 'Approval belum bisa dilakukan karena masih menunggu level sebelumnya.');
        }

        DB::transaction(function () use ($approval, $booking, $validated) {
            $approval->update([
                'status' => 'rejected',
                'notes' => $validated['notes'],
                'approved_at' => now(),
            ]);

            $booking->update([
                'status' => 'rejected',
            ]);

            AppLog::create([
                'user_id' => auth()->id(),
                'action' => 'reject_booking',
                'description' => auth()->user()->name . ' menolak booking ' . $booking->booking_code . ' pada approval level ' . $approval->approval_level . '.',
            ]);
        });

        return redirect()
            ->route('approver.approvals.index')
            ->with('success', 'Booking berhasil ditolak.');
    }
}