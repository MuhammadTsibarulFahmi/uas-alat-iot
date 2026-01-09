<x-app-layout>
    <div class="max-w-xl mx-auto p-6">
        <h2 class="text-xl font-bold mb-4">Tambah Alat Kesehatan</h2>

        <form method="POST" action="{{ route('alat.store') }}">
            @csrf

            <div class="mb-3">
                <input type="text" name="kode_alat" placeholder="Kode Alat"
                       class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-3">
                <input type="text" name="nama_alat" placeholder="Nama Alat"
                       class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-3">
                <input type="text" name="jenis_alat" placeholder="Jenis Alat"
                       class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-3">
                <input type="text" name="lokasi" placeholder="Lokasi"
                       class="w-full border p-2 rounded" required>
            </div>

            <!-- ✅ TANGGAL KALIBRASI -->
            <div class="mb-3">
                <label class="block mb-1 font-semibold">Tanggal Kalibrasi</label>
                <input type="date" name="tanggal_kalibrasi"
                       class="w-full border p-2 rounded">
            </div>

            <div class="mb-3">
                <select name="kondisi" class="w-full border p-2 rounded" required>
                    <option value="">-- Pilih Kondisi --</option>
                    <option value="Baik">Baik</option>
                    <option value="Rusak">Rusak</option>
                    <option value="Kalibrasi">Kalibrasi</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded">
                    Simpan
                </button>

                <a href="{{ route('alat.index') }}"
                   class="bg-gray-500 text-white px-4 py-2 rounded">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
