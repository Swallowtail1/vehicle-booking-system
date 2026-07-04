@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Nama Driver</label>
        <input type="text"
               name="name"
               value="{{ old('name', $driver->name ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        @error('name')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
        <input type="text"
               name="phone"
               value="{{ old('phone', $driver->phone ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
               placeholder="Contoh: 081234567890">
        @error('phone')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="tersedia" @selected(old('status', $driver->status ?? 'tersedia') === 'tersedia')>
                Tersedia
            </option>
            <option value="bertugas" @selected(old('status', $driver->status ?? '') === 'bertugas')>
                Bertugas
            </option>
            <option value="tidak_aktif" @selected(old('status', $driver->status ?? '') === 'tidak_aktif')>
                Tidak Aktif
            </option>
        </select>
        @error('status')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-6 flex gap-2">
    <button type="submit"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
        Simpan
    </button>

    <a href="{{ route('admin.drivers.index') }}"
       class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
        Batal
    </a>
</div>