<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Member;
use App\Models\Paket;

$kasir = User::where('role', 'kasir')->first();
if (!$kasir) {
    echo "Kasir user not found\n";
    exit(0);
}

$outletId = $kasir->id_outlet;
if (!$outletId) {
    echo "Kasir has no id_outlet\n";
    exit(0);
}

if (!Member::exists()) {
    Member::create([
        'nama' => 'Member Kasir',
        'alamat' => 'Alamat contoh',
        'jenis_kelamin' => 'L',
        'tlp' => '081234567890',
    ]);
    echo "Member sample created\n";
} else {
    echo "Member already exists\n";
}

if (Paket::where('id_outlet', $outletId)->count() == 0) {
    Paket::create([
        'id_outlet' => $outletId,
        'jenis' => 'kiloan',
        'nama_paket' => 'Cuci Kiloan Reguler',
        'harga' => 7000,
    ]);
    echo "Paket sample created for outlet {$outletId}\n";
} else {
    echo "Paket already exists for outlet {$outletId}\n";
}

echo "Done.\n";
