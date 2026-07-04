@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Kode Kendaraan</label>
        <input type="text"
               name="code"
               value="{{ old('code', $vehicle->code ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        @error('code')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Nama Kendaraan</label>
        <input type="text"
               name="name"
               value="{{ old('name', $vehicle->name ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        @error('name')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Nomor Polisi</label>
        <input type="text"
               name="plate_number"
               value="{{ old('plate_number', $vehicle->plate_number ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        @error('plate_number')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Jenis Kendaraan</label>
        <select name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="">Pilih Jenis</option>
            <option value="angkutan_orang" @selected(old('type', $vehicle->type ?? '') === 'angkutan_orang')>
                Angkutan Orang
            </option>
            <option value="angkutan_barang" @selected(old('type', $vehicle->type ?? '') === 'angkutan_barang')>
                Angkutan Barang
            </option>
        </select>
        @error('type')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Kepemilikan</label>
        <select name="ownership" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="">Pilih Kepemilikan</option>
            <option value="perusahaan" @selected(old('ownership', $vehicle->ownership ?? '') === 'perusahaan')>
                Milik Perusahaan
            </option>
            <option value="sewa" @selected(old('ownership', $vehicle->ownership ?? '') === 'sewa')>
                Sewa
            </option>
        </select>
        @error('ownership')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Region / Lokasi</label>
        <input type="text"
               name="region"
               value="{{ old('region', $vehicle->region ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        @error('region')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="tersedia" @selected(old('status', $vehicle->status ?? 'tersedia') === 'tersedia')>
                Tersedia
            </option>
            <option value="digunakan" @selected(old('status', $vehicle->status ?? '') === 'digunakan')>
                Digunakan
            </option>
            <option value="service" @selected(old('status', $vehicle->status ?? '') === 'service')>
                Service
            </option>
        </select>
        @error('status')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Konsumsi BBM</label>
        <input type="number"
               name="fuel_consumption"
               value="{{ old('fuel_consumption', $vehicle->fuel_consumption ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
               placeholder="Contoh: 12">
        @error('fuel_consumption')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Jadwal Service</label>
        <input type="date"
               name="service_schedule"
               value="{{ old('service_schedule', isset($vehicle->service_schedule) ? \Carbon\Carbon::parse($vehicle->service_schedule)->format('Y-m-d') : '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        @error('service_schedule')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-6 flex gap-2">
    <button type="submit"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
        Simpan
    </button>

    <a href="{{ route('admin.vehicles.index') }}"
       class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
        Batal
    </a>
</div>