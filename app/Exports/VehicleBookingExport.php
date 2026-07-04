<?php

namespace App\Exports;

use App\Models\VehicleBooking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class VehicleBookingExport implements FromCollection, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;
    protected $status;

    public function __construct($startDate = null, $endDate = null, $status = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
    }

    public function collection()
    {
        return VehicleBooking::with(['vehicle', 'driver', 'creator', 'approvals.approver'])
            ->when($this->startDate, function ($query) {
                $query->whereDate('usage_date_start', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('usage_date_end', '<=', $this->endDate);
            })
            ->when($this->status, function ($query) {
                $query->where('status', $this->status);
            })
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return [
            'Kode Booking',
            'Kendaraan',
            'Nomor Polisi',
            'Driver',
            'Pemakai',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Tujuan',
            'Keperluan',
            'Penggunaan BBM',
            'Status',
            'Approver Level 1',
            'Status Level 1',
            'Approver Level 2',
            'Status Level 2',
            'Dibuat Oleh',
            'Tanggal Dibuat',
        ];
    }

    public function map($booking): array
    {
        $level1 = $booking->approvals->firstWhere('approval_level', 1);
        $level2 = $booking->approvals->firstWhere('approval_level', 2);

        return [
            $booking->booking_code,
            $booking->vehicle->name ?? '-',
            $booking->vehicle->plate_number ?? '-',
            $booking->driver->name ?? '-',
            $booking->requested_by,
            $booking->usage_date_start,
            $booking->usage_date_end,
            $booking->destination,
            $booking->purpose,
            $booking->fuel_used ? $booking->fuel_used . ' liter' : '-',
            str_replace('_', ' ', strtoupper($booking->status)),
            $level1->approver->name ?? '-',
            strtoupper($level1->status ?? '-'),
            $level2->approver->name ?? '-',
            strtoupper($level2->status ?? '-'),
            $booking->creator->name ?? '-',
            $booking->created_at,
        ];
    }
}