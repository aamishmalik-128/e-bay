<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User; // <--- THIS IMPORT FIXES THE ERROR

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        
        $permissions = [
            'manage stores',
            'approve sellers',
            'manage global commissions',
            'resolve disputes',
            'release payouts',
            'manage inventory',
            'process orders',
            'view vendor earnings',
            'place orders',
            'leave reviews',
            'file complaints',
            'accept delivery tasks',
            'broadcast location',
            'update delivery status'
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        
        $superAdmin = Role::findOrCreate('Super Admin');
        $superAdmin->givePermissionTo(Permission::all());

        $seller = Role::findOrCreate('Seller');
        $seller->givePermissionTo([
            'manage inventory',
            'process orders',
            'view vendor earnings'
        ]);

        $buyer = Role::findOrCreate('Buyer');
        $buyer->givePermissionTo([
            'place orders',
            'leave reviews',
            'file complaints'
        ]);

        $rider = Role::findOrCreate('Delivery Guy');
        $rider->givePermissionTo([
            'accept delivery tasks',
            'broadcast location',
            'update delivery status'
        ]);

        
        $admin = User::firstOrCreate(
            ['email' => 'admin@platform.com'],
            [
                'name' => 'Platform Administrator',
                'password' => bcrypt('Admin@123456'),
                'status' => 'active',
                'phone' => '+10000000000'
            ]
        );
        $admin->assignRole($superAdmin);
    }
}