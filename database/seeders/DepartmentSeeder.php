<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $department = [
            ['name' => 'Accounting', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Business Development', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Engineering', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Human Resource', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Legal', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Marketing', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Product Management', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sales', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Training', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('department')->insert($department);
    }
}
