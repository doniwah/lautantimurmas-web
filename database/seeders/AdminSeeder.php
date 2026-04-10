<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Satuan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create default owner
        User::updateOrCreate(
            ['email' => 'owner@stokpro.com'],
            [
                'nama' => 'Owner StokPro',
                'password' => Hash::make('password123'),
                'role' => 'owner',
            ]
        );

        // Create default admin
        User::updateOrCreate(
            ['email' => 'admin@stokpro.com'],
            [
                'nama' => 'Admin StokPro',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'permissions' => [
                    'dashboard' => true,
                    'products' => true,
                    'bundles' => true,
                    'stock_in' => true,
                    'stock_out' => true,
                    'reports' => true,
                    'history' => true,
                    'suppliers' => true,
                    'settings' => true,
                ],
            ]
        );

        // Default satuans
        $satuans = ['Pcs', 'Box', 'Pack', 'Dus', 'Kg', 'Gram', 'Liter', 'Lusin'];
        foreach ($satuans as $s) {
            Satuan::firstOrCreate(['nama_satuan' => $s]);
        }
    }
}
