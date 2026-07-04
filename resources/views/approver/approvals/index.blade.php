<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Approval Pemesanan
        </h2>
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
                                <th class="px-4 py-3 text-left">Kode Booking</th>
                                <th class="px-4 py-3 text-left">Kendaraan</th>
                                <th class="px-4 py-3 text-left">Driver</th>
                                <th class="px-4 py-3 text-left">Level</th>
                                <th class="px-4 py-3 text-left">Status Approval</th>
                                <th class="px-4 py-3 text-left">Status Booking</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse($approvals as $approval)
                                <tr>
                                    <td class="px-4 py-3 font-medium">
                                        {{ $approval->booking->booking_code ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $approval->booking->vehicle->name ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $approval->booking->driver->name ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        Level {{ $approval->approval_level }}
                                    </td>

                                    <td class="px-4 py-3">
                                        @if($approval->status === 'pending')
                                            <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">
                                                Pending
                                            </span>
                                        @elseif($approval->status === 'approved')
                                            <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
                                                Approved
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-700">
                                                Rejected
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3">
                                        @if($approval->booking->status === 'pending_level_1')
                                            <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">
                                                Pending Level 1
                                            </span>
                                        @elseif($approval->booking->status === 'pending_level_2')
                                            <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-700">
                                                Pending Level 2
                                            </span>
                                        @elseif($approval->booking->status === 'approved')
                                            <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
                                                Approved
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-700">
                                                Rejected
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('approver.approvals.show', $approval) }}"
                                           class="text-blue-600 hover:text-blue-900">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada data approval.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $approvals->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>