<div class="space-y-6">
    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">
            <h3 class="text-lg font-semibold mb-4">
                {{ $isEditing ? 'Edit Barang' : 'Tambah Barang' }}
            </h3>

            <form wire:submit.prevent="save" class="space-y-4">
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium mb-1">Nama Barang</label>
                        <input type="text" wire:model.live="nama_barang" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900" />
                        @error('nama_barang') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kategori Barang</label>
                        <input type="text" wire:model.live="kategori_barang" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900" />
                        @error('kategori_barang') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Stok</label>
                        <input type="number" min="0" wire:model.live="stok" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900" />
                        @error('stok') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kondisi Barang</label>
                        <input type="text" wire:model.live="kondisi_barang" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900" />
                        @error('kondisi_barang') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Gambar Barang</label>
                        <input type="file" wire:model="image" accept="image/*" class="w-full text-sm text-gray-700 dark:text-gray-200" />
                        @error('image') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                        <div class="mt-2">
                            @if ($image)
                                <img src="{{ $image->temporaryUrl() }}" alt="Preview" class="h-16 w-16 rounded object-cover" />
                            @elseif ($image_path)
                                <img src="{{ asset('storage/'.$image_path) }}" alt="Preview" class="h-16 w-16 rounded object-cover" />
                            @endif
                        </div>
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
                <h3 class="text-lg font-semibold">Daftar Barang</h3>
                <div class="flex items-center gap-2">
                    <a href="{{ route('exports.barang.xlsx') }}" class="px-3 py-1.5 bg-emerald-600 text-white rounded-md text-sm">
                        Export Excel
                    </a>
                    <a href="{{ route('exports.barang.pdf') }}" class="px-3 py-1.5 bg-rose-600 text-white rounded-md text-sm">
                        Export PDF
                    </a>
                </div>
            </div>
            <div class="overflow-x-auto">
                <div class="mb-4">
                    <input type="text" wire:model.live="search" placeholder="Cari nama atau kategori barang" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900" />
                </div>
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead>
                        <tr class="text-left text-sm font-medium">
                            <th class="py-2">Nama</th>
                            <th class="py-2">Kategori</th>
                            <th class="py-2">Stok</th>
                            <th class="py-2">Kondisi</th>
                            <th class="py-2">Gambar</th>
                            <th class="py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        @forelse ($items as $item)
                            <tr>
                                <td class="py-2">{{ $item->nama_barang }}</td>
                                <td class="py-2">{{ $item->kategori_barang }}</td>
                                <td class="py-2">{{ $item->stok }}</td>
                                <td class="py-2">{{ $item->kondisi_barang }}</td>
                                <td class="py-2">
                                    @if ($item->image_path)
                                        <img src="{{ asset('storage/'.$item->image_path) }}" alt="Gambar {{ $item->nama_barang }}" class="h-10 w-10 rounded object-cover" />
                                    @else
                                        <span class="text-xs text-gray-500">-</span>
                                    @endif
                                </td>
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
                                <td colspan="6" class="py-4 text-center text-sm text-gray-500">Belum ada data barang.</td>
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
