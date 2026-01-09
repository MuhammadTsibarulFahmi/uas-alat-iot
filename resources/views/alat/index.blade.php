<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <h2 class="text-xl font-bold mb-4">Data Alat Kesehatan</h2>

        <a href="{{ route('alat.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
            + Tambah Alat
        </a>

        <table class="w-full border mt-4">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">Kode</th>
                    <th class="border p-2">Nama</th>
                    <th class="border p-2">Jenis</th>
                    <th class="border p-2">Lokasi</th>
                    <th class="border p-2">Kondisi</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($alats as $a)
                <tr>
                    <td class="border p-2">{{ $a->kode_alat }}</td>
                    <td class="border p-2">{{ $a->nama_alat }}</td>
                    <td class="border p-2">{{ $a->jenis_alat }}</td>
                    <td class="border p-2">{{ $a->lokasi }}</td>
                    <td class="border p-2">{{ $a->kondisi }}</td>
                    <td class="border p-2 flex gap-2">
                        <a href="{{ route('alat.edit',$a) }}"
                           class="bg-yellow-500 text-white px-3 py-1 rounded">
                            Edit
                        </a>

                        <form action="{{ route('alat.destroy',$a) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-600 text-white px-3 py-1 rounded">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
