<?php

namespace App\Livewire;

use App\Models\Barang;
use App\Models\Peminjam;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\WithPagination;

class PeminjamanManager extends Component
{
    use WithPagination;

    public ?int $peminjamanId = null;
    public ?int $peminjam_id = null;
    public ?int $barang_id = null;
    public string $tanggal_pinjam = '';
    public ?string $tanggal_kembali = null;
    public int $jumlah_pinjam = 1;
    public string $status_peminjaman = 'Dipinjam';
    public bool $isEditing = false;

    #[Url]
    public string $search = '';

    public function mount(): void
    {
        $this->tanggal_pinjam = now()->toDateString();
    }

    protected function rules(): array
    {
        return [
            'peminjam_id' => ['required', 'exists:peminjam,id'],
            'barang_id' => ['required', 'exists:barang,id'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali' => ['nullable', 'date'],
            'jumlah_pinjam' => [
                'required',
                'integer',
                'min:1',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (!$this->isBorrowedStatus($this->status_peminjaman)) {
                        return;
                    }

                    if (!$this->barang_id) {
                        return;
                    }

                    $barang = Barang::find($this->barang_id);
                    if (!$barang) {
                        return;
                    }

                    $available = $barang->stok;
                    if ($this->isEditing && $this->peminjamanId) {
                        $current = Peminjaman::find($this->peminjamanId);
                        if ($current && $current->barang_id === $this->barang_id && $this->isBorrowedStatus($current->status_peminjaman)) {
                            $available += $current->jumlah_pinjam;
                        }
                    }

                    if ($value > $available) {
                        $fail('Jumlah pinjam melebihi stok tersedia.');
                    }
                },
            ],
            'status_peminjaman' => ['required', 'in:Dipinjam,Dikembalikan,Terlambat'],
        ];
    }

    public function updated(string $property): void
    {
        $this->validateOnly($property);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function save(): void
    {
        $this->validate();

        if ($this->isEditing && $this->peminjamanId) {
            $this->updatePeminjaman();
            return;
        }

        DB::transaction(function () {
            $barang = Barang::whereKey($this->barang_id)->lockForUpdate()->firstOrFail();
            if ($this->isBorrowedStatus($this->status_peminjaman) && $this->jumlah_pinjam > $barang->stok) {
                throw ValidationException::withMessages([
                    'jumlah_pinjam' => 'Jumlah pinjam melebihi stok tersedia.',
                ]);
            }

            Peminjaman::create($this->formPayload());

            if ($this->isBorrowedStatus($this->status_peminjaman)) {
                $barang->decrement('stok', $this->jumlah_pinjam);
            }
        });

        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $this->peminjamanId = $peminjaman->id;
        $this->peminjam_id = $peminjaman->peminjam_id;
        $this->barang_id = $peminjaman->barang_id;
        $this->tanggal_pinjam = $peminjaman->tanggal_pinjam?->toDateString() ?? '';
        $this->tanggal_kembali = $peminjaman->tanggal_kembali?->toDateString();
        $this->jumlah_pinjam = $peminjaman->jumlah_pinjam;
        $this->status_peminjaman = $peminjaman->status_peminjaman;
        $this->isEditing = true;
    }

    public function delete(int $id): void
    {
        DB::transaction(function () use ($id) {
            $peminjaman = Peminjaman::whereKey($id)->lockForUpdate()->firstOrFail();
            $barang = Barang::whereKey($peminjaman->barang_id)->lockForUpdate()->firstOrFail();

            if ($this->isBorrowedStatus($peminjaman->status_peminjaman)) {
                $barang->increment('stok', $peminjaman->jumlah_pinjam);
            }

            $peminjaman->delete();
        });

        $this->resetForm();
    }

    public function cancel(): void
    {
        $this->resetForm();
    }

    private function updatePeminjaman(): void
    {
        DB::transaction(function () {
            $peminjaman = Peminjaman::whereKey($this->peminjamanId)->lockForUpdate()->firstOrFail();
            $oldStatus = $peminjaman->status_peminjaman;
            $oldJumlah = $peminjaman->jumlah_pinjam;
            $oldBarang = Barang::whereKey($peminjaman->barang_id)->lockForUpdate()->firstOrFail();
            $newBarang = $peminjaman->barang_id === $this->barang_id
                ? $oldBarang
                : Barang::whereKey($this->barang_id)->lockForUpdate()->firstOrFail();

            if ($this->isBorrowedStatus($oldStatus)) {
                $oldBarang->increment('stok', $oldJumlah);
            }

            if ($this->isBorrowedStatus($this->status_peminjaman) && $this->jumlah_pinjam > $newBarang->stok) {
                throw ValidationException::withMessages([
                    'jumlah_pinjam' => 'Jumlah pinjam melebihi stok tersedia.',
                ]);
            }

            $peminjaman->update($this->formPayload());

            if ($this->isBorrowedStatus($this->status_peminjaman)) {
                $newBarang->decrement('stok', $this->jumlah_pinjam);
            }
        });

        $this->resetForm();
    }

    private function formPayload(): array
    {
        return [
            'peminjam_id' => $this->peminjam_id,
            'barang_id' => $this->barang_id,
            'tanggal_pinjam' => $this->tanggal_pinjam,
            'tanggal_kembali' => $this->tanggal_kembali ?: null,
            'jumlah_pinjam' => $this->jumlah_pinjam,
            'status_peminjaman' => $this->status_peminjaman,
        ];
    }

    private function isBorrowedStatus(?string $status): bool
    {
        return in_array($status, ['Dipinjam', 'Terlambat'], true);
    }

    private function resetForm(): void
    {
        $this->reset([
            'peminjamanId',
            'peminjam_id',
            'barang_id',
            'tanggal_pinjam',
            'tanggal_kembali',
            'jumlah_pinjam',
            'status_peminjaman',
            'isEditing',
        ]);

        $this->tanggal_pinjam = now()->toDateString();
        $this->status_peminjaman = 'Dipinjam';
        $this->resetValidation();
    }

    private function syncOverdueStatuses(): void
    {
        Peminjaman::query()
            ->where('status_peminjaman', 'Dipinjam')
            ->whereNotNull('tanggal_kembali')
            ->whereDate('tanggal_kembali', '<', now()->toDateString())
            ->update(['status_peminjaman' => 'Terlambat']);
    }

    public function render()
    {
        $this->syncOverdueStatuses();

        $search = trim($this->search);

        return view('livewire.peminjaman-manager', [
            'peminjams' => Peminjam::query()->orderBy('nama_peminjam')->get(),
            'barangs' => Barang::query()->orderBy('nama_barang')->get(),
            'items' => Peminjaman::with(['peminjam', 'barang'])
                ->when($search !== '', function ($query) use ($search) {
                    $query->where(function ($inner) use ($search) {
                        $inner->whereHas('peminjam', function ($peminjam) use ($search) {
                            $peminjam->where('nama_peminjam', 'like', "%{$search}%");
                        })
                        ->orWhereHas('barang', function ($barang) use ($search) {
                            $barang->where('nama_barang', 'like', "%{$search}%");
                        })
                        ->orWhere('tanggal_pinjam', 'like', "%{$search}%")
                        ->orWhere('tanggal_kembali', 'like', "%{$search}%");
                    });
                })
                ->orderByDesc('tanggal_pinjam')
                ->paginate(10),
        ]);
    }
}
