<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Driver
            </h2>

            <a href="{{ route('admin.drivers.index') }}"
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
                        <p class="text-gray-500">Nama Driver</p>
                        <p class="font-semibold">{{ $driver->name }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Nomor Telepon</p>
                        <p class="font-semibold">{{ $driver->phone ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Status</p>
                        <p class="font-semibold">
                            @if($driver->status === 'tersedia')
                                Tersedia
                            @elseif($driver->status === 'bertugas')
                                Bertugas
                            @else
                                Tidak Aktif
                            @endif
                        </p>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="{{ route('admin.drivers.edit', $driver) }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Edit Driver
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>