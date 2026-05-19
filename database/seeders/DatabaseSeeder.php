<?php

namespace Database\Seeders;

use App\Models\Attraction;
use App\Models\LoyaltyPoint;
use App\Models\Promotion;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'email' => 'admin@hotel.com',
                'password' => Hash::make('admin123'),
                'role' => 'karyawan',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['username' => 'tamu1'],
            [
                'email' => 'tamu1@email.com',
                'password' => Hash::make('tamu123'),
                'role' => 'tamu',
                'asal_kota' => 'Jakarta',
                'alamat_lengkap' => 'Jl. Contoh No. 1, Jakarta',
                'nomor_hp' => '081234567890',
                'umur' => 25,
                'is_active' => true,
            ]
        );

        if (Room::count() === 0) {
            $rooms = [
                ['kode_kamar' => 'STD001', 'tipe' => 'Standard', 'bed' => 'Single', 'harga' => 250000, 'status' => 'kosong'],
                ['kode_kamar' => 'STD002', 'tipe' => 'Standard', 'bed' => 'Double', 'harga' => 300000, 'status' => 'kosong'],
                ['kode_kamar' => 'DLX001', 'tipe' => 'Deluxe', 'bed' => 'Double', 'harga' => 500000, 'status' => 'kosong'],
                ['kode_kamar' => 'DLX002', 'tipe' => 'Deluxe', 'bed' => 'Double', 'harga' => 550000, 'status' => 'kosong'],
                ['kode_kamar' => 'STE001', 'tipe' => 'Suite', 'bed' => 'Double', 'harga' => 800000, 'status' => 'kosong'],
                ['kode_kamar' => 'STE002', 'tipe' => 'Suite', 'bed' => 'Double', 'harga' => 850000, 'status' => 'kosong'],
                ['kode_kamar' => 'FAM001', 'tipe' => 'Family', 'bed' => 'Double', 'harga' => 700000, 'status' => 'kosong'],
                ['kode_kamar' => 'FAM002', 'tipe' => 'Family', 'bed' => 'Double', 'harga' => 750000, 'status' => 'kosong'],
            ];

            foreach ($rooms as $room) {
                Room::create($room);
            }
        }

        // Loyalty points for tamu1
        $tamu = User::where('username', 'tamu1')->first();
        if ($tamu && !$tamu->loyaltyPoints) {
            LoyaltyPoint::create([
                'user_id' => $tamu->id,
                'points' => 250,
                'total_earned' => 250,
                'total_redeemed' => 0,
            ]);
        }

        // Sample promotions
        if (Promotion::count() === 0) {
            Promotion::create([
                'title' => 'Diskon Akhir Tahun',
                'description' => 'Nikmati diskon spesial untuk pemesanan di akhir tahun!',
                'discount_percent' => 20,
                'start_date' => now(),
                'end_date' => now()->addMonths(3),
                'code' => 'NEWYEAR2026',
                'is_active' => true,
            ]);

            Promotion::create([
                'title' => 'Weekend Getaway',
                'description' => 'Diskon khusus untuk menginap di akhir pekan',
                'discount_percent' => 15,
                'start_date' => now(),
                'end_date' => now()->addMonths(6),
                'code' => 'WEEKEND15',
                'is_active' => true,
            ]);
        }

        // Sample attractions
        if (Attraction::count() === 0) {
            $attractions = [
                ['name' => 'Monumen Nasional', 'description' => 'Ikon kota Jakarta yang megah dengan pemandangan kota dari puncak.', 'category' => 'wisata', 'distance' => 5.2],
                ['name' => 'Kota Tua Jakarta', 'description' => 'Kawasan bersejarah dengan arsitektur kolonial Belanda yang indah.', 'category' => 'wisata', 'distance' => 8.1],
                ['name' => 'Taman Mini Indonesia Indah', 'description' => 'Taman budaya yang menampilkan keanekaragaman budaya Indonesia.', 'category' => 'wisata', 'distance' => 15.3],
                ['name' => 'Grand Indonesia Mall', 'description' => 'Pusat perbelanjaan premium dengan berbagai brand internasional.', 'category' => 'belanja', 'distance' => 2.5],
                ['name' => 'Pasar Baru', 'description' => 'Pasar tradisional tertua di Jakarta dengan berbagai kuliner khas.', 'category' => 'kuliner', 'distance' => 6.8],
                ['name' => 'Ancol Dreamland', 'description' => 'Taman rekreasi terbesar di Jakarta dengan pantai dan wahana.', 'category' => 'wisata', 'distance' => 12.0],
            ];

            foreach ($attractions as $attr) {
                Attraction::create($attr);
            }
        }
    }
}
