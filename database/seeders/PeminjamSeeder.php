<?php

namespace Database\Seeders;

use App\Models\Peminjam;
use Illuminate\Database\Seeder;

class PeminjamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Peminjam::insert([
            [
                'nama_peminjam' => 'Ahmad Fauzan',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'no_hp' => '081234567890',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_peminjam' => 'Rizky Pratama',
                'kelas' => 'XI PPLG 2',
                'jurusan' => 'PPLG',
                'no_hp' => '081234567891',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_peminjam' => 'Dinda Putri',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'no_hp' => '081234567892',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
