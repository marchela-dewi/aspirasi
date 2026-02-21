<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{

    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'chery137'],
            [
                'name' => 'chela',
                'role' => 'admin',
                'password' => 'chery137',
            ]);
        
        User::updateOrCreate(
            ['username' => 'chelala'],
            [
                'name' => 'marchela',
                'role' => 'user',
                'password' => 'cheaa',
                'nis' => '3667',
                'kelas' => 'XII.RPL1',
            ]);

    $kategori = ['sarana', 'prasarana', 'lainnya'];

        foreach ($kategori as $k) {
            Kategori::updateOrCreate(
                ['nama_kategori' => $k]
            );
        }
    }
}
