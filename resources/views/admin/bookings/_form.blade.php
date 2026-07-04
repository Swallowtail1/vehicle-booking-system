@csrf
@if(session('error'))
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                {{ session('error') }}
            </div>
        @endif
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    <div>
        <label class="block text-sm font-medium text-gray-700">Kendaraan</label>
        <select name="vehicle_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="">Pilih Kendaraan</option>
            @foreach($vehicles as $vehicle)
                <option value="{{ $vehicle->id }}" @selected(old('vehicle_id', $booking->vehicle_id ?? '') == $vehicle->id)>
                    {{ $vehicle->code }} - {{ $vehicle->name }} - {{ $vehicle->plate_number }}
                </option>
            @endforeach
        </select>
        @error('vehicle_id')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Driver</label>
        <select name="driver_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="">Pilih Driver</option>
            @foreach($drivers as $driver)
                <option value="{{ $driver->id }}" @selected(old('driver_id', $booking->driver_id ?? '') == $driver->id)>
                    {{ $driver->name }} - {{ $driver->phone ?? '-' }}
                </option>
            @endforeach
        </select>
        @error('driver_id')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Nama Pemakai / Pegawai</label>
        <input type="text" name="requested_by" value="{{ old('requested_by', $booking->requested_by ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Contoh: Ahmad Fauzi">
        @error('requested_by')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Tujuan</label>
        <input type="text" name="destination" value="{{ old('destination', $booking->destination ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Contoh: Site Tambang Konawe">
        @error('destination')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Penggunaan BBM (Liter)</label>
        <input type="number" step="0.01" name="fuel_used" value="{{ old('fuel_used', $booking->fuel_used ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Contoh: 25.5">
        @error('fuel_used')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Tanggal Mulai Penggunaan</label>
        <input type="datetime-local" name="usage_date_start"
            value="{{ old('usage_date_start', isset($booking) ? \Carbon\Carbon::parse($booking->usage_date_start)->format('Y-m-d\TH:i') : '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        @error('usage_date_start')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Tanggal Selesai Penggunaan</label>
        <input type="datetime-local" name="usage_date_end"
            value="{{ old('usage_date_end', isset($booking) ? \Carbon\Carbon::parse($booking->usage_date_end)->format('Y-m-d\TH:i') : '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        @error('usage_date_end')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    @if(!isset($booking))
        <div>
            <label class="block text-sm font-medium text-gray-700">Approver Level 1</label>
            <select name="approver_level_1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                <option value="">Pilih Approver Level 1</option>
                @foreach($approvers as $approver)
                    <option value="{{ $approver->id }}" @selected(old('approver_level_1') == $approver->id)>
                        {{ $approver->name }}
                    </option>
                @endforeach
            </select>
            @error('approver_level_1')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Approver Level 2</label>
            <select name="approver_level_2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                <option value="">Pilih Approver Level 2</option>
                @foreach($approvers as $approver)
                    <option value="{{ $approver->id }}" @selected(old('approver_level_2') == $approver->id)>
                        {{ $approver->name }}
                    </option>
                @endforeach
            </select>
            @error('approver_level_2')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>
    @endif

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Keperluan</label>
        <textarea name="purpose" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
            placeholder="Contoh: Pengiriman alat operasional tambang">{{ old('purpose', $booking->purpose ?? '') }}</textarea>
        @error('purpose')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-6 flex gap-2">
    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
        Simpan
    </button>

    <a href="{{ route('admin.bookings.index') }}"
        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
        Batal
    </a>
</div>