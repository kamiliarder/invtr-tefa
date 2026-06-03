<div class="space-y-6">
    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">
            <h3 class="text-lg font-semibold mb-4">
                {{ $isEditing ? 'Edit Peminjaman' : 'Tambah Peminjaman' }}
            </h3>

            <form wire:submit.prevent="save" class="space-y-4">
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium mb-1">Peminjam</label>
                        <select wire:model.live="peminjam_id" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900">
                            <option value="">Pilih Peminjam</option>
                            @foreach ($peminjams as $peminjam)
                                <option value="{{ $peminjam->id }}">
                                    {{ $peminjam->nama_peminjam }} ({{ $peminjam->kelas }})
                                </option>
                            @endforeach
                        </select>
                        @error('peminjam_id') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Barang</label>
                        <select wire:model.live="barang_id" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900">
                            <option value="">Pilih Barang</option>
                            @foreach ($barangs as $barang)
                                <option value="{{ $barang->id }}">
                                    {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('barang_id') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Tanggal Pinjam</label>
                        <input type="date" wire:model.live="tanggal_pinjam" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900" />
                        @error('tanggal_pinjam') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Tanggal Kembali</label>
                        <input type="date" wire:model.live="tanggal_kembali" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900" />
                        @error('tanggal_kembali') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Jumlah Pinjam</label>
                        <input type="number" min="1" wire:model.live="jumlah_pinjam" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900" />
                        @error('jumlah_pinjam') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Status</label>
                        <select wire:model.live="status_peminjaman" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900">
                            <option value="Dipinjam">Dipinjam</option>
                            <option value="Dikembalikan">Dikembalikan</option>
                            <option value="Terlambat">Terlambat</option>
                        </select>
                        @error('status_peminjaman') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md">
                        {{ $isEditing ? 'Simpan Perubahan' : 'Simpan' }}
                    </button>
                    @if ($isEditing)
                        <button type="button" wire:click="cancel" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 rounded-md">
                            Batal
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <h3 class="text-lg font-semibold">Daftar Peminjaman</h3>
                <div class="flex items-center gap-2">
                    <a href="{{ route('exports.peminjaman.xlsx') }}" class="px-3 py-1.5 bg-emerald-600 text-white rounded-md text-sm">
                        Export Excel
                    </a>
                    <a href="{{ route('exports.peminjaman.pdf') }}" class="px-3 py-1.5 bg-rose-600 text-white rounded-md text-sm">
                        Export PDF
                    </a>
                </div>
            </div>
            <div class="mb-4">
                <input type="text" wire:model.live="search" placeholder="Cari nama, barang, atau tanggal (YYYY-MM-DD)" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900" />
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead>
                        <tr class="text-left text-sm font-medium">
                            <th class="py-2">Peminjam</th>
                            <th class="py-2">Barang</th>
                            <th class="py-2">Tanggal</th>
                            <th class="py-2">Jumlah</th>
                            <th class="py-2">Status</th>
                            <th class="py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        @forelse ($items as $item)
                            <tr>
                                <td class="py-2">
                                    {{ $item->peminjam?->nama_peminjam ?? '-' }}
                                </td>
                                <td class="py-2">
                                    {{ $item->barang?->nama_barang ?? '-' }}
                                </td>
                                <td class="py-2">
                                    {{ $item->tanggal_pinjam?->format('d/m/Y') }}
                                    @if ($item->tanggal_kembali)
                                        - {{ $item->tanggal_kembali->format('d/m/Y') }}
                                    @endif
                                </td>
                                <td class="py-2">{{ $item->jumlah_pinjam }}</td>
                                <td class="py-2">{{ $item->status_peminjaman }}</td>
                                <td class="py-2 space-x-2">
                                    <button type="button" wire:click="edit({{ $item->id }})" class="text-indigo-600">
                                        Edit
                                    </button>
                                    <button type="button" wire:click="delete({{ $item->id }})" onclick="return confirm('Hapus data ini?')" class="text-red-600">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 text-center text-sm text-gray-500">Belum ada data peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $items->links() }}
            </div>
        </div>
    </div>
</div>
