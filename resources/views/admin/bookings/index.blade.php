<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Data Pemesanan Kendaraan
            </h2>

            <a href="{{ route('admin.bookings.create') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Tambah Booking
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left">Kode</th>
                                <th class="px-4 py-3 text-left">Kendaraan</th>
                                <th class="px-4 py-3 text-left">Driver</th>
                                <th class="px-4 py-3 text-left">Pemakai</th>
                                <th class="px-4 py-3 text-left">Tanggal Pakai</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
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

                                    <td class="px-4 py-3 text-right">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.bookings.show', $booking) }}"
                                                class="text-gray-600 hover:text-gray-900">
                                                Detail
                                            </a>

                                            @if(in_array($booking->status, ['pending_level_1', 'pending_level_2']))
                                                <a href="{{ route('admin.bookings.edit', $booking) }}"
                                                    class="text-blue-600 hover:text-blue-900">
                                                    Edit
                                                </a>
                                            @endif

                                            @if($booking->status === 'approved')
                                                <form action="{{ route('admin.bookings.complete', $booking) }}" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menyelesaikan penggunaan kendaraan ini?')">
                                                    @csrf

                                                    <button type="submit" class="text-green-600 hover:text-green-900">
                                                        Selesai
                                                    </button>
                                                </form>
                                            @endif

                                            <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus booking ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="text-red-600 hover:text-red-900">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada data pemesanan kendaraan.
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