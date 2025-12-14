<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $name = [
            'Accounting',
            'Business Development',
            'Enggineering',
            'Human Resources',
            'Legal',
            'Marketing',
            'Product Management',
            'Sales',
            'Training',
        ];

        foreach ($name as $key => $value) {
            Department::create([
                'name' => $value,
            ]);
        }
    }
}
