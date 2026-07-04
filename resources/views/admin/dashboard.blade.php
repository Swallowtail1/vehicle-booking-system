<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Admin Dashboard
            </h2>

            <span class="text-sm text-gray-500">
                Monitoring Pemakaian Kendaraan
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Total Booking</p>
                    <h3 class="text-2xl font-bold">{{ $totalBookings }}</h3>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Total Kendaraan</p>
                    <h3 class="text-2xl font-bold">{{ $totalVehicles }}</h3>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Total Driver</p>
                    <h3 class="text-2xl font-bold">{{ $totalDrivers }}</h3>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Pending Approval</p>
                    <h3 class="text-2xl font-bold">{{ $totalPending }}</h3>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Disetujui</p>
                    <h3 class="text-2xl font-bold text-green-600">{{ $totalApproved }}</h3>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Ditolak</p>
                    <h3 class="text-2xl font-bold text-red-600">{{ $totalRejected }}</h3>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Total Diproses</p>
                    <h3 class="text-2xl font-bold">
                        {{ $totalPending + $totalApproved + $totalRejected }}
                    </h3>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Grafik Pemesanan Per Bulan
                        </h3>
                        <p class="text-sm text-gray-500">
                            Jumlah pemesanan kendaraan pada tahun {{ now()->year }}
                        </p>
                    </div>

                    <canvas id="monthlyBookingChart" height="120"></canvas>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Kendaraan Paling Sering Digunakan
                        </h3>
                        <p class="text-sm text-gray-500">
                            Berdasarkan jumlah pemesanan kendaraan
                        </p>
                    </div>

                    <canvas id="topVehicleChart" height="120"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Ringkasan Status Booking
                    </h3>
                    <p class="text-sm text-gray-500">
                        Perbandingan status pemesanan kendaraan
                    </p>
                </div>

                <div class="flex justify-center">
                    <div class="w-full max-w-sm">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Penggunaan BBM Per Bulan
                    </h3>
                    <p class="text-sm text-gray-500">
                        Total estimasi penggunaan bahan bakar dari booking approved
                    </p>
                </div>

                <canvas id="fuelUsageChart" height="120"></canvas>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Booking Terbaru
                    </h3>
                    <p class="text-sm text-gray-500">
                        Lima pemesanan kendaraan terbaru
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left">Kode</th>
                                <th class="px-4 py-3 text-left">Kendaraan</th>
                                <th class="px-4 py-3 text-left">Driver</th>
                                <th class="px-4 py-3 text-left">Pemakai</th>
                                <th class="px-4 py-3 text-left">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse($recentBookings as $booking)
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
                                        {{ str_replace('_', ' ', strtoupper($booking->status)) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada booking terbaru.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const monthlyLabels = @json($monthlyLabels);
            const monthlyData = @json($monthlyData);

            const vehicleLabels = @json($vehicleLabels);
            const vehicleData = @json($vehicleData);

            const fuelLabels = @json($fuelLabels);
            const fuelData = @json($fuelData);

            const statusLabels = @json($statusLabels);
            const statusData = @json($statusData);

            new Chart(document.getElementById('monthlyBookingChart'), {
                type: 'bar',
                data: {
                    labels: monthlyLabels,
                    datasets: [{
                        label: 'Jumlah Booking',
                        data: monthlyData,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });

            new Chart(document.getElementById('topVehicleChart'), {
                type: 'bar',
                data: {
                    labels: vehicleLabels,
                    datasets: [{
                        label: 'Jumlah Pemakaian',
                        data: vehicleData,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    indexAxis: 'y',
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });

            new Chart(document.getElementById('fuelUsageChart'), {
                type: 'line',
                data: {
                    labels: fuelLabels,
                    datasets: [{
                        label: 'Penggunaan BBM (Liter)',
                        data: fuelData,
                        borderWidth: 2,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            new Chart(document.getElementById('statusChart'), {
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        label: 'Status Booking',
                        data: statusData
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true
                }
            });
        });
    </script>
</x-app-layout>