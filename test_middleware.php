<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Http\Request;
use App\Models\User;

// Test middleware
$middleware = new RoleMiddleware();

// Simulate kasir user
$kasir = User::where('role', 'kasir')->first();
if (!$kasir) {
    echo "❌ No kasir user found\n";
    exit;
}

echo "Kasir found: " . $kasir->name . " (Role: " . $kasir->role . ")\n";

// Test role check logic
$allowedRoles = explode(',', 'admin,kasir');
$userRole = $kasir->role;

echo "Allowed roles: " . implode(', ', $allowedRoles) . "\n";
echo "User role: " . $userRole . "\n";

if (in_array($userRole, $allowedRoles)) {
    echo "✅ Kasir should have access to admin,kasir routes\n";
} else {
    echo "❌ Kasir does NOT have access\n";
}

// Test with different role combinations
$testRoles = ['admin', 'kasir', 'owner'];
foreach ($testRoles as $testRole) {
    $testAllowed = explode(',', 'admin,kasir');
    if (in_array($testRole, $testAllowed)) {
        echo "✅ $testRole has access to admin,kasir routes\n";
    } else {
        echo "❌ $testRole does NOT have access to admin,kasir routes\n";
    }
}
