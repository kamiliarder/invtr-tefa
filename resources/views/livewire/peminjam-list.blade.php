<div>
    <div class="flex flex-wrap items-center justify-end gap-2 mb-4">
        <a href="{{ route('exports.peminjam.xlsx') }}" class="px-3 py-1.5 bg-emerald-600 text-white rounded-md text-sm">
            Export Excel
        </a>
        <a href="{{ route('exports.peminjam.pdf') }}" class="px-3 py-1.5 bg-rose-600 text-white rounded-md text-sm">
            Export PDF
        </a>
    </div>
    <div class="overflow-x-auto">
        <div class="mb-4">
            <input type="text" wire:model.live="search" placeholder="Cari nama, kelas, jurusan, atau nomor HP" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900" />
        </div>
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead>
                <tr class="text-left text-sm font-medium">
                    <th class="py-2">Nama</th>
                    <th class="py-2">Kelas</th>
                    <th class="py-2">Jurusan</th>
                    <th class="py-2">Nomor HP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                @forelse ($peminjam as $item)
                    <tr>
                        <td class="py-2">{{ $item->nama_peminjam }}</td>
                        <td class="py-2">{{ $item->kelas }}</td>
                        <td class="py-2">{{ $item->jurusan }}</td>
                        <td class="py-2">{{ $item->no_hp }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-2 text-center">Tidak ada data peminjam.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
