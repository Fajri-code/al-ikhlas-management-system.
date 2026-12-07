<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
    ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
    [
        'name' => 'Pengurus Masjid Al-Ikhlas',
        'password' => Hash::make(env('ADMIN_PASSWORD', 'ganti-password-ini')),
    ]
);

        $categories = [
            ['name' => 'Infaq Jumat', 'type' => 'income'],
            ['name' => 'Kotak Amal', 'type' => 'income'],
            ['name' => 'Donasi Pembangunan', 'type' => 'income'],
            ['name' => 'Zakat & Sedekah', 'type' => 'income'],
            ['name' => 'Listrik & Air', 'type' => 'expense'],
            ['name' => 'Kebersihan & Perawatan', 'type' => 'expense'],
            ['name' => 'Honor Imam & Khotib', 'type' => 'expense'],
            ['name' => 'Operasional Lainnya', 'type' => 'expense'],
        ];

        foreach ($categories as $item) {
            Category::firstOrCreate(
                ['name' => $item['name'], 'type' => $item['type']]
            );
        }

        if (Transaction::count() === 0) {
            $infaq = Category::where('name', 'Infaq Jumat')->first();
            $donasi = Category::where('name', 'Donasi Pembangunan')->first();
            $listrik = Category::where('name', 'Listrik & Air')->first();
            $honor = Category::where('name', 'Honor Imam & Khotib')->first();

            $samples = [
                [
                    'category_id' => $infaq->id,
                    'user_id' => $admin->id,
                    'type' => 'income',
                    'amount' => 3250000,
                    'transaction_date' => now()->startOfMonth()->addDays(2),
                    'description' => 'Infaq Sholat Jumat Pekan 1',
                ],
                [
                    'category_id' => $donasi->id,
                    'user_id' => $admin->id,
                    'type' => 'income',
                    'amount' => 5000000,
                    'transaction_date' => now()->startOfMonth()->addDays(4),
                    'description' => 'Donasi Hamba Allah untuk renovasi tempat wudhu',
                ],
                [
                    'category_id' => $listrik->id,
                    'user_id' => $admin->id,
                    'type' => 'expense',
                    'amount' => 875000,
                    'transaction_date' => now()->startOfMonth()->addDays(5),
                    'description' => 'Pembayaran tagihan listrik & PDAM masjid',
                ],
                [
                    'category_id' => $honor->id,
                    'user_id' => $admin->id,
                    'type' => 'expense',
                    'amount' => 500000,
                    'transaction_date' => now()->startOfMonth()->addDays(6),
                    'description' => 'Bisyarah khotib Jumat',
                ],
            ];

            foreach ($samples as $sample) {
                Transaction::create($sample);
            }
        }
    }
}
