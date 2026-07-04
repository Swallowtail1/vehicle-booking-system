<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Data Kendaraan
            </h2>

            <a href="{{ route('admin.vehicles.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Tambah Kendaraan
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

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left">Kode</th>
                                <th class="px-4 py-3 text-left">Nama</th>
                                <th class="px-4 py-3 text-left">Nomor Polisi</th>
                                <th class="px-4 py-3 text-left">Jenis</th>
                                <th class="px-4 py-3 text-left">Kepemilikan</th>
                                <th class="px-4 py-3 text-left">Region</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse($vehicles as $vehicle)
                                <tr>
                                    <td class="px-4 py-3 font-medium">{{ $vehicle->code }}</td>
                                    <td class="px-4 py-3">{{ $vehicle->name }}</td>
                                    <td class="px-4 py-3">{{ $vehicle->plate_number }}</td>
                                    <td class="px-4 py-3">
                                        {{ $vehicle->type === 'angkutan_orang' ? 'Angkutan Orang' : 'Angkutan Barang' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $vehicle->ownership === 'perusahaan' ? 'Perusahaan' : 'Sewa' }}
                                    </td>
                                    <td class="px-4 py-3">{{ $vehicle->region }}</td>
                                    <td class="px-4 py-3">
                                        @if($vehicle->status === 'tersedia')
                                            <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">Tersedia</span>
                                        @elseif($vehicle->status === 'digunakan')
                                            <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">Digunakan</span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-700">Service</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.vehicles.show', $vehicle) }}"
                                               class="text-gray-600 hover:text-gray-900">
                                                Detail
                                            </a>

                                            <a href="{{ route('admin.vehicles.edit', $vehicle) }}"
                                               class="text-blue-600 hover:text-blue-900">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.vehicles.destroy', $vehicle) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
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
                                    <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada data kendaraan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $vehicles->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>