<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@umkmfashion.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create Categories
        $categories = [
            ['nama' => 'Batik', 'deskripsi' => 'Kain batik dan produk berbahan batik'],
            ['nama' => 'Tenun', 'deskripsi' => 'Kain tenun tradisional Indonesia'],
            ['nama' => 'Hijab', 'deskripsi' => 'Hijab dan kerudung muslimah'],
            ['nama' => 'Kaos', 'deskripsi' => 'Kaos dan t-shirt casual'],
            ['nama' => 'Kemeja', 'deskripsi' => 'Kemeja formal dan casual'],
            ['nama' => 'Dress', 'deskripsi' => 'Gaun dan dress wanita'],
            ['nama' => 'Celana', 'deskripsi' => 'Celana pria dan wanita'],
            ['nama' => 'Aksesoris', 'deskripsi' => 'Aksesoris fashion seperti tas, dompet, dll'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Sample UMKM Owners with their UMKM and Products
        $umkmData = [
            [
                'user' => [
                    'name' => 'Budi Santoso',
                    'email' => 'budi@example.com',
                    'password' => Hash::make('password123'),
                    'role' => 'umkm_owner',
                    'email_verified_at' => now(),
                ],
                'umkm' => [
                    'nama_usaha' => 'Batik Nusantara',
                    'alamat' => 'Jl. Malioboro No. 123, Yogyakarta',
                    'kontak' => '081234567890',
                    'email' => 'batik.nusantara@email.com',
                    'deskripsi' => 'Menyediakan berbagai batik asli Yogyakarta dengan motif tradisional dan modern',
                ],
                'products' => [
                    ['nama' => 'Batik Parang Rusak', 'deskripsi' => 'Batik motif parang rusak khas Solo', 'harga' => 350000, 'stok' => 15, 'categories' => [1]],
                    ['nama' => 'Batik Mega Mendung', 'deskripsi' => 'Batik Cirebon motif mega mendung', 'harga' => 450000, 'stok' => 10, 'categories' => [1]],
                    ['nama' => 'Kemeja Batik Pria', 'deskripsi' => 'Kemeja batik lengan panjang untuk pria', 'harga' => 275000, 'stok' => 20, 'categories' => [1, 5]],
                ],
            ],
            [
                'user' => [
                    'name' => 'Siti Rahayu',
                    'email' => 'siti@example.com',
                    'password' => Hash::make('password123'),
                    'role' => 'umkm_owner',
                    'email_verified_at' => now(),
                ],
                'umkm' => [
                    'nama_usaha' => 'Hijab Cantik Collection',
                    'alamat' => 'Jl. Sudirman No. 45, Bandung',
                    'kontak' => '082345678901',
                    'email' => 'hijabcantik@email.com',
                    'deskripsi' => 'Koleksi hijab premium dengan berbagai model dan warna',
                ],
                'products' => [
                    ['nama' => 'Hijab Pashmina Premium', 'deskripsi' => 'Pashmina dengan bahan diamond italiano', 'harga' => 85000, 'stok' => 50, 'categories' => [3]],
                    ['nama' => 'Hijab Voal Motif', 'deskripsi' => 'Hijab voal dengan motif bunga', 'harga' => 75000, 'stok' => 40, 'categories' => [3]],
                    ['nama' => 'Set Hijab Bergo', 'deskripsi' => 'Hijab bergo instan siap pakai', 'harga' => 65000, 'stok' => 30, 'categories' => [3]],
                ],
            ],
            [
                'user' => [
                    'name' => 'Ahmad Fadli',
                    'email' => 'ahmad@example.com',
                    'password' => Hash::make('password123'),
                    'role' => 'umkm_owner',
                    'email_verified_at' => now(),
                ],
                'umkm' => [
                    'nama_usaha' => 'Urban Street Wear',
                    'alamat' => 'Jl. Braga No. 78, Bandung',
                    'kontak' => '083456789012',
                    'email' => 'urbanstreet@email.com',
                    'deskripsi' => 'Fashion streetwear untuk anak muda Indonesia',
                ],
                'products' => [
                    ['nama' => 'Kaos Oversize Black', 'deskripsi' => 'Kaos oversize warna hitam 100% cotton', 'harga' => 125000, 'stok' => 25, 'categories' => [4]],
                    ['nama' => 'Hoodie Premium', 'deskripsi' => 'Hoodie dengan bahan fleece premium', 'harga' => 275000, 'stok' => 15, 'categories' => [4]],
                    ['nama' => 'Celana Jogger', 'deskripsi' => 'Celana jogger casual streetwear', 'harga' => 185000, 'stok' => 20, 'categories' => [7]],
                ],
            ],
        ];

        foreach ($umkmData as $data) {
            $user = User::create($data['user']);
            $umkm = $user->umkm()->create($data['umkm']);

            foreach ($data['products'] as $productData) {
                $categories = $productData['categories'];
                unset($productData['categories']);

                $product = $umkm->products()->create($productData);
                $product->categories()->attach($categories);
            }
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('');
        $this->command->info('=== Login Credentials ===');
        $this->command->info('Admin: admin@umkmfashion.com / password123');
        $this->command->info('UMKM Owner 1: budi@example.com / password123');
        $this->command->info('UMKM Owner 2: siti@example.com / password123');
        $this->command->info('UMKM Owner 3: ahmad@example.com / password123');
    }
}
