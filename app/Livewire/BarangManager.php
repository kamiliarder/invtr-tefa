<?php

namespace App\Livewire;

use App\Models\Barang;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class BarangManager extends Component
{
    use WithPagination;
    use WithFileUploads;

    public string $search = '';
    public ?int $barangId = null;
    public string $nama_barang = '';
    public string $kategori_barang = '';
    public int $stok = 0;
    public string $kondisi_barang = '';
    public ?string $image_path = null;
    public $image;
    public bool $isEditing = false;

    public function updatingSearch() : void
    {
        $this->resetPage();

    }

    protected function rules(): array
    {
        return [
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori_barang' => ['required', 'string', 'max:255'],
            'stok' => ['required', 'integer', 'min:0'],
            'kondisi_barang' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function updated(string $property): void
    {
        $this->validateOnly($property);
    }

    public function save(): void
    {
        $this->validate();

        if ($this->isEditing && $this->barangId) {
            $this->updateBarang();
            return;
        }

        $payload = $this->formPayload();
        $payload['image_path'] = $this->handleImageUpload();

        Barang::create($payload);
        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $barang = Barang::findOrFail($id);

        $this->barangId = $barang->id;
        $this->nama_barang = $barang->nama_barang;
        $this->kategori_barang = $barang->kategori_barang;
        $this->stok = $barang->stok;
        $this->kondisi_barang = $barang->kondisi_barang;
        $this->image_path = $barang->image_path;
        $this->isEditing = true;
    }

    public function delete(int $id): void
    {
        $barang = Barang::findOrFail($id);
        if ($barang->image_path) {
            Storage::disk('public')->delete($barang->image_path);
        }
        $barang->delete();
        $this->resetForm();
    }

    public function cancel(): void
    {
        $this->resetForm();
    }

    private function updateBarang(): void
    {
        $barang = Barang::findOrFail($this->barangId);
        $payload = $this->formPayload();
        $payload['image_path'] = $this->handleImageUpload($barang->image_path);

        $barang->update($payload);
        $this->resetForm();
    }

    private function formPayload(): array
    {
        return [
            'nama_barang' => $this->nama_barang,
            'kategori_barang' => $this->kategori_barang,
            'stok' => $this->stok,
            'kondisi_barang' => $this->kondisi_barang,
        ];
    }

    private function handleImageUpload(?string $existingPath = null): ?string
    {
        if (!$this->image) {
            return $existingPath;
        }

        if ($existingPath) {
            Storage::disk('public')->delete($existingPath);
        }

        return $this->image->store('barang', 'public');
    }

    private function resetForm(): void
    {
        $this->reset(['barangId', 'nama_barang', 'kategori_barang', 'stok', 'kondisi_barang', 'image', 'image_path', 'isEditing', 'search']);
        $this->resetValidation();
    }

    public function render()
    {
        $query = Barang::query();

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('nama_barang', 'like', '%' . $this->search . '%')
                  ->orWhere('kategori_barang', 'like', '%' . $this->search . '%');
            });
        }

        return view('livewire.barang-manager', [
            'items' => $query->orderBy('nama_barang')->paginate(10),
        ]);
    }
}
