<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
           'view airlines',
           'create airlines',
           'update airlines',
           'delete airlines',
           'view countries',
           'create countries',
           'update countries',
           'delete countries',
           'view cities',
           'create cities',
           'update cities',
           'delete cities',
           'view employees',
           'create employees',
           'update employees',
           'delete employees',
           'view notifications',
           'create notifications',
           'update notifications',
           'delete notifications',
           'view airports',
           'create airports',
           'update airports',
           'delete airports',
           'view flights',
           'create flights',
           'update flights',
           'delete flights',
           'view passengers',
           'create passengers',
           'update passengers',
           'delete passengers',
           'view cars',
           'create cars',
           'update cars',
           'delete cars',
           'view settings',
           'create settings',
           'delete settings',
           'update settings',
           'view pages',
           'create pages',
           'delete pages',
           'update pages',
           'view messages',
           'create messages',
           'delete messages',
           'update messages',
           'view loadernames',
           'create loadernames',
           'update loadernames',
           'delete loadernames',
           'view opertatornames',
           'create opertatornames',
           'update opertatornames',
           'delete opertatornames',
           'view undertakings',
           'create undertakings',
           'update undertakings',
           'delete undertakings',

        ];
        foreach ($permissions as $permission) {
            \Spatie\Permission\Models\Permission::updateOrCreate(['name' => $permission],['name' => $permission]);
        }
    }
}
