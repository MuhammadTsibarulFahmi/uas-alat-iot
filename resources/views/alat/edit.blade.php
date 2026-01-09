<x-app-layout>
    <div class="max-w-xl mx-auto p-6">
        <h2 class="text-xl font-bold mb-4">Edit Alat Kesehatan</h2>

        <form method="POST" action="{{ route('alat.update',$alat) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <input type="text" name="kode_alat"
                       value="{{ $alat->kode_alat }}"
                       class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-3">
                <input type="text" name="nama_alat"
                       value="{{ $alat->nama_alat }}"
                       class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-3">
                <input type="text" name="jenis_alat"
                       value="{{ $alat->jenis_alat }}"
                       class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-3">
                <input type="text" name="lokasi"
                       value="{{ $alat->lokasi }}"
                       class="w-full border p-2 rounded" required>
            </div>

            <!-- ✅ TANGGAL KALIBRASI -->
            <div class="mb-3">
                <label class="block mb-1 font-semibold">Tanggal Kalibrasi</label>
                <input type="date" name="tanggal_kalibrasi"
                       value="{{ $alat->tanggal_kalibrasi }}"
                       class="w-full border p-2 rounded">
            </div>

            <div class="mb-3">
                <select name="kondisi" class="w-full border p-2 rounded" required>
                    <option value="Baik" {{ $alat->kondisi=='Baik'?'selected':'' }}>Baik</option>
                    <option value="Rusak" {{ $alat->kondisi=='Rusak'?'selected':'' }}>Rusak</option>
                    <option value="Kalibrasi" {{ $alat->kondisi=='Kalibrasi'?'selected':'' }}>Kalibrasi</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded">
                    Update
                </button>

                <a href="{{ route('alat.index') }}"
                   class="bg-gray-500 text-white px-4 py-2 rounded">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
