<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Approver Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Menunggu Persetujuan</p>
                    <h3 class="text-2xl font-bold">{{ $pendingApprovals }}</h3>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Disetujui</p>
                    <h3 class="text-2xl font-bold">{{ $approvedCount }}</h3>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Ditolak</p>
                    <h3 class="text-2xl font-bold">{{ $rejectedCount }}</h3>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>