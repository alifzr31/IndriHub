<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'show-dashboard',
            'show-user',
            'create-user',
            'edit-user',
            'delete-user',
            'show-role',
            'create-role',
            'edit-role',
            'delete-role',
            'show-customer',
            'create-customer',
            'edit-customer',
            'delete-customer',
            'import-customer',
            'show-follow-up',
            'create-follow-up',
            'edit-follow-up',
            'delete-follow-up',
            'show-todo',
            'create-todo',
            'edit-todo',
            'delete-todo',
            'complete-todo',
            'move-todo',
            'show-product-category',
            'create-product-category',
            'edit-product-category',
            'delete-product-category',
            'import-product-category',
            'export-product-category',
            'show-product',
            'create-product',
            'edit-product',
            'delete-product',
            'import-product',
            'export-product',
            'show-product-catalog',
            'export-product-catalog',
            'show-store-channel',
            'create-store-channel',
            'edit-store-channel',
            'delete-store-channel',
            'import-store-channel',
            'export-store-channel',
            'show-offline-sale',
            'create-offline-sale',
            'edit-offline-sale',
            'delete-offline-sale',
            'import-offline-sale',
            'export-offline-sale',
            'show-online-sale',
            'create-online-sale',
            'edit-online-sale',
            'delete-online-sale',
            'import-online-sale',
            'export-online-sale',
            'show-marketplace-mapping',
            'create-marketplace-mapping',
            'edit-marketplace-mapping',
            'delete-marketplace-mapping',
            'import-marketplace-mapping',
            'export-marketplace-mapping',
            'show-campaign',
            'create-campaign',
            'edit-campaign',
            'delete-campaign',
            'approve-campaign',
            'import-campaign',
            'export-campaign',
            'show-ads-report',
            'create-ads-report',
            'edit-ads-report',
            'delete-ads-report',
            'import-ads-report',
            'export-ads-report',
            'show-social-media-report',
            'create-social-media-report',
            'edit-social-media-report',
            'delete-social-media-report',
            'import-social-media-report',
            'export-social-media-report',
            'show-social-media-target',
            'create-social-media-target',
            'edit-social-media-target',
            'delete-social-media-target',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }
}
