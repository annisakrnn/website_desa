<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\DesaProfile;
use App\Models\Statistic;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin Desa',
            'email' => 'admin@desa.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create regular user
        User::create([
            'name' => 'User Biasa',
            'email' => 'user@desa.id',
            'password' => bcrypt('password'),
        ]);

        // Create desa profile
        DesaProfile::create([
            'nama_desa' => 'Desa Makmur',
            'kecamatan' => 'Kecamatan Sejahtera',
            'kabupaten' => 'Kabupaten Bahagia',
            'provinsi' => 'Provinsi Aman',
            'kode_pos' => '12345',
            'alamat' => 'Jl. Raya Desa Makmur No. 1',
            'telepon' => '081234567890',
            'email' => 'desamakmur@example.com',
            'website' => 'https://desamakmur.example.com',
            'visi_misi' => '<p><strong>Visi:</strong> Menjadikan Desa Makmur sebagai desa yang maju, mandiri, dan sejahtera.</p><p><strong>Misi:</strong></p><ol><li>Meningkatkan kualitas sumber daya manusia</li><li>Mengembangkan potensi ekonomi desa</li><li>Mewujudkan tata kelola pemerintahan yang baik</li></ol>',
            'sejarah' => '<p>Desa Makmur berdiri pada tahun 1900 dengan jumlah penduduk awal sebanyak 50 kepala keluarga. Desa ini awalnya merupakan pemukiman kecil di tepi sungai yang subur. Seiring berjalannya waktu, desa ini berkembang menjadi desa yang makmur dengan berbagai potensi yang dimilikinya.</p>',
        ]);

        // Create statistics
        Statistic::create([
            'jumlah_penduduk' => 2500,
            'jumlah_kk' => 750,
            'jumlah_laki_laki' => 1200,
            'jumlah_perempuan' => 1300,
            'luas_wilayah' => 500,
            'jumlah_rt' => 25,
            'jumlah_rw' => 5,
            'tahun' => 2023,
        ]);

        Statistic::create([
            'jumlah_penduduk' => 2400,
            'jumlah_kk' => 700,
            'jumlah_laki_laki' => 1150,
            'jumlah_perempuan' => 1250,
            'luas_wilayah' => 500,
            'jumlah_rt' => 24,
            'jumlah_rw' => 5,
            'tahun' => 2022,
        ]);

        Statistic::create([
            'jumlah_penduduk' => 2300,
            'jumlah_kk' => 680,
            'jumlah_laki_laki' => 1100,
            'jumlah_perempuan' => 1200,
            'luas_wilayah' => 500,
            'jumlah_rt' => 23,
            'jumlah_rw' => 5,
            'tahun' => 2021,
        ]);

        // Create news
        Berita::create([
            'judul' => 'Pembangunan Jalan Desa Tahun 2023',
            'slug' => 'pembangunan-jalan-desa-tahun-2023',
            'isi' => '<p>Pemerintah Desa Makmur telah memulai pembangunan jalan desa sepanjang 2 km yang menghubungkan dusun A dengan dusun B. Pembangunan ini diharapkan dapat meningkatkan aksesibilitas warga dan memperlancar distribusi hasil pertanian.</p><p>Proyek ini dibiayai dari dana desa tahun anggaran 2023 dengan anggaran sebesar Rp 500.000.000. Pengerjaan proyek diperkirakan akan selesai dalam waktu 3 bulan.</p>',
            'user_id' => 1,
            'is_published' => true,
            'published_at' => now(),
        ]);

        Berita::create([
            'judul' => 'Pelatihan Kewirausahaan untuk Pemuda Desa',
            'slug' => 'pelatihan-kewirausahaan-untuk-pemuda-desa',
            'isi' => '<p>Dalam rangka meningkatkan keterampilan pemuda desa, Pemerintah Desa Makmur bekerjasama dengan Dinas Koperasi dan UMKM Kabupaten Bahagia menyelenggarakan pelatihan kewirausahaan selama 3 hari.</p><p>Pelatihan ini diikuti oleh 30 peserta dari berbagai dusun di Desa Makmur. Materi yang diberikan meliputi pembuatan business plan, pemasaran digital, dan manajemen keuangan sederhana.</p>',
            'user_id' => 1,
            'is_published' => true,
            'published_at' => now()->subDays(5),
        ]);

        Berita::create([
            'judul' => 'Penghargaan Desa Terbaik Tingkat Kecamatan',
            'slug' => 'penghargaan-desa-terbaik-tingkat-kecamatan',
            'isi' => '<p>Desa Makmur meraih penghargaan sebagai Desa Terbaik se-Kecamatan Sejahtera tahun 2023. Penghargaan ini diberikan berdasarkan penilaian terhadap berbagai aspek pembangunan desa termasuk ekonomi, sosial, dan lingkungan.</p><p>"Ini adalah hasil kerja keras seluruh warga Desa Makmur," ujar Kepala Desa dalam sambutannya saat menerima penghargaan.</p>',
            'user_id' => 1,
            'is_published' => true,
            'published_at' => now()->subDays(10),
        ]);
    }
}