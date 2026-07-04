<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Approval Pemesanan
            </h2>

            <a href="{{ route('approver.approvals.index') }}"
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-red-100 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-4">Informasi Booking</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Kode Booking</p>
                        <p class="font-semibold">{{ $approval->booking->booking_code }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Status Booking</p>
                        <p class="font-semibold">{{ str_replace('_', ' ', strtoupper($approval->booking->status)) }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Level Approval Anda</p>
                        <p class="font-semibold">Level {{ $approval->approval_level }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Status Approval Anda</p>
                        <p class="font-semibold">{{ ucfirst($approval->status) }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Kendaraan</p>
                        <p class="font-semibold">
                            {{ $approval->booking->vehicle->code ?? '-' }} -
                            {{ $approval->booking->vehicle->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Driver</p>
                        <p class="font-semibold">
                            {{ $approval->booking->driver->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Nama Pemakai</p>
                        <p class="font-semibold">{{ $approval->booking->requested_by }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Tujuan</p>
                        <p class="font-semibold">{{ $approval->booking->destination }}</p>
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
                            {{ \Carbon\Carbon::parse($approval->booking->usage_date_start)->format('d M Y H:i') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Tanggal Selesai</p>
                        <p class="font-semibold">
                            {{ \Carbon\Carbon::parse($approval->booking->usage_date_end)->format('d M Y H:i') }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-gray-500">Keperluan</p>
                        <p class="font-semibold">{{ $approval->booking->purpose }}</p>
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
                            @foreach($approval->booking->approvals->sortBy('approval_level') as $item)
                                <tr>
                                    <td class="px-4 py-3">Level {{ $item->approval_level }}</td>
                                    <td class="px-4 py-3">{{ $item->approver->name ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ ucfirst($item->status) }}</td>
                                    <td class="px-4 py-3">{{ $item->notes ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        {{ $item->approved_at ? \Carbon\Carbon::parse($item->approved_at)->format('d M Y H:i') : '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if(
                    $approval->status === 'pending' &&
                    $approval->booking->status !== 'approved' &&
                    $approval->booking->status !== 'rejected' &&
                    $approval->approval_level === $approval->booking->current_approval_level
                )
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-4">Aksi Approval</h3>

                    <div class="flex flex-col md:flex-row gap-4">
                        <form action="{{ route('approver.approvals.approve', $approval) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menyetujui pemesanan ini?')">
                            @csrf

                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                Approve
                            </button>
                        </form>

                        <form action="{{ route('approver.approvals.reject', $approval) }}" method="POST" class="flex-1"
                            onsubmit="return confirm('Yakin ingin menolak pemesanan ini?')">
                            @csrf

                            <div class="flex flex-col md:flex-row gap-2">
                                <input type="text" name="notes" class="block w-full rounded-md border-gray-300 shadow-sm"
                                    placeholder="Catatan penolakan" required>

                                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                    Reject
                                </button>
                            </div>

                            @error('notes')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </form>
                    </div>
                </div>
            @else
                <div class="bg-gray-50 p-6 rounded-lg border text-sm text-gray-600">
                    Approval ini belum dapat diproses atau sudah selesai diproses.
                </div>
            @endif

        </div>
    </div>
</x-app-layout>