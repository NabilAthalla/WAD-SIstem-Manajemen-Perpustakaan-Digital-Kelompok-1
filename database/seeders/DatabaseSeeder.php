<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== NABIL (MODUL A) =====
        // Password otomatis di-hash oleh cast 'hashed' di model User
        User::updateOrCreate(['email' => 'admin@literahub.test'], [
            'name' => 'Nabil Athalla', 'password' => 'admin123', 'role' => 'admin',
        ]);
        User::updateOrCreate(['email' => 'user@literahub.test'], [
            'name' => 'Pengguna Biasa', 'password' => 'user123', 'role' => 'pengguna',
        ]);

        foreach (['Teknologi', 'Sains', 'Sastra', 'Sejarah', 'Bisnis'] as $nama) {
            Kategori::firstOrCreate(['nama' => $nama]);
        }

        $buku = [
            ['9786020000011', 'Belajar Laravel', 'Budi Santoso', 'Informatika', 2023, 'Teknologi', 10],
            ['9786020000028', 'Dasar-Dasar Basis Data', 'Siti Aminah', 'Andi Publisher', 2021, 'Teknologi', 5],
            ['9786020000035', 'Sejarah Nusantara', 'Ahmad Fauzi', 'Gramedia', 2019, 'Sejarah', 7],
            ['9786020000042', 'Laskar Pelangi', 'Andrea Hirata', 'Bentang', 2005, 'Sastra', 3],
        ];

        foreach ($buku as [$isbn, $judul, $penulis, $penerbit, $tahun, $kategori, $stok]) {
            Buku::firstOrCreate(['isbn' => $isbn], [
                'judul' => $judul,
                'penulis' => $penulis,
                'penerbit' => $penerbit,
                'tahun' => $tahun,
                'kategori_id' => Kategori::where('nama', $kategori)->value('id'),
                'stok' => $stok,
            ]);
        }

        // ===== FAJAR (MODUL PENERBIT) =====
        // Data contoh penerbit
        Publisher::firstOrCreate(['nama_penerbit' => 'Gramedia Pustaka Utama'], [
            'kontak_sales' => '0812-1111-2222',
            'alamat'       => 'Jl. Palmerah Barat No. 29, Jakarta',
            'wilayah_asal' => 'DKI Jakarta',
        ]);
        Publisher::firstOrCreate(['nama_penerbit' => 'Informatika Bandung'], [
            'kontak_sales' => '0857-5555-6666',
            'alamat'       => 'Jl. Rancaekek Kencana No. 12, Bandung',
            'wilayah_asal' => 'Jawa Barat',
        ]);

        // ===== LUTHFI (MODUL ANGGOTA & KARTU) =====
        $this->call([
            MembershipTypeSeeder::class,
            MemberSeeder::class,
        ]);
    }
}
