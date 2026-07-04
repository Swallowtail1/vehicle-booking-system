<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Laporan Pemesanan Kendaraan
            </h2>

            <a href="{{ route('admin.reports.export', request()->query()) }}"
                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                Export Excel
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white p-6 rounded-lg shadow">
                <form action="{{ route('admin.reports.index') }}" method="GET">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Tanggal Mulai
                            </label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Tanggal Selesai
                            </label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Status
                            </label>
                            <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Semua Status</option>
                                <option value="pending_level_1" @selected(request('status') === 'pending_level_1')>
                                    Pending Level 1
                                </option>
                                <option value="pending_level_2" @selected(request('status') === 'pending_level_2')>
                                    Pending Level 2
                                </option>
                                <option value="approved" @selected(request('status') === 'approved')>
                                    Approved
                                </option>
                                <option value="rejected" @selected(request('status') === 'rejected')>
                                    Rejected
                                </option>
                                <option value="completed" @selected(request('status') === 'completed')>
                                    Completed
                                </option>
                            </select>
                        </div>

                        <div class="flex items-end gap-2">
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Filter
                            </button>

                            <a href="{{ route('admin.reports.index') }}"
                                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left">Kode</th>
                                <th class="px-4 py-3 text-left">Kendaraan</th>
                                <th class="px-4 py-3 text-left">Driver</th>
                                <th class="px-4 py-3 text-left">Pemakai</th>
                                <th class="px-4 py-3 text-left">Tanggal</th>
                                <th class="px-4 py-3 text-left">Tujuan</th>
                                <th class="px-4 py-3 text-left">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse($bookings as $booking)
                                <tr>
                                    <td class="px-4 py-3 font-medium">
                                        {{ $booking->booking_code }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $booking->vehicle->name ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $booking->driver->name ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $booking->requested_by }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ \Carbon\Carbon::parse($booking->usage_date_start)->format('d M Y H:i') }}
                                        <br>
                                        <span class="text-xs text-gray-500">
                                            s/d {{ \Carbon\Carbon::parse($booking->usage_date_end)->format('d M Y H:i') }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $booking->destination }}
                                    </td>

                                    <td class="px-4 py-3">
                                        @if($booking->status === 'pending_level_1')
                                            <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">
                                                Pending Level 1
                                            </span>
                                        @elseif($booking->status === 'pending_level_2')
                                            <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-700">
                                                Pending Level 2
                                            </span>
                                        @elseif($booking->status === 'approved')
                                            <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
                                                Approved
                                            </span>
                                        @elseif($booking->status === 'completed')
                                            <span class="px-2 py-1 text-xs rounded bg-gray-100 text-gray-700">
                                                Completed
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-700">
                                                Rejected
                                            </span>
                                        @endif

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                        Tidak ada data laporan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $bookings->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>