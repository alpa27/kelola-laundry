<?php

namespace Database\Seeders;

use App\Models\Outlet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OutletSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Outlet::create([
            'nama' => 'Outlet Pusat',
            'alamat' => 'Jl. Sudirman No. 45',
            'tlp' => '0812345678'
        ]);

        Outlet::create([
            'nama' => 'Outlet Cabang',
            'alamat' => 'Jl. jakut No. 44',
            'tlp' => '0812343212'
        ]);
    }
}
