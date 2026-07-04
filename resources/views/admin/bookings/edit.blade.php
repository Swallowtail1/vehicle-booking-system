<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Pemesanan Kendaraan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
                    @method('PUT')
                    @include('admin.bookings._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>