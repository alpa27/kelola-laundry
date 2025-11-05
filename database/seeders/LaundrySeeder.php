<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Outlet;
use App\Models\User;
use App\Models\Member;
use App\Models\Paket;
use Illuminate\Support\Facades\Hash;

class LaundrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Outlets
        $outlet1 = Outlet::create([
            'nama' => 'Outlet Pusat',
            'alamat' => 'Jl. Sudirman No. 123, Jakarta Pusat',
            'tlp' => '021-1234567'
        ]);

        $outlet2 = Outlet::create([
            'nama' => 'Outlet Cabang',
            'alamat' => 'Jl. Thamrin No. 456, Jakarta Selatan',
            'tlp' => '021-7654321'
        ]);

        // Create Users
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'id_outlet' => $outlet1->id
        ]);

        User::create([
            'name' => 'Kasir 1',
            'username' => 'kasir1',
            'email' => 'kasir1@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
            'id_outlet' => $outlet1->id
        ]);

        User::create([
            'name' => 'Kasir 2',
            'username' => 'kasir2',
            'email' => 'kasir2@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
            'id_outlet' => $outlet2->id
        ]);

        User::create([
            'name' => 'Owner',
            'username' => 'owner',
            'email' => 'owner@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'owner'
        ]);

        // Create Members
        Member::create([
            'nama' => 'John Doe',
            'alamat' => 'Jl. Kemang Raya No. 10',
            'jenis_kelamin' => 'L',
            'tlp' => '081234567890'
        ]);

        Member::create([
            'nama' => 'Jane Smith',
            'alamat' => 'Jl. Pondok Indah No. 20',
            'jenis_kelamin' => 'P',
            'tlp' => '081234567891'
        ]);

        Member::create([
            'nama' => 'Ahmad Rahman',
            'alamat' => 'Jl. Senayan No. 30',
            'jenis_kelamin' => 'L',
            'tlp' => '081234567892'
        ]);

        // Create Pakets
        Paket::create([
            'id_outlet' => $outlet1->id,
            'jenis' => 'kiloan',
            'nama_paket' => 'Cuci Kiloan Reguler',
            'harga' => 5000
        ]);

        Paket::create([
            'id_outlet' => $outlet1->id,
            'jenis' => 'kiloan',
            'nama_paket' => 'Cuci Kiloan Express',
            'harga' => 7000
        ]);

        Paket::create([
            'id_outlet' => $outlet1->id,
            'jenis' => 'kaos',
            'nama_paket' => 'Kemeja',
            'harga' => 8000
        ]);

        Paket::create([
            'id_outlet' => $outlet1->id,
            'jenis' => 'lain',
            'nama_paket' => 'Celana',
            'harga' => 7000
        ]);

        Paket::create([
            'id_outlet' => $outlet2->id,
            'jenis' => 'kiloan',
            'nama_paket' => 'Cuci Kiloan Reguler',
            'harga' => 5000
        ]);

        Paket::create([
            'id_outlet' => $outlet2->id,
            'jenis' => 'kaos',
            'nama_paket' => 'Kemeja',
            'harga' => 8000
        ]);
    }
}
