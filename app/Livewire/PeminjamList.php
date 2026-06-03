<?php

namespace App\Livewire;

use App\Models\Peminjam;
use Livewire\Component;

class PeminjamList extends Component
{

    public $search = '';

    public function render()
    {
        # Cari peminjam
        $peminjam = Peminjam::where('nama_peminjam', 'like', '%' . $this->search . '%')
            ->orWhere('kelas', 'like', '%' . $this->search . '%')
            ->orWhere('jurusan', 'like', '%' . $this->search . '%')
            ->orWhere('no_hp', 'like', '%' . $this->search . '%')
            ->get();

        return view('livewire.peminjam-list', [
            'peminjam' => $peminjam
        ]);
    }
}
