<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Pemesanan Kendaraan
            </h2>

            <a href="{{ route('admin.bookings.index') }}"
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-4">Informasi Booking</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Kode Booking</p>
                        <p class="font-semibold">{{ $booking->booking_code }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Status</p>
                        <p class="font-semibold">{{ str_replace('_', ' ', strtoupper($booking->status)) }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Kendaraan</p>
                        <p class="font-semibold">
                            {{ $booking->vehicle->code ?? '-' }} - {{ $booking->vehicle->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Driver</p>
                        <p class="font-semibold">{{ $booking->driver->name ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Nama Pemakai</p>
                        <p class="font-semibold">{{ $booking->requested_by }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Tujuan</p>
                        <p class="font-semibold">{{ $booking->destination }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Penggunaan BBM</p>
                        <p class="font-semibold">
                            {{ $booking->fuel_used ? $booking->fuel_used . ' liter' : '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Tanggal Mulai</p>
                        <p class="font-semibold">
                            {{ \Carbon\Carbon::parse($booking->usage_date_start)->format('d M Y H:i') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Tanggal Selesai</p>
                        <p class="font-semibold">
                            {{ \Carbon\Carbon::parse($booking->usage_date_end)->format('d M Y H:i') }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-gray-500">Keperluan</p>
                        <p class="font-semibold">{{ $booking->purpose }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-4">Riwayat Approval</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left">Level</th>
                                <th class="px-4 py-3 text-left">Approver</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-left">Catatan</th>
                                <th class="px-4 py-3 text-left">Tanggal Approval</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">
                            @foreach($booking->approvals->sortBy('approval_level') as $approval)
                                <tr>
                                    <td class="px-4 py-3">Level {{ $approval->approval_level }}</td>
                                    <td class="px-4 py-3">{{ $approval->approver->name ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ ucfirst($approval->status) }}</td>
                                    <td class="px-4 py-3">{{ $approval->notes ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        {{ $approval->approved_at ? \Carbon\Carbon::parse($approval->approved_at)->format('d M Y H:i') : '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>