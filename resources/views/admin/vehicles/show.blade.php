<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Kendaraan
            </h2>

            <a href="{{ route('admin.vehicles.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Kode Kendaraan</p>
                        <p class="font-semibold">{{ $vehicle->code }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Nama Kendaraan</p>
                        <p class="font-semibold">{{ $vehicle->name }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Nomor Polisi</p>
                        <p class="font-semibold">{{ $vehicle->plate_number }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Jenis</p>
                        <p class="font-semibold">
                            {{ $vehicle->type === 'angkutan_orang' ? 'Angkutan Orang' : 'Angkutan Barang' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Kepemilikan</p>
                        <p class="font-semibold">
                            {{ $vehicle->ownership === 'perusahaan' ? 'Milik Perusahaan' : 'Sewa' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Region</p>
                        <p class="font-semibold">{{ $vehicle->region }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Status</p>
                        <p class="font-semibold">{{ ucfirst($vehicle->status) }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Konsumsi BBM</p>
                        <p class="font-semibold">
                            {{ $vehicle->fuel_consumption ? $vehicle->fuel_consumption . ' km/liter' : '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Jadwal Service</p>
                        <p class="font-semibold">
                            {{ $vehicle->service_schedule ? \Carbon\Carbon::parse($vehicle->service_schedule)->format('d M Y') : '-' }}
                        </p>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="{{ route('admin.vehicles.edit', $vehicle) }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Edit Kendaraan
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>